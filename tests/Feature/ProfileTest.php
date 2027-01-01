<?php

namespace Tests\Feature;

use App\Models\CoolDown;
use App\Models\GameInfo;
use App\Models\OwnCharacter;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\CharactersUpMagTableSeeder;
use Database\Seeders\GameCharactersTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\UsesMemoryDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;

class ProfileTest extends TestCase
{
    use RefreshDatabase, UsesMemoryDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([GameCharactersTableSeeder::class, CharactersUpMagTableSeeder::class]);
        User::query()->forceCreate(['name' => 'player', 'password' => 'x', 'logged_at' => Carbon::now()]);
    }

    private function send($uri, $data)
    {
        $user = User::query()->where('name', 'player')->first();
        $this->actingAs($user);

        return $this->withHeader('Authorization', 'Bearer ' . JWTAuth::fromUser($user))->json('POST', "/api/$uri", $data);
    }

    private function build_profile($nickname)
    {
        OwnCharacter::query()->BuildDefaultOwnCharacter('player');
        GameInfo::query()->create([
            'name' => 'player', 'nickname' => $nickname, 'use_character' => 'Minato Aqua', 'popularity' => 1,
            'reputation' => 1, 'max_vitality' => 1, 'current_vitality' => 1, 'energy' => 1, 'resistance' => 1, 'charm' => 1
        ]);
        CoolDown::query()->create(['name' => 'player']);
    }

    public function testTeeteeAndSignatureAcceptBopomofoLikeNickname()
    {
        $this->build_profile('ㄚ玩家1');

        $this->send('update-teetee', ['teetee' => 'ㄅ小月2'])->assertOk();
        $this->send('update-signature', ['signature' => 'ㄏㄏ 晚安'])->assertOk();

        $game_info = GameInfo::query()->find('player');
        $this->assertSame('ㄅ小月2', $game_info->teetee);
        $this->assertSame('ㄏㄏ 晚安', $game_info->signature);
    }

    public function testRebirthHalvesReputationButNeverToZero()
    {
        $this->build_profile('player');

        foreach ([-1 => 1, 1 => 1, -3 => -1, 5 => 3, -5000 => -2500] as $before => $after) {
            GameInfo::query()->where('name', 'player')->update(['reputation' => $before]);
            $this->send('rebirth', ['character_name' => 'Minato Aqua'])->assertOk();
            $this->assertSame($after, (int) GameInfo::query()->find('player')->reputation);
        }
    }

    public function testTeeteeAndSignatureRejectHtml()
    {
        $this->build_profile('player');

        $this->send('update-teetee', ['teetee' => '<b>a</b>'])->assertStatus(400);
        $this->send('update-signature', ['signature' => '<b>a</b>'])->assertStatus(400);
    }
}
