<?php

namespace App\Investigation;

use App\Models\CaseFile;
use App\Models\GameInfo;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * 炎上搜查線：立案、蒐集線索、嫁禍、作證與指認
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
     * 攻擊前的準備：找出要併入的案件或建立新案，並視需要偽造線索
     *
     * @param GameInfo $victim
     * @param GameInfo $culprit
     * @param bool $frame 是否嫁禍
     * @param string|null $frame_nickname 嫁禍對象的暱稱，空白時隨機
     * @return array [尚未存檔的案件或 null, 偽造的線索或 null]
     * @throws DomainException 無法嫁禍
     */
    public function prepare(GameInfo $victim, GameInfo $culprit, bool $frame = false, ?string $frame_nickname = null)
    {
        $case = CaseFile::query()->open()
            ->where('victim', $victim->name)
            ->where('culprit', $culprit->name)
            ->first();

        $target = null;

        if ($frame) {
            if ($case && $case->framed) {
                throw new DomainException('這個案件已經嫁禍過了，每案只能嫁禍一次');
            }

            if ($culprit->energy <= config('investigation.frame_energy')) {
                throw new DomainException('精力不足，無法嫁禍');
            }

            $target = $frame_nickname ? $this->find_target($victim, $culprit, $frame_nickname, $case) : null;
        }

        if (!$case) {
            $suspects = $victim->name === $culprit->name ? [] : $this->pick_suspects($victim, $culprit, $target);

            if (count($suspects) < 2) {
                if ($frame) {
                    throw new DomainException('目前沒有其他可疑的人，無法嫁禍');
                }

                return [null, null];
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

        return [$case, $frame ? $this->forge($case, $target) : null];
    }

    /**
     * 確認指定的嫁禍對象
     *
     * @param GameInfo $victim
     * @param GameInfo $culprit
     * @param string $nickname
     * @param CaseFile|null $case
     * @return string
     * @throws DomainException
     */
    private function find_target(GameInfo $victim, GameInfo $culprit, string $nickname, ?CaseFile $case)
    {
        $target = GameInfo::query()->where('nickname', $nickname)->first();

        if ($case) {
            $innocents = array_diff($case->suspects, [$culprit->name, $case->cleared]);

            if (!$target || !in_array($target->name, $innocents, true)) {
                $names = GameInfo::query()->whereIn('name', $innocents)->pluck('nickname')->join('、');

                throw new DomainException("對方不在這個案件的嫌疑人中，可以嫁禍給：$names");
            }

            return $target->name;
        }

        if (!$target) {
            throw new DomainException('找不到要嫁禍的人');
        }

        if (in_array($target->name, [$victim->name, $culprit->name], true)
            || $target->graduate || $this->is_teetee($victim, $target)) {
            throw new DomainException('不能嫁禍給自己、被害人、被害人的貼貼或已畢業的偶像');
        }

        return $target->name;
    }

    /**
     * 偽造線索
     *
     * @param CaseFile $case
     * @param string|null $target 空白時隨機
     * @return array
     * @throws DomainException
     */
    private function forge(CaseFile $case, ?string $target)
    {
        $suspects = $this->traits($case);
        $targets = $target ? [$target] : Arr::shuffle(array_diff($case->suspects, [$case->culprit, $case->cleared]));

        foreach ($targets as $name) {
            if (isset($suspects[$name]) && $clue = $this->clue_generator->forge($suspects, $case->culprit, $name, $case->clues)) {
                $case->framed = $name;

                return $clue;
            }
        }

        throw new DomainException($target ? '你和對方太像了，找不到能栽贓的特徵' : '找不到能栽贓的人');
    }

    /**
     * 記錄一次攻擊：同一人再次攻擊會併入原案，並多一條線索
     *
     * @param CaseFile $case prepare() 準備好的案件
     * @param array|null $fake_clue 偽造的線索，會取代這次的真線索
     * @param GameInfo $victim 被攻擊後的資料
     * @param string $attack_type
     * @param array $before 被攻擊前的能力
     * @return CaseFile
     */
    public function record(CaseFile $case, ?array $fake_clue, GameInfo $victim, string $attack_type, array $before)
    {
        $attacks = $case->attacks;
        $attacks[$attack_type] = ($attacks[$attack_type] ?? 0) + 1;
        $case->attacks = $attacks;

        $losses = $case->losses;
        foreach (self::LOSS_KEYS as $key) {
            $losses[$key] = ($losses[$key] ?? 0) + max(0, $before[$key] - $victim->{$key});
        }
        $case->losses = $losses;

        $clue = $fake_clue ?? $this->clue_generator->generate($this->traits($case), $case->culprit, $case->clues);

        if ($clue) {
            $case->clues = array_merge($case->clues, [$clue]);
        }

        $case->save();

        return $case;
    }

    /**
     * 嫌疑人當下的特徵
     *
     * @param CaseFile $case
     * @return array
     */
    private function traits(CaseFile $case)
    {
        return GameInfo::query()->whereIn('name', $case->suspects)
            ->get(['name', 'popularity', 'reputation', 'charm', 'energy', 'resistance', 'rebirth_counter', 'signature'])
            ->keyBy('name')->toArray();
    }

    /**
     * 互相設為貼貼的夥伴
     *
     * @param GameInfo $game_info
     * @return GameInfo|null
     */
    public function teetee(GameInfo $game_info)
    {
        if (!$game_info->teetee) {
            return null;
        }

        return GameInfo::query()
            ->where('nickname', $game_info->teetee)
            ->where('teetee', $game_info->nickname)
            ->where('name', '!=', $game_info->name)
            ->first();
    }

    private function is_teetee(GameInfo $game_info, GameInfo $other)
    {
        $teetee = $this->teetee($game_info);

        return $teetee && $teetee->name === $other->name;
    }

    /**
     * 貼貼作證，隨機排除一名無辜的嫌疑人
     *
     * @param int $case_id
     * @param GameInfo $assistant
     * @return CaseFile
     * @throws DomainException
     */
    public function assist(int $case_id, GameInfo $assistant)
    {
        return DB::transaction(function () use ($case_id, $assistant) {
            // 鎖定案件，避免同時送出兩次而排除多人
            $case = CaseFile::query()->open()->lockForUpdate()->find($case_id);
            $teetee = $this->teetee($assistant);

            if (!$case || !$teetee || $teetee->name !== $case->victim) {
                throw new DomainException('作證失敗，案件已結案、已逾期或對方不是你的貼貼');
            }

            if (!$case->can_assist($assistant->name)) {
                throw new DomainException('作證失敗，這個案件無法再作證');
            }

            $case->assistant = $assistant->name;
            $case->cleared = Arr::random(array_values(array_diff($case->suspects, [$case->culprit])));
            $case->save();

            return $case;
        });
    }

    /**
     * 挑選嫌疑人，從最近有動作的玩家中抽出
     *
     * @param GameInfo $victim
     * @param GameInfo $culprit
     * @param string|null $target 被嫁禍的人，一定會列入
     * @return array
     */
    private function pick_suspects(GameInfo $victim, GameInfo $culprit, ?string $target)
    {
        $required = array_filter([$culprit->name, $target]);
        // 互相貼貼的夥伴不能攻擊自己，不列入嫌疑人
        $teetee = $this->teetee($victim);

        return GameInfo::query()
            ->whereNotIn('name', array_filter([$victim->name, optional($teetee)->name, ...$required]))
            ->where('graduate', false)
            ->orderByDesc('updated_at')->limit(50)->pluck('name')
            ->shuffle()
            ->take(config('investigation.suspects') - count($required))
            ->merge($required)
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

            if (!$case || !in_array($accused_name, $case->suspects, true) || $accused_name === $case->cleared) {
                return null;
            }

            $people = GameInfo::query()->whereIn('name', array_filter([$victim_name, $accused_name, $case->assistant]))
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

                    if ($people->has($case->assistant)) {
                        $people[$case->assistant]->reputation += config('investigation.assist_reputation');
                    }
                }

                $accused->reputation -= config('investigation.culprit_reputation')
                    + ($case->framed ? config('investigation.frame_reputation') : 0);
                $accused->black_fan_until = Carbon::now()->addHours(config('investigation.black_fan_hours'));
            } else {
                $case->status = 'wrong';
                $victim->reputation -= config('investigation.wrong_reputation');

                if (!$rewarded) {
                    $accused->popularity += config('investigation.framed_popularity');
                }
            }

            foreach ($people as $game_info) {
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
