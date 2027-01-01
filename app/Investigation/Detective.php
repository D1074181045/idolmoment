<?php

namespace App\Investigation;

use App\Models\CaseFile;
use App\Models\GameInfo;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * 炎上搜查線：立案、蒐集線索與指認
 */
class Detective
{
    // 會計入損失、破案後可拿回一部分的能力
    public const LOSS_KEYS = ['popularity', 'reputation', 'current_vitality', 'energy', 'resistance'];

    private ClueGenerator $clue_generator;

    public function __construct(ClueGenerator $clue_generator)
    {
        $this->clue_generator = $clue_generator;
    }

    /**
     * 記錄一次攻擊：同一人再次攻擊會併入原案，並多一條線索
     *
     * @param GameInfo $victim 被攻擊後的資料
     * @param GameInfo $culprit
     * @param string $attack_type
     * @param array $before 被攻擊前的能力
     * @return CaseFile|null 沒有其他可疑的人時不立案
     */
    public function record(GameInfo $victim, GameInfo $culprit, string $attack_type, array $before)
    {
        if ($victim->name === $culprit->name) {
            return null;
        }

        $case = CaseFile::query()->open()
            ->where('victim', $victim->name)
            ->where('culprit', $culprit->name)
            ->first();

        if (!$case) {
            $suspects = $this->pick_suspects($victim, $culprit);

            if (count($suspects) < 2) {
                return null;
            }

            $case = new CaseFile([
                'victim' => $victim->name,
                'culprit' => $culprit->name,
                'status' => 'open',
                'suspects' => $suspects,
                'attacks' => [],
                'losses' => [],
                'clues' => [],
                'expires_at' => Carbon::now()->addHours(config('investigation.hours'))
            ]);
        }

        $attacks = $case->attacks;
        $attacks[$attack_type] = ($attacks[$attack_type] ?? 0) + 1;
        $case->attacks = $attacks;

        $losses = $case->losses;
        foreach (self::LOSS_KEYS as $key) {
            $losses[$key] = ($losses[$key] ?? 0) + max(0, $before[$key] - $victim->{$key});
        }
        $case->losses = $losses;

        $traits = GameInfo::query()->whereIn('name', $case->suspects)
            ->get(['name', 'popularity', 'reputation', 'charm', 'energy', 'resistance', 'rebirth_counter', 'signature'])
            ->keyBy('name')->toArray();

        if ($clue = $this->clue_generator->generate($traits, $culprit->name, $case->clues)) {
            $case->clues = array_merge($case->clues, [$clue]);
        }

        $case->save();

        return $case;
    }

    /**
     * 挑選嫌疑人，從最近有動作的玩家中抽出
     *
     * @param GameInfo $victim
     * @param GameInfo $culprit
     * @return array
     */
    private function pick_suspects(GameInfo $victim, GameInfo $culprit)
    {
        $query = GameInfo::query()
            ->whereNotIn('name', [$victim->name, $culprit->name])
            ->where('graduate', false);

        // 互相貼貼的夥伴不能攻擊自己，不列入嫌疑人
        if ($victim->teetee) {
            $query->whereNot(function ($query) use ($victim) {
                $query->where('nickname', $victim->teetee)->where('teetee', $victim->nickname)->whereNotNull('teetee');
            });
        }

        return $query->orderByDesc('updated_at')->limit(50)->pluck('name')
            ->shuffle()
            ->take(config('investigation.suspects') - 1)
            ->push($culprit->name)
            ->shuffle()
            ->all();
    }

    /**
     * 開記者會指認
     *
     * @param int $case_id
     * @param string $victim_name
     * @param string $accused_name
     * @return CaseFile|null 案件不存在、已結案、已逾期或對象不是嫌疑人時為 null
     */
    public function accuse(int $case_id, string $victim_name, string $accused_name)
    {
        return DB::transaction(function () use ($case_id, $victim_name, $accused_name) {
            // 鎖定案件，避免同時送出兩次而指認多次
            $case = CaseFile::query()->open()
                ->where('victim', $victim_name)
                ->lockForUpdate()
                ->find($case_id);

            if (!$case || !in_array($accused_name, $case->suspects, true)) {
                return null;
            }

            $people = GameInfo::query()->whereIn('name', [$victim_name, $accused_name])
                ->orderBy('name')->lockForUpdate()->get()->keyBy('name');

            if (!$people->has($accused_name)) {
                return null;
            }

            $victim = $people[$victim_name];
            $accused = $people[$accused_name];
            $rewarded = $this->recently_accused($victim_name, $accused_name);

            if ($accused_name === $case->culprit) {
                $case->status = 'solved';
                $this->recover($victim, $case->losses);

                if (!$rewarded) {
                    $victim->reputation += config('investigation.solved_reputation');
                }

                $accused->reputation -= config('investigation.culprit_reputation');
                $accused->black_fan_until = Carbon::now()->addHours(config('investigation.black_fan_hours'));
            } else {
                $case->status = 'wrong';
                $victim->reputation -= config('investigation.wrong_reputation');

                if (!$rewarded) {
                    $accused->popularity += config('investigation.framed_popularity');
                }
            }

            foreach ([$victim, $accused] as $game_info) {
                // 與其他操作一致，名聲不會剛好是 0
                if ($game_info->reputation == 0) {
                    $game_info->reputation = 1;
                }
                $game_info->save();
            }

            $case->accused = $accused_name;
            $case->resolved_at = Carbon::now();
            $case->save();

            return $case;
        });
    }

    private function recently_accused(string $victim_name, string $accused_name)
    {
        return CaseFile::query()
            ->where('victim', $victim_name)
            ->where('accused', $accused_name)
            ->where('resolved_at', '>', Carbon::now()->subHours(config('investigation.reward_interval')))
            ->exists();
    }

    /**
     * 拿回一部分損失
     *
     * @param GameInfo $victim
     * @param array $losses
     */
    private function recover(GameInfo $victim, array $losses)
    {
        foreach (self::LOSS_KEYS as $key) {
            // 已畢業的偶像生命值為 0，只能透過轉生恢復
            if ($key === 'current_vitality' && $victim->graduate) {
                continue;
            }

            $victim->{$key} += (int) floor(($losses[$key] ?? 0) * config('investigation.recover_rate'));
        }

        $victim->current_vitality = min($victim->current_vitality, $victim->max_vitality);
    }
}
