<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Cindy Advertising — Pemesanan & Pelacakan' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        :root {
            --bg: #f4f8fc;
            --surface: #ffffff;
            --raised: #f0f9ff;
            --sky-soft: #e0f2fe;
            --sky-border: rgba(2, 132, 199, 0.24);
            --hairline: rgba(15, 23, 42, 0.08);
            --border-control: rgba(15, 23, 42, 0.15);
            --text: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --accent: #0284c7;
            --accent-hover: #0369a1;
            --accent-ink: #0369a1;
            --positive-bg: #ecfdf5;
            --positive-ink: #047857;
            --positive-border: rgba(4, 120, 87, 0.2);
            --warn-bg: #fffbeb;
            --warn-ink: #b45309;
            --warn-border: rgba(180, 83, 9, 0.2);
            --danger-bg: #fef2f2;
            --danger-ink: #b91c1c;
            --danger-border: rgba(185, 28, 28, 0.2);
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
            --font-sans: 'DM Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --font-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }
        body {
            margin: 0;
            font-family: var(--font-sans);
            font-size: 14px;
            font-weight: 400;
            line-height: 1.55;
            background-color: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        .mono {
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
        }

        /* Airy translucent topbar */
        .topbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--hairline);
            position: sticky;
            top: 0;
            z-index: 30;
        }
        .topbar-inner {
            max-width: 1080px;
            height: 60px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--text);
        }
        .brand-box {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--sky-soft);
            color: var(--accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .brand-name { font-size: 15px; font-weight: 600; line-height: 1.1; }
        .brand-sub { font-size: 11px; color: var(--text-muted); margin-top: 2px; }
        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            padding: 0 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            color: var(--accent-ink);
            background: var(--raised);
            border: 1px solid var(--sky-border);
            transition: background-color 140ms var(--ease);
        }
        .nav-link:hover { background: var(--sky-soft); }
        .nav-center {
            display: none;
            align-items: center;
            gap: 22px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-secondary);
        }
        .nav-center a { transition: color 140ms var(--ease); }
        .nav-center a:hover { color: var(--accent); }
        @media (min-width: 820px) {
            .nav-center { display: inline-flex; }
        }
        .nav-admin-link {
            display: none;
            align-items: center;
            height: 36px;
            padding: 0 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-secondary);
            border: 1px solid var(--hairline);
            transition: background-color 140ms var(--ease), color 140ms var(--ease);
        }
        .nav-admin-link:hover { background: var(--bg); color: var(--text); }
        @media (min-width: 520px) {
            .nav-admin-link { display: inline-flex; }
        }

        /* Container & Asymmetric 2-column layouts */
        .container {
            max-width: 1080px;
            margin: 0 auto;
            padding: 28px 20px 64px;
        }
        @media (min-width: 768px) {
            .container { padding: 36px 24px 80px; }
        }
        .split-order,
        .split-track {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            align-items: start;
        }
        @media (min-width: 960px) {
            .split-order { grid-template-columns: minmax(0, 1fr) 320px; gap: 24px; }
            .split-track { grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.85fr); gap: 24px; }
            .sticky-rail { position: sticky; top: 84px; }
        }

        /* Header band */
        .hero-band {
            background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
            border: 1px solid var(--sky-border);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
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
            font-size: 26px;
            line-height: 1.2;
            font-weight: 500;
            color: var(--text);
        }
        @media (min-width: 640px) {
            .page-title { font-size: 30px; }
        }
        .page-sub {
            margin: 8px 0 0;
            max-width: 660px;
            font-size: 14px;
            line-height: 1.6;
            color: var(--text-secondary);
        }

        /* Cards & panels */
        .card {
            background: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(2, 132, 199, 0.05);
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
            color: var(--text-secondary);
        }
        .subpanel {
            background: var(--bg);
            border: 1px solid var(--hairline);
            border-radius: 12px;
            padding: 16px;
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
            gap: 6px;
            padding: 10px 12px;
            border-radius: 10px;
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
        .cat-tile:hover { background: var(--raised); border-color: var(--sky-border); }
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
        .field { display: flex; flex-direction: column; gap: 6px; }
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
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
        }
        .hint { font-size: 12px; color: var(--text-muted); }
        .err { font-size: 12px; color: var(--danger-ink); font-weight: 500; }

        /* Buttons */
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
            transition: background-color 140ms var(--ease), border-color 140ms var(--ease), color 140ms var(--ease), transform 140ms var(--ease);
        }
        .btn:active:not(:disabled) { transform: scale(0.98); }
        .btn:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.22); }
        .btn:disabled { opacity: 0.55; cursor: not-allowed; }
        .btn-primary { background: var(--accent); color: #ffffff; }
        .btn-primary:hover:not(:disabled) { background: var(--accent-hover); }
        .btn-dark { background: var(--text); color: #ffffff; }
        .btn-dark:hover:not(:disabled) { background: #1e293b; }
        .btn-outline { background: var(--surface); color: var(--text); border-color: var(--border-control); }
        .btn-outline:hover:not(:disabled) { background: var(--raised); border-color: var(--sky-border); }
        .btn-positive { background: var(--positive-ink); color: #ffffff; }
        .btn-positive:hover:not(:disabled) { background: #065f46; }
        .btn-danger-ghost { background: transparent; color: var(--danger-ink); border-color: var(--danger-border); min-height: 32px; padding: 0 12px; font-size: 12px; }
        .btn-danger-ghost:hover:not(:disabled) { background: var(--danger-bg); }
        .btn-sm { min-height: 32px; padding: 0 12px; font-size: 13px; border-radius: 6px; }
        .btn-lg { min-height: 44px; padding: 0 20px; }
        .btn-block { width: 100%; }

        /* Tags & Alerts */
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            border: 1px solid transparent;
            white-space: nowrap;
        }
        .tag-neutral { background: #f1f5f9; color: var(--text-secondary); border-color: var(--hairline); }
        .tag-info { background: var(--sky-soft); color: var(--accent-ink); border-color: var(--sky-border); }
        .tag-warn { background: var(--warn-bg); color: var(--warn-ink); border-color: var(--warn-border); }
        .tag-positive { background: var(--positive-bg); color: var(--positive-ink); border-color: var(--positive-border); }
        .tag-danger { background: var(--danger-bg); color: var(--danger-ink); border-color: var(--danger-border); }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 16px;
            border: 1px solid transparent;
        }
        .alert-positive { background: var(--positive-bg); color: var(--positive-ink); border-color: var(--positive-border); }
        .alert-danger { background: var(--danger-bg); color: var(--danger-ink); border-color: var(--danger-border); }
        .alert-warn { background: var(--warn-bg); color: var(--warn-ink); border-color: var(--warn-border); }
        .alert-sky { background: var(--raised); color: var(--accent-ink); border-color: var(--sky-border); }

        /* 6-Stage Stepper */
        .stepper { display: grid; grid-template-columns: 1fr; gap: 8px; }
        @media (min-width: 720px) {
            .stepper { grid-template-columns: repeat(6, minmax(0, 1fr)); }
        }
        .step {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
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
            background: #e2e8f0;
            color: var(--text-secondary);
            flex-shrink: 0;
        }
        .step.done { background: var(--positive-bg); border-color: var(--positive-border); color: var(--positive-ink); }
        .step.done .step-num { background: var(--positive-ink); color: #ffffff; }
        .step.active { background: var(--accent); border-color: var(--accent); color: #ffffff; font-weight: 500; }
        .step.active .step-num { background: #ffffff; color: var(--accent); }

        /* Workshop Proof Sheet Moment */
        .proof-sheet {
            background: var(--bg);
            border: 1px solid var(--sky-border);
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
            width: 10px;
            height: 10px;
            border-color: rgba(2, 132, 199, 0.6);
            border-style: solid;
            pointer-events: none;
        }
        .proof-crop.tl { top: 4px; left: 4px; border-width: 1.5px 0 0 1.5px; }
        .proof-crop.tr { top: 4px; right: 4px; border-width: 1.5px 1.5px 0 0; }
        .proof-crop.bl { bottom: 4px; left: 4px; border-width: 0 0 1.5px 1.5px; }
        .proof-crop.br { bottom: 4px; right: 4px; border-width: 0 1.5px 1.5px 0; }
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
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
            margin: 12px 0 16px;
        }
        .pay-bar-fill {
            height: 100%;
            border-radius: 999px;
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
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            padding: 20px 16px 84px;
            border-top: 1px solid var(--hairline);
        }
        @media (min-width: 641px) {
            .footer { padding-bottom: 40px; }
        }
    </style>
</head>
<body>
    @php($shopHeader = \App\Models\ShopSetting::current())
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('public.home') }}" class="brand">
                <span class="brand-box">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="5.5" />
                        <path d="M12 2.5v3.5M12 18v3.5M2.5 12H6M18 12h3.5" />
                    </svg>
                </span>
                <span>
                    <div class="brand-name">{{ $shopHeader->shop_name }}</div>
                    <div class="brand-sub">Percetakan Kemasan Custom &amp; Sablon</div>
                </span>
            </a>

            <nav class="nav-center" aria-label="Navigasi Utama">
                <a href="{{ route('public.home') }}#sec-layanan">Layanan</a>
                <a href="{{ route('public.home') }}#sec-galeri">Hasil Cetak</a>
                <a href="{{ route('public.home') }}#sec-alur">Alur Pesan</a>
                <a href="{{ route('public.home') }}#lacak-pesanan">Lacak Pesanan</a>
            </nav>

            <div style="display: inline-flex; align-items: center; gap: 8px;">
                <a href="{{ url('/admin') }}" class="nav-admin-link">Admin</a>
                <a href="{{ route('public.order') }}" class="nav-link" style="background: var(--text); color: #ffffff; border-color: var(--text); border-radius: 999px;">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Pesan baru</span>
                </a>
            </div>
        </div>
    </header>

    <main class="container">
        {{ $slot }}
    </main>

    <footer class="footer">
        {{ $shopHeader->shop_name }} · {{ $shopHeader->address }}
    </footer>

    @livewireScripts
</body>
</html>
