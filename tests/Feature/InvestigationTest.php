<?php

namespace Tests\Feature;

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
        Event::fake([NewsEvent::class, PromptEvent::class]);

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
        CoolDown::query()->where('name', $from)->update(['operating' => null]);

        return $this->request_as($from, 'POST', 'operating', [
            'opposite_name' => UserNameCrypto::UserNameEncrypt2($to), 'operating_type' => $type
        ])->assertOk();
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
        $this->assertSame(['id', 'status', 'attacks', 'losses', 'clues', 'suspects', 'accused', 'expires_at', 'created_at'],
            array_keys($response->json('cases.0')));
        $this->assertSame(['text', 'hint'], array_keys($response->json('cases.0.clues.0')));
        $this->assertStringNotContainsString('culprit', $response->getContent());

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
}
