<?php

namespace App\Filament\Pages;

use App\Models\User;
use App\Services\TwoFactorService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Hash;

class TwoFactorSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationLabel = 'Keamanan 2FA';

    protected static ?string $title = 'Keamanan Akun & Autentikasi 2 Faktor (2FA)';

    protected static ?int $navigationSort = 99;

    protected static string $view = 'filament.pages.two-factor-settings';

    public ?string $pendingSecret = null;

    public string $otpCode = '';

    public string $disablePassword = '';

    public function mount(): void
    {
        /** @var User|null $user */
        $user = auth()->user();
        if ($user !== null && ! $user->two_factor_enabled && ! empty($user->two_factor_secret)) {
            $this->pendingSecret = $user->two_factor_secret;
        }
    }

    public function startSetup(TwoFactorService $twoFactor): void
    {
        /** @var User $user */
        $user = auth()->user();
        $secret = $twoFactor->generateSecret();
        $user->update([
            'two_factor_secret' => $secret,
            'two_factor_enabled' => false,
            'two_factor_confirmed_at' => null,
        ]);

        $this->pendingSecret = $secret;
        $this->otpCode = '';
    }

    public function confirmSetup(TwoFactorService $twoFactor): void
    {
        $this->validate([
            'otpCode' => ['required', 'string', 'size:6'],
        ], [
            'otpCode.required' => 'Masukkan 6 digit kode OTP untuk konfirmasi.',
            'otpCode.size' => 'Kode OTP harus 6 digit.',
        ]);

        /** @var User $user */
        $user = auth()->user();
        $secret = $this->pendingSecret ?: $user->two_factor_secret;

        if (empty($secret) || ! $twoFactor->verifyCode($secret, $this->otpCode)) {
            $this->addError('otpCode', 'Kode OTP tidak cocok. Periksa waktu perangkat dan coba lagi.');

            return;
        }

        $user->update([
            'two_factor_secret' => $secret,
            'two_factor_enabled' => true,
            'two_factor_confirmed_at' => now(),
        ]);

        session()->put('two_factor_verified_user_id', $user->id);
        $this->pendingSecret = null;
        $this->otpCode = '';

        Notification::make()
            ->title('Autentikasi 2 Faktor (2FA) berhasil diaktifkan.')
            ->success()
            ->send();
    }

    public function disableTwoFactor(): void
    {
        $this->validate([
            'disablePassword' => ['required', 'string'],
        ], [
            'disablePassword.required' => 'Masukkan password akun untuk menonaktifkan 2FA.',
        ]);

        /** @var User $user */
        $user = auth()->user();

        if (! Hash::check($this->disablePassword, $user->password)) {
            $this->addError('disablePassword', 'Password tidak sesuai.');

            return;
        }

        $user->update([
            'two_factor_secret' => null,
            'two_factor_enabled' => false,
            'two_factor_confirmed_at' => null,
        ]);

        session()->forget('two_factor_verified_user_id');
        $this->pendingSecret = null;
        $this->disablePassword = '';

        Notification::make()
            ->title('Autentikasi 2 Faktor (2FA) dinonaktifkan.')
            ->warning()
            ->send();
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        /** @var User $user */
        $user = auth()->user();
        $twoFactor = app(TwoFactorService::class);
        $uri = $this->pendingSecret ? $twoFactor->provisioningUri($user, $this->pendingSecret) : null;

        return [
            'user' => $user,
            'provisioningUri' => $uri,
        ];
    }
}
