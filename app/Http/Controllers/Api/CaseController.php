<?php

namespace App\Http\Controllers\Api;

use App\Events\NewsEvent;
use App\Events\PromptEvent;
use App\Http\Controllers\Controller;
use App\Investigation\Detective;
use App\Models\CaseFile;
use App\Models\GameInfo;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CaseController extends Controller
{
    /**
     * 自己的案件簿
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        $cases = CaseFile::query()
            ->where('victim', $request->user()->name)
            ->where('created_at', '>', Carbon::now()->subDays(7))
            ->orderByDesc('id')
            ->limit(30)
            ->get();

        $people = GameInfo::query()
            ->with(['GameCharacter' => function ($query) {
                $query->select('tc_name', 'en_name', 'img_file_name');
            }])
            ->whereIn('name', $cases->pluck('suspects')->flatten()->unique())
            ->get(['name', 'nickname', 'use_character', 'popularity', 'reputation', 'energy', 'resistance',
                'charm', 'rebirth_counter', 'signature', 'black_fan_until'])
            ->keyBy('name');

        $this->UsersNameEncrypt($people);

        return response()->json([
            'status' => 1,
            'cases' => $cases->map(function ($case) use ($people) {
                $is_open = $case->status === 'open' && $case->expires_at->isFuture();

                return [
                    'id' => $case->id,
                    'status' => $case->status === 'open' && !$is_open ? 'expired' : $case->status,
                    'attacks' => $case->attacks,
                    'losses' => $case->losses,
                    // matches 是用來產生線索的內部資料，不提供給玩家
                    'clues' => array_map(function ($clue) {
                        return ['text' => $clue['text'], 'hint' => $clue['hint']];
                    }, $case->clues),
                    'suspects' => collect($case->suspects)->map(fn ($name) => $people->get($name))->filter()->values(),
                    'accused' => $case->accused ? optional($people->get($case->accused))->name : null,
                    'expires_at' => $case->expires_at,
                    'created_at' => $case->created_at
                ];
            })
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

        event(new NewsEvent($solved ? 'success' : 'danger', $solved
            ? "【快報】$victim->nickname 召開記者會，揪出黑粉 $accused->nickname"
            : "【快報】$victim->nickname 召開記者會指認 $accused->nickname ，結果抓錯人了"
        ));

        event(new PromptEvent(
            $this->UserNameEncrypt2($accused->name . '|' . $accused->User->logged_at),
            $solved ? 'danger' : 'success',
            $solved ? "你被 $victim->nickname 揪出來了" : "你被 $victim->nickname 冤枉了，大家都很同情你",
            $solved ? 'caught' : 'framed'
        ));

        return response()->json([
            'status' => 1,
            'result' => $case->status,
            'before' => $before,
            'ability' => $victim->only(Detective::LOSS_KEYS),
            'message' => $solved ? '指認正確' : '指認錯誤'
        ]);
    }
}
