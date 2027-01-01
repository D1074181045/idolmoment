<?php

namespace Tests\Unit;

use App\Investigation\ClueGenerator;
use PHPUnit\Framework\TestCase;

class ClueGeneratorTest extends TestCase
{
    private function suspect($seed, $signature)
    {
        return [
            'popularity' => $seed * 1000, 'charm' => $seed * 7 % 11, 'energy' => $seed * 5 % 13, 'resistance' => $seed * 3 % 7,
            'reputation' => $seed % 2 ? 500 : -500, 'rebirth_counter' => $seed % 3, 'signature' => $signature
        ];
    }

    private function suspects()
    {
        return [
            'a' => $this->suspect(1, '草莓牛奶'), 'b' => $this->suspect(2, null), 'c' => $this->suspect(3, 'Hello 大家'),
            'd' => $this->suspect(4, '草地'), 'e' => $this->suspect(5, 'hi'), 'f' => $this->suspect(6, '')
        ];
    }

    public function testCluesAlwaysFitTheCulpritAndNarrowTheSuspects()
    {
        $generator = new ClueGenerator();

        foreach (array_keys($this->suspects()) as $culprit) {
            for ($round = 0; $round < 50; $round++) {
                $clues = [];
                $remaining = array_keys($this->suspects());

                while ($clue = $generator->generate($this->suspects(), $culprit, $clues)) {
                    $this->assertContains($culprit, $clue['matches']);
                    $this->assertNotContains($clue['type'], array_column($clues, 'type'));

                    $next = array_intersect($remaining, $clue['matches']);
                    $this->assertLessThan(count($remaining), count($next));

                    if (!$clues) {
                        $this->assertGreaterThan(1, count($next), '第一條線索不應直接鎖定真兇');
                    }

                    $remaining = $next;
                    $clues[] = $clue;
                }

                $this->assertNotEmpty($clues);
            }
        }
    }

    public function testNoClueWhenSuspectsAreIndistinguishable()
    {
        $same = $this->suspect(1, '一樣');

        $this->assertNull((new ClueGenerator())->generate(['a' => $same, 'b' => $same], 'a'));
    }

    public function testForgedClueFitsTheTargetButNotTheCulprit()
    {
        $generator = new ClueGenerator();

        for ($round = 0; $round < 200; $round++) {
            $real = $generator->generate($this->suspects(), 'a');
            $fake = $generator->forge($this->suspects(), 'a', 'd', [$real]);

            $this->assertTrue($fake['fake']);
            $this->assertContains('d', $fake['matches']);
            $this->assertNotContains('a', $fake['matches']);
            $this->assertNotSame($real['type'], $fake['type']);

            // 有假線索之後，仍能產生符合真兇的真線索
            $next = $generator->generate($this->suspects(), 'a', [$fake]);
            $this->assertContains('a', $next['matches']);
            $this->assertArrayNotHasKey('fake', $next);
        }
    }

    public function testCannotForgeWhenTargetLooksLikeTheCulprit()
    {
        $same = $this->suspect(1, '一樣');

        $this->assertNull((new ClueGenerator())->forge(['a' => $same, 'b' => $same], 'a', 'b'));
    }
}
