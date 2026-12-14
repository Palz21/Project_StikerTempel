<?php

namespace App\Http\Controllers;

use App\Services\TwoFactorService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TwoFactorChallengeController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user === null) {
            return redirect('/admin/login');
        }

        if (! $user->two_factor_enabled || (int) $request->session()->get('two_factor_verified_user_id') === (int) $user->id) {
            return redirect('/admin');
        }

        return view('auth.two-factor-challenge', [
            'user' => $user,
        ]);
    }

    public function verify(Request $request, TwoFactorService $twoFactor): RedirectResponse
    {
        $user = $request->user();

        if ($user === null) {
            return redirect('/admin/login');
        }

        $validated = $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ], [
            'code.required' => 'Masukkan 6 digit kode OTP dari aplikasi Authenticator.',
            'code.size' => 'Kode OTP harus terdiri dari 6 digit angka.',
        ]);

        if (empty($user->two_factor_secret) || ! $twoFactor->verifyCode($user->two_factor_secret, $validated['code'])) {
            return back()->withErrors([
                'code' => 'Kode OTP tidak valid atau sudah kedaluwarsa.',
            ])->onlyInput('code');
        }

        $request->session()->put('two_factor_verified_user_id', $user->id);
        $request->session()->regenerate();

        return redirect()->intended('/admin');
    }
}
