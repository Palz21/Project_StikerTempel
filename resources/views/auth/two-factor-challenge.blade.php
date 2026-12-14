<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi 2FA — Cindy Advertising</title>
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f4f8fc; color: #0f172a; margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 16px; }
        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 14px; max-width: 420px; width: 100%; padding: 28px; box-shadow: 0 10px 30px rgba(15,23,42,.06); }
        h1 { font-size: 1.25rem; margin: 0 0 8px; }
        p { font-size: .92rem; color: #475569; margin: 0 0 18px; line-height: 1.5; }
        label { display: block; font-size: .85rem; font-weight: 600; margin-bottom: 6px; }
        input { width: 100%; box-sizing: border-box; font-size: 1.2rem; letter-spacing: .3em; text-align: center; padding: 10px 12px; border: 1px solid #94a3b8; border-radius: 8px; }
        .error { color: #b91c1c; font-size: .85rem; margin-top: 6px; }
        button { width: 100%; margin-top: 16px; padding: 11px; border: 0; border-radius: 8px; background: #0284c7; color: #fff; font-weight: 600; font-size: .95rem; cursor: pointer; }
        button:hover { background: #0369a1; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Verifikasi Dua Faktor (2FA)</h1>
        <p>Masuk sebagai <strong>{{ $user->email }}</strong>. Masukkan 6 digit kode TOTP dari aplikasi Authenticator Anda.</p>
        <form method="POST" action="{{ route('two-factor.verify') }}">
            @csrf
            <label for="code">Kode OTP (6 Digit)</label>
            <input id="code" name="code" type="text" inputmode="numeric" maxlength="6" autocomplete="one-time-code" value="{{ old('code') }}" required autofocus>
            @error('code')
                <div class="error">{{ $message }}</div>
            @enderror
            <button type="submit">Verifikasi &amp; Lanjut ke Panel Admin</button>
        </form>
    </div>
</body>
</html>
