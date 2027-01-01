<?php

namespace App\Http\Controllers\Api;

use App\Events\NewsEvent;
use App\Events\PromptEvent;
use App\Http\Controllers\Controller;
use App\Investigation\Detective;
use App\Models\CaseFile;
use App\Models\GameInfo;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CaseController extends Controller
{
    /**
     * 案件簿：自己的案件、貼貼的案件與自己犯下的案件
     *
     * @param Request $request
     * @param Detective $detective
     * @return JsonResponse
     */
    public function index(Request $request, Detective $detective)
    {
        $name = $request->user()->name;
        $game_info = $request->user()->GameInfo;
        $teetee = $game_info ? $detective->teetee($game_info) : null;

        $recent = fn () => CaseFile::query()
            ->where('created_at', '>', Carbon::now()->subDays(7))
            ->orderByDesc('id')
            ->limit(30);

        $cases = $recent()->where('victim', $name)->get();
        $crimes = $recent()->where('culprit', $name)->get();
        $teetee_cases = $teetee ? $recent()->open()->where('victim', $teetee->name)->get()
            // 嫌疑人不能介入調查
            ->reject(fn ($case) => in_array($name, $case->suspects, true))->values() : collect();

        $all = collect([...$cases, ...$crimes, ...$teetee_cases]);
        $people = GameInfo::query()
            ->with(['GameCharacter' => function ($query) {
                $query->select('tc_name', 'en_name', 'img_file_name');
            }])
            ->whereIn('name', $all->pluck('suspects')->flatten()
                ->merge($all->pluck('victim'))->merge($all->pluck('assistant'))->filter()->unique())
            ->get(['name', 'nickname', 'use_character', 'popularity', 'reputation', 'energy', 'resistance',
                'charm', 'rebirth_counter', 'signature', 'black_fan_until'])
            ->keyBy('name');

        $this->UsersNameEncrypt($people);

        return response()->json([
            'status' => 1,
            'cases' => $cases->map(fn ($case) => $this->case_info($case, $people)),
            'teetee_cases' => $teetee_cases->map(fn ($case) => $this->case_info($case, $people) + [
                'can_assist' => $case->can_assist($name)
            ]),
            'crimes' => $crimes->map(fn ($case) => $this->crime_info($case, $people))
        ]);
    }

    /**
     * 提供給被害人與其貼貼的案件資料，不可包含能看出真兇或假線索的內容
     *
     * @param CaseFile $case
     * @param Collection $people
     * @return array
     */
    private function case_info(CaseFile $case, Collection $people)
    {
        return [
            'id' => $case->id,
            'status' => $this->case_status($case),
            'victim' => optional($people->get($case->victim))->nickname,
            'attacks' => $case->attacks,
            'losses' => $case->losses,
            // 破案後才公布哪條線索是假的
            'clues' => $this->clues($case, $case->status === 'solved', $people),
            'suspects' => collect($case->suspects)->map(fn ($name) => $people->get($name))->filter()->values(),
            'accused' => $case->accused ? optional($people->get($case->accused))->name : null,
            'assistant' => $case->assistant ? optional($people->get($case->assistant))->nickname : null,
            'cleared' => $case->cleared ? optional($people->get($case->cleared))->name : null,
            'expires_at' => $case->expires_at,
            'created_at' => $case->created_at
        ];
    }

    /**
     * 提供給真兇自己的案件資料
     *
     * @param CaseFile $case
     * @param Collection $people
     * @return array
     */
    private function crime_info(CaseFile $case, Collection $people)
    {
        $nickname = fn ($name) => $name ? optional($people->get($name))->nickname : null;

        return [
            'id' => $case->id,
            'status' => $this->case_status($case),
            'victim' => $nickname($case->victim),
            'attacks' => $case->attacks,
            'clues' => $this->clues($case, true),
            'suspects' => collect($case->suspects)->reject(fn ($name) => $name === $case->culprit)
                ->map($nickname)->filter()->values(),
            'framed' => $nickname($case->framed),
            'accused' => $nickname($case->accused),
            'expires_at' => $case->expires_at,
            'created_at' => $case->created_at
        ];
    }

    private function case_status(CaseFile $case)
    {
        return $case->status === 'open' && $case->expires_at->isPast() ? 'expired' : $case->status;
    }

    /**
     * fake 只有確定可以公開時才提供；matches 由線索說明就能推得，不會透露真兇
     *
     * @param CaseFile $case
     * @param bool $reveal 是否公布假線索
     * @param Collection|null $people 提供時一併列出符合線索的嫌疑人
     * @return array
     */
    private function clues(CaseFile $case, bool $reveal, ?Collection $people = null)
    {
        $show_matches = $people && config('investigation.show_matches');

        return array_map(fn ($clue) => [
            'type' => $clue['type'],
            'text' => $clue['text'],
            'hint' => $clue['hint'],
        ] + ($show_matches ? [
            'matches' => collect($clue['matches'])->map(fn ($name) => optional($people->get($name))->name)->filter()->values()
        ] : []) + ($reveal ? ['fake' => !empty($clue['fake'])] : []), $case->clues);
    }

    /**
     * 貼貼作證，排除一名無辜的嫌疑人
     *
     * @param Request $request
     * @param Detective $detective
     * @param int $id
     * @return JsonResponse
     */
    public function assist(Request $request, Detective $detective, int $id)
    {
        try {
            $assistant = $request->user()->GameInfo()->firstOrFail();
            $case = $detective->assist($id, $assistant);
        } catch (DomainException $e) {
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ], 400);
        }

        $cleared = GameInfo::query()->where('name', $case->cleared)->value('nickname');

        $this->notify($case->Victim, 'success', "你的貼貼 $assistant->nickname 作證，兇手不是 $cleared", 'testified');

        return response()->json([
            'status' => 1,
            'cleared' => $cleared,
            'message' => '作證成功'
        ]);
    }

    /**
     * 開記者會指認
     *
     * @param Request $request
     * @param Detective $detective
     * @param int $id
     * @return JsonResponse
     */
    public function accuse(Request $request, Detective $detective, int $id)
    {
        $user = $request->user();
        $accused_name = $this->UserNameDecrypt((string) $request->post('suspect_name'));

        $before = $user->GameInfo->only(Detective::LOSS_KEYS);

        if (!$accused_name || !$case = $detective->accuse($id, $user->name, $accused_name)) {
            return response()->json([
                'status' => 0,
                'message' => '指認失敗，案件已結案、已逾期或對象不是嫌疑人'
            ], 400);
        }

        $solved = $case->status === 'solved';
        $victim = $user->GameInfo()->first();
        $accused = GameInfo::query()->find($accused_name);

        if ($solved) {
            $framed = $case->framed ? GameInfo::query()->where('name', $case->framed)->value('nickname') : null;

            event(new NewsEvent('success', "【快報】$victim->nickname 召開記者會，揪出黑粉 $accused->nickname"
                . ($framed ? " ，還拆穿了對 $framed 的嫁禍" : '')));
            $this->notify($accused, 'danger', "你被 $victim->nickname 揪出來了", 'caught');

            if ($case->assistant && $assistant = GameInfo::query()->find($case->assistant)) {
                $this->notify($assistant, 'success', "你的證詞幫 $victim->nickname 破案了", 'assist-solved');
            }
        } else {
            event(new NewsEvent('danger', "【快報】$victim->nickname 召開記者會指認 $accused->nickname ，結果抓錯人了"));
            $this->notify($accused, 'success', "你被 $victim->nickname 冤枉了，大家都很同情你", 'framed');

            // 只通知真兇本人，不對外透露
            if ($case->framed === $accused_name && $culprit = GameInfo::query()->find($case->culprit)) {
                $this->notify($culprit, 'success', "嫁禍成功，$accused->nickname 替你背了黑鍋", 'scapegoat');
            }
        }

        return response()->json([
            'status' => 1,
            'result' => $case->status,
            'before' => $before,
            'ability' => $victim->only(Detective::LOSS_KEYS),
            'message' => $solved ? '指認正確' : '指認錯誤'
        ]);
    }

    private function notify(GameInfo $game_info, string $type, string $message, string $action)
    {
        event(new PromptEvent(
            $this->UserNameEncrypt2($game_info->name . '|' . $game_info->User->logged_at),
            $type, $message, $action
        ));
    }
}
