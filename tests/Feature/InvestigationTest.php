<?php

namespace Tests\Feature;

use App\Events\ChatRoomEvent;
use App\Events\NewsEvent;
use App\Events\PromptEvent;
use App\Models\CaseFile;
use App\Models\CoolDown;
use App\Models\GameInfo;
use App\Models\OwnCharacter;
use App\Models\User;
use App\Other\UserNameCrypto;
use Carbon\Carbon;
use Database\Seeders\CharactersUpMagTableSeeder;
use Database\Seeders\GameCharactersTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class InvestigationTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = parent::createApplication();

        // RefreshDatabase 會清空資料庫，因此固定使用獨立的記憶體連線。
        // 不能直接改寫既有連線的設定：連線可能在啟動時就已建立，仍會連到 .env 指定的資料庫
        $app['config']->set('database.connections.testing_memory', [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true
        ]);
        $app['config']->set('database.default', 'testing_memory');

        if ($app['db']->connection()->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('測試必須使用記憶體資料庫');
        }

        $app['config']->set('jwt.secret', str_repeat('s', 64));

        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([GameCharactersTableSeeder::class, CharactersUpMagTableSeeder::class]);
        Event::fake([ChatRoomEvent::class, NewsEvent::class, PromptEvent::class]);

        foreach (['victim', 'culprit', 'u1', 'u2', 'u3', 'u4', 'u5', 'u6'] as $i => $name) {
            User::query()->forceCreate(['name' => $name, 'password' => 'x', 'logged_at' => Carbon::now()]);
            OwnCharacter::query()->BuildDefaultOwnCharacter($name);
            GameInfo::query()->create([
                'name' => $name, 'nickname' => "nick$i", 'use_character' => 'Minato Aqua', 'popularity' => 100000 + $i * 1000,
                'reputation' => 5000, 'max_vitality' => 800, 'current_vitality' => 700, 'energy' => 500 + $i * 10,
                'resistance' => 500 - $i * 10, 'charm' => 100 + $i * 7 % 30, 'signature' => "s$i"
            ]);
            CoolDown::query()->create(['name' => $name]);
        }
    }

    private function request_as($name, $method, $uri, $data = [])
    {
        $user = User::query()->where('name', $name)->first();
        $this->actingAs($user);

        return $this->withHeader('Authorization', 'Bearer ' . JWTAuth::fromUser($user))->json($method, "/api/$uri", $data);
    }

    private function attack($from = 'culprit', $type = 'defame', $to = 'victim')
    {
        return $this->operate($from, $type, $to)->assertOk();
    }

    private function operate($from, $type, $to, $data = [])
    {
        CoolDown::query()->where('name', $from)->update(['operating' => null]);

        return $this->request_as($from, 'POST', 'operating', [
            'opposite_name' => UserNameCrypto::UserNameEncrypt2($to), 'operating_type' => $type
        ] + $data);
    }

    private function frame($nickname = null)
    {
        return $this->operate('culprit', 'defame', 'victim', ['frame' => true, 'frame_nickname' => $nickname]);
    }

    private function pair($a, $b)
    {
        $a = GameInfo::query()->find($a);
        $b = GameInfo::query()->find($b);
        $a->update(['teetee' => $b->nickname]);
        $b->update(['teetee' => $a->nickname]);
    }

    private function assist($name, CaseFile $case)
    {
        return $this->request_as($name, 'POST', "cases/$case->id/assist");
    }

    private function accuse($name, CaseFile $case)
    {
        return $this->request_as('victim', 'POST', "cases/$case->id/accuse", ['suspect_name' => UserNameCrypto::UserNameEncrypt2($name)]);
    }

    public function testRepeatedAttacksMergeIntoOneCaseAndAddClues()
    {
        $this->attack();
        $this->attack('culprit', 'send-blade');
        $this->attack('u1');

        $this->assertSame(2, CaseFile::query()->count());
        $case = CaseFile::query()->where('culprit', 'culprit')->first();

        $this->assertSame(['defame' => 1, 'send-blade' => 1], $case->attacks);
        $this->assertCount(2, $case->clues);
        $this->assertCount(6, $case->suspects);
        $this->assertContains('culprit', $case->suspects);
        $this->assertNotContains('victim', $case->suspects);
        $this->assertGreaterThan(0, $case->losses['popularity']);
        $this->assertGreaterThan(0, $case->losses['current_vitality']);

        $this->request_as('victim', 'GET', 'my-profile')->assertJson(['open_cases' => 2]);
    }

    public function testSupportDoesNotOpenCase()
    {
        $this->attack('culprit', 'endorse');
        $this->attack('culprit', 'donate');

        $this->assertSame(0, CaseFile::query()->count());
    }

    public function testCasebookNeverRevealsCulprit()
    {
        $this->attack();

        $response = $this->request_as('victim', 'GET', 'cases')->assertOk()->assertJsonCount(6, 'cases.0.suspects');
        $this->assertSame(['id', 'status', 'victim', 'attacks', 'losses', 'clues', 'suspects', 'accused', 'assistant', 'cleared', 'expires_at', 'created_at'],
            array_keys($response->json('cases.0')));
        $this->assertSame(['type', 'text', 'hint', 'matches'], array_keys($response->json('cases.0.clues.0')));
        $this->assertStringNotContainsString('culprit', $response->getContent());

        // 符合線索的人都在嫌疑人之中，且數量與案件紀錄一致
        $matches = $response->json('cases.0.clues.0.matches');
        $this->assertCount(count(CaseFile::query()->first()->clues[0]['matches']), $matches);
        $this->assertEmpty(array_diff($matches, array_column($response->json('cases.0.suspects'), 'name')));

        // 別人看不到這個案件
        $this->request_as('culprit', 'GET', 'cases')->assertJsonCount(0, 'cases');
    }

    public function testCorrectAccusation()
    {
        $this->attack();
        $case = CaseFile::query()->first();
        $victim = GameInfo::query()->find('victim');
        $culprit = GameInfo::query()->find('culprit');

        $this->accuse('culprit', $case)->assertOk()->assertJson(['result' => 'solved']);

        $this->assertSame($victim->popularity + intdiv($case->losses['popularity'], 2), $victim->fresh()->popularity);
        $this->assertSame($victim->reputation + intdiv($case->losses['reputation'], 2) + 1000, $victim->fresh()->reputation);
        $this->assertSame($culprit->reputation - 3000, $culprit->fresh()->reputation);
        $this->assertTrue($culprit->fresh()->black_fan);
        Event::assertDispatched(NewsEvent::class);
        Event::assertDispatched(PromptEvent::class, fn ($event) => $event->action === 'caught');

        // 結案後不能再指認
        $this->accuse('culprit', $case)->assertStatus(400);

        $this->travel(25)->hours();
        $this->assertFalse($culprit->fresh()->black_fan);
    }

    public function testWrongAccusationRewardsSamePersonOnlyOnceADay()
    {
        $popularity = GameInfo::query()->find('u1')->popularity;

        foreach ([8000, 8000] as $total) {
            $this->attack();
            $case = CaseFile::query()->latest('id')->first();
            $case->update(['suspects' => ['culprit', 'u1']]);
            $reputation = GameInfo::query()->find('victim')->reputation;

            $this->accuse('u1', $case)->assertOk()->assertJson(['result' => 'wrong']);

            $this->assertSame($popularity + $total, GameInfo::query()->find('u1')->popularity);
            $this->assertSame($reputation - 2000, GameInfo::query()->find('victim')->reputation);
            $this->assertFalse(GameInfo::query()->find('culprit')->black_fan);
        }

        Event::assertDispatched(PromptEvent::class, fn ($event) => $event->action === 'framed');
    }

    public function testRejectsInvalidAccusations()
    {
        $this->attack();
        $case = CaseFile::query()->first();
        $outsider = collect(['u1', 'u2', 'u3', 'u4', 'u5', 'u6'])->diff($case->suspects)->first();

        $this->accuse($outsider, $case)->assertStatus(400);
        $this->request_as('u1', 'POST', "cases/$case->id/accuse", ['suspect_name' => UserNameCrypto::UserNameEncrypt2('culprit')])->assertStatus(400);
        $this->request_as('victim', 'POST', "cases/$case->id/accuse", ['suspect_name' => 'garbage'])->assertStatus(400);

        $this->travel(25)->hours();
        $this->accuse('culprit', $case)->assertStatus(400);
        $this->request_as('victim', 'GET', 'cases')->assertJsonPath('cases.0.status', 'expired');
        $this->assertSame('open', $case->fresh()->status);
    }

    public function testTeeteePartnerIsNeverSuspect()
    {
        GameInfo::query()->find('victim')->update(['teetee' => 'nick2']);
        GameInfo::query()->find('u1')->update(['teetee' => 'nick0']);

        for ($i = 0; $i < 8; $i++) {
            CaseFile::query()->delete();
            $this->attack();
            $this->assertNotContains('u1', CaseFile::query()->first()->suspects);
        }
    }

    public function testNoCaseWhenCulpritIsTheOnlySuspect()
    {
        GameInfo::query()->whereNotIn('name', ['victim', 'culprit'])->update(['graduate' => true]);
        $this->attack();

        $this->assertSame(0, CaseFile::query()->count());
    }

    public function testGraduatedVictimCanStillAccuse()
    {
        GameInfo::query()->find('victim')->update(['current_vitality' => 1]);
        $this->attack('culprit', 'send-blade');
        $this->accuse('culprit', CaseFile::query()->first())->assertOk();

        $victim = GameInfo::query()->find('victim');
        $this->assertEquals(1, $victim->graduate);
        $this->assertSame(0, $victim->current_vitality);
    }

    public function testFramingReplacesTheClueAndCostsEnergy()
    {
        $energy = GameInfo::query()->find('culprit')->energy;

        $this->frame('nick4')->assertOk()->assertJsonPath('ability.self.energy', $energy - 200);

        $case = CaseFile::query()->first();
        $this->assertSame($energy - 200, GameInfo::query()->find('culprit')->energy);
        $this->assertSame('u3', $case->framed);
        $this->assertCount(6, $case->suspects);
        $this->assertContains('u3', $case->suspects);
        $this->assertCount(1, $case->clues);
        $this->assertContains('u3', $case->clues[0]['matches']);
        $this->assertNotContains('culprit', $case->clues[0]['matches']);

        // 每案只能嫁禍一次，而且失敗時不會發動攻擊
        $popularity = GameInfo::query()->find('victim')->popularity;
        $this->frame()->assertStatus(400);
        $this->assertSame($popularity, GameInfo::query()->find('victim')->popularity);
        $this->assertSame($energy - 200, GameInfo::query()->find('culprit')->energy);
        $this->assertNull(CoolDown::query()->where('name', 'culprit')->value('operating'));

        $this->attack();
        $this->assertContains('culprit', $case->fresh()->clues[1]['matches']);
    }

    public function testRandomFramingAndExistingCase()
    {
        $this->attack();
        $case = CaseFile::query()->first();
        $outsider = GameInfo::query()->whereIn('name', ['u1', 'u2', 'u3', 'u4', 'u5', 'u6'])
            ->whereNotIn('name', $case->suspects)->first();

        $this->frame($outsider->nickname)->assertStatus(400);
        $this->frame()->assertOk();

        $case = $case->fresh();
        $this->assertCount(2, $case->clues);
        $this->assertContains($case->framed, $case->suspects);
        $this->assertNotSame('culprit', $case->framed);
    }

    public function testRejectsInvalidFraming()
    {
        $this->pair('victim', 'u1');
        GameInfo::query()->find('u2')->update(['graduate' => true]);

        // 被害人、自己、被害人的貼貼、已畢業、不存在
        foreach (['nick0', 'nick1', 'nick2', 'nick3', 'nobody'] as $nickname) {
            $this->frame($nickname)->assertStatus(400);
        }

        GameInfo::query()->find('culprit')->update(['energy' => 200]);
        $this->frame()->assertStatus(400);

        $this->assertSame(0, CaseFile::query()->count());
        $this->assertSame(100000, GameInfo::query()->find('victim')->popularity);

        // 聲援與斗內不受嫁禍選項影響
        $this->operate('culprit', 'endorse', 'victim', ['frame' => true])->assertOk();
        $this->assertSame(200, GameInfo::query()->find('culprit')->energy);
    }

    public function testMatchesCanBeTurnedOff()
    {
        config(['investigation.show_matches' => false]);
        $this->attack();

        $response = $this->request_as('victim', 'GET', 'cases');
        $this->assertSame(['type', 'text', 'hint'], array_keys($response->json('cases.0.clues.0')));
    }

    public function testActiveIdolRankAndChatAvatar()
    {
        GameInfo::query()->find('victim')->update(['popularity' => 900000]);
        GameInfo::query()->find('u1')->update(['popularity' => 800000]);

        $this->request_as('victim', 'GET', 'change-page?page=1&popularity=900000')->assertJson(['first_rank' => 1]);
        $this->request_as('victim', 'GET', 'change-page?page=1&popularity=800000')
            ->assertJson(['first_rank' => 2])->assertJsonPath('idol_list.0.nickname', GameInfo::query()->find('u1')->nickname);

        $this->request_as('victim', 'POST', 'create-message', ['message' => '大家好'])->assertOk();
        $img_file_name = GameInfo::query()->find('victim')->GameCharacter->img_file_name;
        $this->request_as('victim', 'GET', 'get-chats')->assertJsonPath('chat_messages.0.img_file_name', $img_file_name);
        Event::assertDispatched(ChatRoomEvent::class, fn ($event) => $event->img_file_name === $img_file_name);
    }

    public function testVictimCannotTellWhichClueIsForgedUntilSolved()
    {
        $this->frame('nick4');
        $this->attack();
        $case = CaseFile::query()->first();

        $response = $this->request_as('victim', 'GET', 'cases');
        $this->assertSame(array_fill(0, 2, ['type', 'text', 'hint', 'matches']), array_map('array_keys', $response->json('cases.0.clues')));
        $this->assertArrayNotHasKey('framed', $response->json('cases.0'));

        // 真兇看得到自己的犯案紀錄
        $this->request_as('culprit', 'GET', 'cases')->assertJsonPath('crimes.0.framed', 'nick4')
            ->assertJsonPath('crimes.0.clues.0.fake', true)->assertJsonPath('crimes.0.clues.1.fake', false)
            ->assertJsonCount(5, 'crimes.0.suspects');

        GameInfo::query()->find('culprit')->update(['reputation' => 9000]);
        $this->accuse('culprit', $case)->assertOk();
        $this->assertSame(4000, GameInfo::query()->find('culprit')->reputation);
        $this->request_as('victim', 'GET', 'cases')->assertJsonPath('cases.0.clues.0.fake', true);
        Event::assertDispatched(NewsEvent::class, fn ($event) => str_contains($event->message, 'nick4'));
    }

    public function testOnlyCulpritIsToldWhenFramingWorks()
    {
        $this->frame('nick4');
        $this->accuse('u3', CaseFile::query()->first())->assertOk()->assertJson(['result' => 'wrong']);

        Event::assertDispatched(PromptEvent::class, fn ($event) => $event->action === 'scapegoat');
        $this->assertStringNotContainsString('fake', $this->request_as('victim', 'GET', 'cases')->getContent());
    }

    public function testTeeteeClearsAnInnocentSuspectOnce()
    {
        $this->pair('victim', 'u1');
        $this->attack();
        $case = CaseFile::query()->first();
        Event::assertDispatched(PromptEvent::class, fn ($event) => $event->action === 'teetee-attacked');

        $this->request_as('u1', 'GET', 'my-profile')->assertJson(['open_cases' => 1]);
        $response = $this->request_as('u1', 'GET', 'cases')->assertJsonCount(1, 'teetee_cases')->assertJsonPath('teetee_cases.0.can_assist', true);
        $this->assertStringNotContainsString('culprit', $response->getContent());

        $this->assist('u1', $case)->assertOk();
        $case = $case->fresh();
        $this->assertSame('u1', $case->assistant);
        $this->assertContains($case->cleared, $case->suspects);
        $this->assertNotSame('culprit', $case->cleared);
        Event::assertDispatched(PromptEvent::class, fn ($event) => $event->action === 'testified');

        $this->assist('u1', $case)->assertStatus(400);
        $this->request_as('u1', 'GET', 'my-profile')->assertJson(['open_cases' => 0]);

        // 已排除的人不能再指認
        $this->accuse($case->cleared, $case)->assertStatus(400);

        $reputation = GameInfo::query()->find('u1')->reputation;
        $this->accuse('culprit', $case)->assertOk();
        $this->assertSame($reputation + 500, GameInfo::query()->find('u1')->reputation);
        Event::assertDispatched(PromptEvent::class, fn ($event) => $event->action === 'assist-solved');
    }

    public function testOnlyMutualTeeteeOutsideTheCaseCanAssist()
    {
        $this->attack();
        $case = CaseFile::query()->first();
        $suspect = collect($case->suspects)->first(fn ($name) => $name !== 'culprit');

        $this->assist('u1', $case)->assertStatus(400);

        // 事後才和嫌疑人或真兇貼貼，也不能作證或看到案件
        foreach ([$suspect, 'culprit'] as $name) {
            $this->pair('victim', $name);
            $this->assist($name, $case)->assertStatus(400);
            $this->request_as($name, 'GET', 'cases')->assertJsonCount(0, 'teetee_cases');
        }

        // 只剩兩名嫌疑人時不能作證
        $outsider = collect(['u1', 'u2', 'u3', 'u4', 'u5', 'u6'])->diff($case->suspects)->first();
        $this->pair('victim', $outsider);
        $case->update(['suspects' => ['culprit', $suspect]]);
        $this->assist($outsider, $case)->assertStatus(400);
        $this->assertNull($case->fresh()->cleared);
    }
}
