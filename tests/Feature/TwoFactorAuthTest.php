<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\TwoFactorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TwoFactorAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_password_is_hashed_with_bcrypt_and_never_stored_plaintext(): void
    {
        $user = User::factory()->create([
            'password' => 'rahasia-owner-123',
            'role' => UserRole::OWNER,
            'is_active' => true,
        ]);

        $this->assertNotSame('rahasia-owner-123', $user->password);
        $this->assertTrue(Hash::check('rahasia-owner-123', $user->password));
        $this->assertFalse(Hash::check('salah-password', $user->password));
    }

    public function test_totp_service_generates_and_verifies_rfc6238_codes(): void
    {
        $service = app(TwoFactorService::class);
        $secret = $service->generateSecret();
        $now = 1_765_000_000;
        $code = $service->getCode($secret, $now);

        $this->assertSame(16, strlen($secret));
        $this->assertSame(6, strlen($code));
        $this->assertTrue($service->verifyCode($secret, $code, 1, $now));
        $this->assertFalse($service->verifyCode($secret, '000000', 0, $now));
    }

    public function test_admin_panel_requires_two_factor_challenge_when_enabled(): void
    {
        $service = app(TwoFactorService::class);
        $secret = $service->generateSecret();

        $owner = User::factory()->create([
            'role' => UserRole::OWNER,
            'is_active' => true,
            'two_factor_secret' => $secret,
            'two_factor_enabled' => true,
            'two_factor_confirmed_at' => now(),
        ]);

        // Unverified session is redirected to 2FA challenge
        $this->actingAs($owner)
            ->get('/admin')
            ->assertRedirect(route('two-factor.challenge'));

        // Wrong OTP is rejected
        $this->actingAs($owner)
            ->post(route('two-factor.verify'), ['code' => '999999'])
            ->assertSessionHasErrors('code');

        // Valid TOTP unlocks /admin
        $validCode = $service->getCode($secret);
        $this->actingAs($owner)
            ->post(route('two-factor.verify'), ['code' => $validCode])
            ->assertRedirect('/admin');

        $this->actingAs($owner)
            ->get('/admin')
            ->assertOk();
    }
}
