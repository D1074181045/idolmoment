<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class GuestAccessTest extends TestCase
{
    #[DataProvider('protected_pages')]
    public function testGuestIsSentToLogin($uri)
    {
        $this->get($uri)->assertRedirect(route('user', 'login'));
    }

    public static function protected_pages()
    {
        return [['/'], ['/casebook'], ['/management'], ['/management/user/all']];
    }

    public function testGuestCanOpenLoginAndRegister()
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }
}
