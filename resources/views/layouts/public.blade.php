<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Cindy Advertising — Percetakan Kemasan Custom & Sablon DTF' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        :root {
            --bg: #f6f4ef;
            --surface: #ffffff;
            --raised: #ece9e1;
            --sky-soft: #edf2fb;
            --sky-border: rgba(20, 71, 184, 0.22);
            --hairline: rgba(23, 22, 20, 0.08);
            --border-control: rgba(23, 22, 20, 0.16);
            --text: #171614;
            --text-secondary: #524e47;
            --text-muted: #726e65;
            --accent: #1447b8;
            --accent-hover: #0f368f;
            --accent-ink: #123fa3;
            --positive-bg: #eef7f2;
            --positive-ink: #15623d;
            --positive-border: rgba(21, 98, 61, 0.2);
            --warn-bg: #fbf6eb;
            --warn-ink: #92520a;
            --warn-border: rgba(146, 82, 10, 0.2);
            --danger-bg: #fdf0f0;
            --danger-ink: #a82222;
            --danger-border: rgba(168, 34, 34, 0.2);
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
            --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --font-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            position: relative;
            font-family: var(--font-sans);
            font-size: 14px;
            font-weight: 400;
            line-height: 1.55;
            background-color: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        a { color: inherit; text-decoration: none; }
        .mono {
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
        }

        /* Quiet Top Navigation Bar (Cotton Paper + Hairline Rule) */
        .topbar-wrap {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(246, 244, 239, 0.94);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--hairline);
        }
        .topbar {
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            padding: 0 16px;
        }
        @media (min-width: 768px) {
            .topbar { padding: 0 32px; }
        }
        .topbar-inner {
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .brand {
            display: inline-flex;
            flex-direction: column;
            gap: 2px;
            color: var(--text);
            min-width: 0;
        }
        .brand-wordmark {
            font-size: 16px;
            font-weight: 600;
            letter-spacing: -0.015em;
            line-height: 1.1;
            color: var(--text);
            white-space: nowrap;
        }
        .brand-sub {
            display: none;
            font-size: 12px;
            font-weight: 400;
            color: var(--text-muted);
            line-height: 1.2;
            white-space: nowrap;
        }
        @media (min-width: 480px) {
            .brand-sub { display: block; }
        }

        .nav-center {
            display: none;
            align-items: center;
            gap: 4px;
        }
        .nav-center a {
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 400;
            color: var(--text-secondary);
            white-space: nowrap;
            transition: background-color 140ms var(--ease), color 140ms var(--ease);
        }
        .nav-center a:hover {
            background: var(--raised);
            color: var(--text);
        }
        @media (min-width: 920px) {
            .nav-center { display: inline-flex; }
        }

        .nav-actions {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
        }
        .nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 36px;
            padding: 0 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
            color: #ffffff;
            background: var(--text);
            transition: background-color 140ms var(--ease), transform 140ms var(--ease);
        }
        .nav-link:hover { background: var(--accent); }
        .nav-link:active { transform: scale(0.98); }

        /* Page Container (1440px max with clean 4px-scale padding) */
        .container {
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            padding: 24px 16px 64px;
        }
        @media (min-width: 768px) {
            .container { padding: 32px 32px 80px; }
        }
        .split-order,
        .split-track {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            align-items: start;
            max-width: 1280px;
            margin: 0 auto;
        }
        @media (min-width: 960px) {
            .split-order { grid-template-columns: minmax(0, 1fr) 340px; gap: 24px; }
            .split-track { grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.85fr); gap: 24px; }
            .sticky-rail { position: sticky; top: 88px; }
        }

        /* Shared Header Band for /order and /track */
        .hero-band {
            max-width: 1280px;
            margin: 0 auto 24px;
            background: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 16px;
            padding: 24px;
        }
        .page-meta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: var(--accent-ink);
            margin-bottom: 8px;
        }
        .page-title {
            margin: 0;
            font-size: clamp(24px, 3vw, 32px);
            line-height: 1.15;
            font-weight: 500;
            letter-spacing: -0.02em;
            color: var(--text);
        }
        .page-sub {
            margin: 8px 0 0;
            max-width: 640px;
            font-size: 14px;
            line-height: 1.6;
            color: var(--text-secondary);
        }

        /* Cards & Panels */
        .card {
            background: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 1px 2px rgba(23, 22, 20, 0.04);
            margin-bottom: 20px;
        }
        @media (min-width: 640px) {
            .card { padding: 24px; }
        }
        .card-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }
        .card-title {
            margin: 0;
            font-size: 16px;
            line-height: 1.35;
            font-weight: 500;
            color: var(--text);
        }
        .card-sub {
            margin: 4px 0 0;
            font-size: 13px;
            color: var(--text-muted);
        }

        /* Interactive Service Category Cards */
        .cat-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 16px;
        }
        @media (min-width: 640px) {
            .cat-grid { grid-template-columns: repeat(5, minmax(0, 1fr)); }
        }
        .cat-tile {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid var(--hairline);
            background: var(--surface);
            color: var(--text-secondary);
            font-size: 12px;
            font-weight: 500;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
            transition: background-color 140ms var(--ease), border-color 140ms var(--ease), color 140ms var(--ease);
        }
        .cat-tile:hover { background: var(--raised); border-color: var(--border-control); }
        .cat-tile.selected {
            background: var(--sky-soft);
            border-color: var(--accent);
            color: var(--accent-ink);
        }

        /* Grids */
        .grid-2 { display: grid; grid-template-columns: 1fr; gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: 1fr; gap: 12px; }
        @media (min-width: 640px) {
            .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        .span-full { grid-column: 1 / -1; }

        /* Form Controls */
        .field { display: flex; flex-direction: column; gap: 8px; }
        .label { font-size: 13px; font-weight: 500; color: var(--text); }
        .req { color: var(--accent); }
        .input, .select, .textarea {
            width: 100%;
            min-height: 40px;
            padding: 8px 12px;
            border: 1px solid var(--border-control);
            border-radius: 8px;
            background: var(--surface);
            color: var(--text);
            font-size: 14px;
            font-family: inherit;
            transition: border-color 140ms var(--ease), box-shadow 140ms var(--ease);
        }
        .textarea { min-height: 84px; resize: vertical; }
        .input:focus, .select:focus, .textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(20, 71, 184, 0.14);
        }
        .hint { font-size: 12px; color: var(--text-muted); }
        .err { font-size: 12px; color: var(--danger-ink); font-weight: 500; }

        /* Buttons (Uniform 8px Control Radius, Clean Press Feedback) */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            font-family: inherit;
            border: 1px solid transparent;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 140ms var(--ease), border-color 140ms var(--ease), color 140ms var(--ease), transform 140ms var(--ease);
        }
        .btn:active:not(:disabled) { transform: scale(0.98); }
        .btn:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(20, 71, 184, 0.22); }
        .btn:disabled { opacity: 0.55; cursor: not-allowed; }
        .btn-primary { background: var(--accent); color: #ffffff; }
        .btn-primary:hover:not(:disabled) { background: var(--accent-hover); }
        .btn-dark { background: var(--text); color: #ffffff; }
        .btn-dark:hover:not(:disabled) { background: #2c2a27; }
        .btn-outline { background: var(--surface); color: var(--text); border-color: var(--border-control); }
        .btn-outline:hover:not(:disabled) { background: var(--raised); border-color: var(--text-muted); }
        .btn-positive { background: var(--positive-ink); color: #ffffff; }
        .btn-positive:hover:not(:disabled) { background: #104d30; }
        .btn-danger-ghost { background: transparent; color: var(--danger-ink); border-color: var(--danger-border); min-height: 32px; padding: 0 12px; font-size: 12px; }
        .btn-danger-ghost:hover:not(:disabled) { background: var(--danger-bg); }
        .btn-sm { min-height: 36px; padding: 0 12px; font-size: 13px; border-radius: 8px; }
        .btn-lg { min-height: 48px; padding: 0 20px; font-size: 14px; border-radius: 8px; }
        .btn-block { width: 100%; }

        /* Tags & Alerts */
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            border: 1px solid transparent;
            white-space: nowrap;
        }
        .tag-neutral { background: var(--raised); color: var(--text-secondary); border-color: var(--hairline); }
        .tag-info { background: var(--sky-soft); color: var(--accent-ink); border-color: var(--sky-border); }
        .tag-warn { background: var(--warn-bg); color: var(--warn-ink); border-color: var(--warn-border); }
        .tag-positive { background: var(--positive-bg); color: var(--positive-ink); border-color: var(--positive-border); }
        .tag-danger { background: var(--danger-bg); color: var(--danger-ink); border-color: var(--danger-border); }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
            border: 1px solid transparent;
        }
        .alert-positive { background: var(--positive-bg); color: var(--positive-ink); border-color: var(--positive-border); }
        .alert-danger { background: var(--danger-bg); color: var(--danger-ink); border-color: var(--danger-border); }
        .alert-warn { background: var(--warn-bg); color: var(--warn-ink); border-color: var(--warn-border); }
        .alert-sky { background: var(--raised); color: var(--text); border-color: var(--hairline); }

        /* 6-Stage Stepper */
        .stepper { display: grid; grid-template-columns: 1fr; gap: 8px; }
        @media (min-width: 720px) {
            .stepper { grid-template-columns: repeat(6, minmax(0, 1fr)); }
        }
        .step {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid var(--hairline);
            background: var(--bg);
            font-size: 12px;
            line-height: 1.35;
            color: var(--text-muted);
        }
        @media (min-width: 720px) {
            .step { flex-direction: column; text-align: center; gap: 8px; padding: 12px 8px; }
        }
        .step-num {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 500;
            background: var(--raised);
            color: var(--text-secondary);
            flex-shrink: 0;
        }
        .step.done { background: var(--positive-bg); border-color: var(--positive-border); color: var(--positive-ink); }
        .step.done .step-num { background: var(--positive-ink); color: #ffffff; }
        .step.active { background: var(--accent); border-color: var(--accent); color: #ffffff; font-weight: 500; }
        .step.active .step-num { background: #ffffff; color: var(--accent); }

        /* Proof Sheet with Print Registration Crop Marks */
        .proof-sheet {
            background: var(--bg);
            border: 1px solid var(--hairline);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
        }
        .proof-frame {
            position: relative;
            padding: 12px;
            background: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 8px;
        }
        .proof-crop {
            position: absolute;
            width: 8px;
            height: 8px;
            border-color: rgba(23, 22, 20, 0.28);
            border-style: solid;
            pointer-events: none;
        }
        .proof-crop.tl { top: 4px; left: 4px; border-width: 1px 0 0 1px; }
        .proof-crop.tr { top: 4px; right: 4px; border-width: 1px 1px 0 0; }
        .proof-crop.bl { bottom: 4px; left: 4px; border-width: 0 0 1px 1px; }
        .proof-crop.br { bottom: 4px; right: 4px; border-width: 0 1px 1px 0; }
        .mockup-img {
            display: block;
            width: 100%;
            max-height: 420px;
            object-fit: contain;
            border-radius: 4px;
            background: var(--bg);
        }
        .proof-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--hairline);
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Payment Progress & Rows */
        .pay-bar-track {
            height: 6px;
            width: 100%;
            border-radius: 4px;
            background: var(--raised);
            overflow: hidden;
            margin: 12px 0 16px;
        }
        .pay-bar-fill {
            height: 100%;
            border-radius: 4px;
            background: var(--accent);
        }
        .stat-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid var(--hairline);
            font-size: 14px;
        }
        .stat-line:last-child { border-bottom: none; }
        .item-row {
            padding: 12px 0;
            border-bottom: 1px solid var(--hairline);
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .item-row:last-child { border-bottom: none; padding-bottom: 0; }
        @media (min-width: 640px) {
            .item-row { flex-direction: row; justify-content: space-between; align-items: flex-start; }
        }
        .icon { width: 16px; height: 16px; flex-shrink: 0; }

        .footer {
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            font-size: 13px;
            color: var(--text-muted);
            padding: 24px 16px 84px;
            border-top: 1px solid var(--hairline);
            display: flex;
            flex-direction: column;
            gap: 8px;
            text-align: center;
        }
        @media (min-width: 768px) {
            .footer {
                padding: 24px 32px 40px;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                text-align: left;
            }
        }
    </style>
</head>
<body>
    @php($shopHeader = \App\Models\ShopSetting::current())
    <div class="topbar-wrap">
        <header class="topbar">
            <div class="topbar-inner">
                <a href="{{ route('public.home') }}" class="brand">
                    <span class="brand-wordmark">{{ $shopHeader->shop_name }}</span>
                    <span class="brand-sub">Kemasan Custom dan Sablon DTF</span>
                </a>

                <nav class="nav-center" aria-label="Navigasi Utama">
                    <a href="{{ route('public.home') }}#sec-layanan">Layanan</a>
                    <a href="{{ route('public.home') }}#sec-galeri">Hasil Cetak</a>
                    <a href="{{ route('public.home') }}#sec-alur">Cara Pesan</a>
                    <a href="{{ route('public.home') }}#lacak-pesanan">Lacak Pesanan</a>
                </nav>

                <div class="nav-actions">
                    <a href="{{ route('public.order') }}" class="nav-link">
                        <span>Pesan Sekarang</span>
                    </a>
                </div>
            </div>
        </header>
    </div>

    <main class="container">
        {{ $slot }}
    </main>

    <footer class="footer">
        <div>{{ $shopHeader->shop_name }} &mdash; {{ $shopHeader->address }}</div>
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 8px 16px;">
            <span class="mono" style="font-size: 12px; white-space: nowrap;">Buka Senin–Sabtu, 08.00–17.00 WIB</span>
            <a href="{{ url('/admin') }}" style="font-size: 12px; color: var(--text-secondary); text-decoration: underline; text-underline-offset: 3px; white-space: nowrap;">Portal Staf / Admin</a>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
