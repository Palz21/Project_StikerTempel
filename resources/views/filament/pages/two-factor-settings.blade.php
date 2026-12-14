<x-filament-panels::page>
    <div style="max-width: 720px; display: grid; gap: 16px;">
        <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 20px;">
            <h2 style="font-size: 1.05rem; font-weight: 700; margin: 0 0 6px;">Status Keamanan Akun</h2>
            <p style="font-size: 0.9rem; color: #475569; margin: 0 0 12px;">
                Password akun disimpan terenkripsi satu arah menggunakan <strong>Bcrypt Hashing</strong>.
                Aktifkan <strong>2FA (TOTP RFC 6238)</strong> untuk perlindungan login tambahan dengan Google Authenticator atau Authy.
            </p>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="padding: 4px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 700;
                    background: {{ $user->two_factor_enabled ? '#dcfce7' : '#fef3c7' }};
                    color: {{ $user->two_factor_enabled ? '#166534' : '#92400e' }};">
                    {{ $user->two_factor_enabled ? '2FA Aktif' : '2FA Belum Aktif' }}
                </span>
                @if ($user->two_factor_confirmed_at)
                    <span style="font-size: 0.82rem; color: #64748b;">
                        Dikonfirmasi: {{ $user->two_factor_confirmed_at->format('d M Y H:i') }}
                    </span>
                @endif
            </div>
        </div>

        @if (! $user->two_factor_enabled)
            <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 20px;">
                <h3 style="font-size: 1rem; font-weight: 700; margin: 0 0 8px;">Aktivasi 2FA (TOTP)</h3>
                @if (! $pendingSecret)
                    <p style="font-size: 0.88rem; color: #475569; margin: 0 0 14px;">
                        Buat kunci rahasia Base32 lalu pindai atau masukkan ke aplikasi Authenticator Anda.
                    </p>
                    <x-filament::button wire:click="startSetup" color="primary">
                        Mulai Pengaturan 2FA
                    </x-filament::button>
                @else
                    <p style="font-size: 0.88rem; color: #475569; margin: 0 0 10px;">
                        Masukkan kunci rahasia berikut ke Google Authenticator / Authy, lalu verifikasi dengan kode 6 digit:
                    </p>
                    <div style="background: #f8fafc; border: 1px dashed #94a3b8; border-radius: 8px; padding: 12px; margin-bottom: 12px; font-family: monospace;">
                        <div><strong>Secret Key:</strong> {{ $pendingSecret }}</div>
                        <div style="font-size: 0.78rem; color: #475569; word-break: break-all; margin-top: 6px;">
                            <strong>URI:</strong> {{ $provisioningUri }}
                        </div>
                    </div>
                    <form wire:submit="confirmSetup" style="display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 200px;">
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Kode OTP 6 Digit</label>
                            <input type="text" wire:model="otpCode" maxlength="6" placeholder="123456"
                                style="width: 100%; padding: 8px 10px; border: 1px solid #94a3b8; border-radius: 8px; letter-spacing: 0.2em;">
                            @error('otpCode')
                                <div style="color: #b91c1c; font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                        <x-filament::button type="submit" color="success">
                            Konfirmasi &amp; Aktifkan
                        </x-filament::button>
                    </form>
                @endif
            </div>
        @else
            <div style="background: #ffffff; border: 1px solid #fecaca; border-radius: 12px; padding: 20px;">
                <h3 style="font-size: 1rem; font-weight: 700; color: #991b1b; margin: 0 0 8px;">Nonaktifkan 2FA</h3>
                <form wire:submit="disableTwoFactor" style="display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 220px;">
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Konfirmasi Password Akun</label>
                        <input type="password" wire:model="disablePassword" placeholder="Masukkan password Anda"
                            style="width: 100%; padding: 8px 10px; border: 1px solid #94a3b8; border-radius: 8px;">
                        @error('disablePassword')
                            <div style="color: #b91c1c; font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>
                    <x-filament::button type="submit" color="danger">
                        Nonaktifkan 2FA
                    </x-filament::button>
                </form>
            </div>
        @endif
    </div>
</x-filament-panels::page>
