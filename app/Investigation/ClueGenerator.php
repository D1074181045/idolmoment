<?php

namespace App\Investigation;

/**
 * 依真兇案發當下的狀態產生線索
 *
 * 真線索一定符合真兇，也一定能排除至少一名嫌疑人；
 * 假線索則符合被嫁禍的人，並把真兇排除在外。
 */
class ClueGenerator
{
    // 能力 => [名稱, 偏高時的描述, 偏低時的描述]
    private const ABILITIES = [
        'popularity' => ['人氣', '信封是特別訂製的，看來是個大人物', '信封是超商隨手買的，看來還沒什麼名氣'],
        'charm' => ['魅力', '信紙上有淡淡的香水味', '信紙樸素到連一張貼紙都沒有'],
        'energy' => ['精力', '字跡力道十足，筆尖都把紙戳破了', '字跡有氣無力，像是寫到一半睡著了'],
        'resistance' => ['抗壓性', '整封信冷靜得出奇，一個塗改都沒有', '信上滿是塗改，寄件人似乎很緊張'],
    ];

    /**
     * 產生一條新線索
     *
     * @param array $suspects 使用者名稱 => 能力、轉生次數與簽名檔
     * @param string $culprit 真兇的使用者名稱
     * @param array $clues 已有的線索
     * @return array|null 沒有能縮小範圍的線索時為 null
     */
    public function generate(array $suspects, string $culprit, array $clues = [])
    {
        $known = array_column($clues, 'type');
        $remaining = array_keys($suspects);

        foreach ($clues as $clue) {
            if (empty($clue['fake'])) {
                $remaining = array_intersect($remaining, $clue['matches']);
            }
        }

        $candidates = array_filter($this->candidates($suspects, $culprit), function ($clue) use ($known, $remaining) {
            return !in_array($clue['type'], $known, true)
                && count(array_intersect($remaining, $clue['matches'])) < count($remaining);
        });

        return $this->choose($candidates, $clues);
    }

    /**
     * 偽造一條指向別人的線索
     *
     * @param array $suspects
     * @param string $culprit
     * @param string $target 被嫁禍的人
     * @param array $clues 已有的線索
     * @return array|null 兩人沒有能區分的特徵時為 null
     */
    public function forge(array $suspects, string $culprit, string $target, array $clues = [])
    {
        $known = array_column($clues, 'type');

        $clue = $this->choose(array_filter($this->candidates($suspects, $target), function ($clue) use ($known, $culprit) {
            return !in_array($clue['type'], $known, true) && !in_array($culprit, $clue['matches'], true);
        }), $clues);

        return $clue ? $clue + ['fake' => true] : null;
    }

    /**
     * 隨機選出一條線索
     *
     * @param array $candidates
     * @param array $clues 已有的線索
     * @return array|null
     */
    private function choose(array $candidates, array $clues)
    {
        // 第一條線索盡量不要直接鎖定一個人，保留推理空間
        if (empty($clues)) {
            $vague = array_filter($candidates, function ($clue) {
                return count($clue['matches']) > 1;
            });
            $candidates = $vague ?: $candidates;
        }

        return empty($candidates) ? null : $candidates[array_rand($candidates)];
    }

    /**
     * 所有符合某位嫌疑人的線索
     *
     * @param array $suspects
     * @param string $culprit
     * @return array
     */
    private function candidates(array $suspects, string $culprit)
    {
        $self = $suspects[$culprit];
        $clues = [];

        foreach (self::ABILITIES as $key => [$name, $high, $low]) {
            $half = (int) ceil(count($suspects) / 2);
            $values = array_column($suspects, $key);

            rsort($values);
            $clues[] = $this->clue($suspects, $key, $high, "案發時{$name}在嫌疑人中排前 %d 名",
                fn ($suspect) => $suspect[$key] >= $values[$half - 1]);

            sort($values);
            $clues[] = $this->clue($suspects, $key, $low, "案發時{$name}在嫌疑人中排後 %d 名",
                fn ($suspect) => $suspect[$key] <= $values[$half - 1]);
        }

        $clues[] = $self['reputation'] < 0
            ? $this->clue($suspects, 'reputation', '寄件人似乎不怕名聲掃地', '案發時名聲是負的', fn ($suspect) => $suspect['reputation'] < 0)
            : $this->clue($suspects, 'reputation', '語氣客氣得詭異，像是很愛惜羽毛的人', '案發時名聲是正的', fn ($suspect) => $suspect['reputation'] >= 0);

        $clues[] = $self['rebirth_counter'] > 0
            ? $this->clue($suspects, 'rebirth', '字跡老練，像是重活過好幾次的人', '轉生過', fn ($suspect) => $suspect['rebirth_counter'] > 0)
            : $this->clue($suspects, 'rebirth', '手法生澀，怎麼看都是這一世才入行的新人', '從未轉生', fn ($suspect) => $suspect['rebirth_counter'] == 0);

        $clues[] = $this->signature_clue($suspects, $culprit);

        return array_filter($clues, fn ($clue) => in_array($culprit, $clue['matches'], true));
    }

    /**
     * 簽名檔的線索
     *
     * @param array $suspects
     * @param string $culprit
     * @return array
     */
    private function signature_clue(array $suspects, string $culprit)
    {
        $signature = $this->normalize($suspects[$culprit]['signature']);

        if ($signature === '') {
            return $this->clue($suspects, 'signature', '信末空空如也，連一句話都不肯留', '案發時簽名檔是空白的',
                fn ($suspect) => $this->normalize($suspect['signature']) === '');
        }

        $char = mb_substr($signature, random_int(0, mb_strlen($signature) - 1), 1);

        return $this->clue($suspects, 'signature', "信末有個沒擦乾淨的「{$char}」字", '案發時簽名檔裡有這個字',
            fn ($suspect) => mb_strpos($this->normalize($suspect['signature']), $char) !== false);
    }

    private function normalize($signature)
    {
        return mb_strtolower(preg_replace('/\s+/u', '', (string) $signature));
    }

    private function clue(array $suspects, string $type, string $text, string $hint, callable $match)
    {
        $matches = array_map('strval', array_keys(array_filter($suspects, $match)));

        return [
            'type' => $type,
            'text' => $text,
            'hint' => sprintf($hint, count($matches)),
            'matches' => $matches
        ];
    }
}
