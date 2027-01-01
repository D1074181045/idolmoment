<?php

namespace Tests\Feature;

use App\Models\GameCharacter;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\UsesMemoryDatabase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase, UsesMemoryDatabase;

    private function run_seeder()
    {
        $this->app->make(DatabaseSeeder::class)->setContainer($this->app)->run();
    }

    public function testProductionHasNoTestAccounts()
    {
        $this->app['env'] = 'production';
        $this->run_seeder();

        $this->assertGreaterThan(0, GameCharacter::query()->count());
        $this->assertSame(['administrator'], User::query()->pluck('name')->all());
    }

    public function testOtherEnvironmentsHaveTestAccounts()
    {
        $this->run_seeder();

        $this->assertSame(100, User::query()->where('name', 'like', 'test%')->count());
    }
}
