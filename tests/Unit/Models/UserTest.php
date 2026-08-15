<?php

namespace Tests\Unit\Models;

use App\Models\User;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class UserTest extends TestCase
{
    public function test_password_and_remember_token_are_hidden_from_serialization(): void
    {
        $user = new User([
            'name' => 'Jane',
            'email' => 'jane@example.com',
            'password' => 'secret-password',
        ]);
        $user->remember_token = 'token';

        $array = $user->toArray();

        $this->assertArrayNotHasKey('password', $array);
        $this->assertArrayNotHasKey('remember_token', $array);
        $this->assertSame('jane@example.com', $array['email']);
    }

    public function test_name_email_and_password_are_fillable(): void
    {
        $user = new User([
            'name' => 'Jane',
            'email' => 'jane@example.com',
            'password' => 'secret-password',
            'is_admin' => true,
        ]);

        $this->assertSame('Jane', $user->name);
        $this->assertSame('jane@example.com', $user->email);
        $this->assertNull($user->getAttribute('is_admin'));
    }

    public function test_it_casts_email_verified_at_to_a_date_and_hashes_the_password(): void
    {
        $user = new User;
        $user->email_verified_at = '2026-01-01 10:00:00';
        $user->password = 'secret-password';

        $this->assertInstanceOf(Carbon::class, $user->email_verified_at);
        $this->assertNotSame('secret-password', $user->password);
        $this->assertTrue(password_verify('secret-password', $user->password));
    }
}
