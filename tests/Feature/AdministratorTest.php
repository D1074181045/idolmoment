<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;
use Tests\UsesMemoryDatabase;

class AdministratorTest extends TestCase
{
    use RefreshDatabase, UsesMemoryDatabase;

    private function new_password()
    {
        $this->assertSame(0, Artisan::call('admin:password'));
        $lines = preg_split('/\R/', rtrim(Artisan::output()));

        return end($lines);
    }

    private function can_login($password)
    {
        return Auth::validate(['name' => 'administrator', 'password' => $password]);
    }

    public function testNameIsTakenAfterMigration()
    {
        $user = User::query()->BuildUser(['username' => 'administrator', 'password' => 'password1']);

        $this->assertFalse($user->wasRecentlyCreated);
        $this->assertFalse($this->can_login('password1'));
    }

    public function testCommandShowsStrongPasswordAndReplacesOldOne()
    {
        $first = $this->new_password();

        $this->assertSame(32, strlen($first));
        foreach (['/[a-z]/i', '/[0-9]/', '/[^a-z0-9]/i'] as $pattern) {
            $this->assertMatchesRegularExpression($pattern, $first);
        }
        $this->assertTrue($this->can_login($first));

        $second = $this->new_password();

        $this->assertTrue($this->can_login($second));
        $this->assertFalse($this->can_login($first));
        $this->assertSame(1, User::query()->where('name', 'administrator')->count());
    }

    public function testMigrationKeepsExistingAccount()
    {
        $password = $this->new_password();

        (require_once database_path('migrations/2027_01_03_000000_create_administrator_account.php'));
        (new \CreateAdministratorAccount)->up();

        $this->assertTrue($this->can_login($password));
    }
}
