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
            --bg: #f7f4ee;
            --surface: #fdfbf7;
            --raised: #efe9df;
            --hairline: rgba(31, 27, 22, 0.08);
            --border-control: rgba(31, 27, 22, 0.16);
            --text: #1f1b16;
            --text-secondary: #5e554a;
            --text-muted: #7b7266;
            --accent: #c2410c;
            --accent-hover: #9a3412;
            --accent-soft: #f9ede6;
            --accent-ink: #9a3412;
            --positive-bg: #edf7f0;
            --positive-ink: #15803d;
            --positive-border: rgba(21, 128, 61, 0.2);
            --warn-bg: #fbf4e4;
            --warn-ink: #92400e;
            --warn-border: rgba(146, 64, 14, 0.2);
            --danger-bg: #fbeeee;
            --danger-ink: #b91c1c;
            --danger-border: rgba(185, 28, 28, 0.2);
            --info-bg: #eef4fa;
            --info-ink: #1e40af;
            --info-border: rgba(30, 64, 175, 0.18);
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
        .num { font-variant-numeric: tabular-nums; }

        /* Quiet sticky header: 56px tall */
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--hairline);
            position: sticky;
            top: 0;
            z-index: 30;
        }
        .topbar-inner {
            max-width: 840px;
            height: 56px;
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
            font-size: 16px;
            font-weight: 500;
            color: var(--text);
            line-height: 1;
        }
        .brand-glyph {
            width: 24px;
            height: 24px;
            color: var(--accent);
            flex-shrink: 0;
        }
        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            padding: 0 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-secondary);
            transition: background-color 150ms var(--ease), color 150ms var(--ease);
        }
        .nav-link:hover {
            background: var(--raised);
            color: var(--text);
        }

        /* Main container */
        .container {
            max-width: 840px;
            margin: 0 auto;
            padding: 28px 20px 64px;
        }
        @media (min-width: 640px) {
            .container { padding: 40px 24px 80px; }
        }

        /* Page header */
        .page-head { margin-bottom: 24px; }
        .page-meta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }
        .page-title {
            margin: 0;
            font-size: 28px;
            line-height: 1.2;
            font-weight: 500;
            color: var(--text);
        }
        @media (min-width: 640px) {
            .page-title { font-size: 32px; }
        }
        .page-sub {
            margin: 8px 0 0;
            max-width: 620px;
            font-size: 15px;
            line-height: 1.55;
            color: var(--text-secondary);
        }

        /* Cards & nested surfaces */
        .card {
            background: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 1px 2px rgba(31, 27, 22, 0.04);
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
            line-height: 1.5;
            color: var(--text-secondary);
        }
        .subpanel {
            background: var(--bg);
            border: 1px solid var(--hairline);
            border-radius: 10px;
            padding: 16px;
        }

        /* Grids on 4px scale */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }
        @media (min-width: 640px) {
            .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        .span-full { grid-column: 1 / -1; }

        /* Form controls */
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
            box-shadow: 0 0 0 3px rgba(194, 65, 12, 0.14);
        }
        .hint { font-size: 12px; color: var(--text-muted); }
        .err { font-size: 12px; color: var(--danger-ink); font-weight: 500; }

        /* Buttons: quiet chrome, one primary accent */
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
        .btn:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(194, 65, 12, 0.22); }
        .btn:disabled { opacity: 0.55; cursor: not-allowed; }
        .btn-primary { background: var(--accent); color: #fdfbf7; }
        .btn-primary:hover:not(:disabled) { background: var(--accent-hover); }
        .btn-dark { background: var(--text); color: #fdfbf7; }
        .btn-dark:hover:not(:disabled) { background: #332c24; }
        .btn-outline { background: var(--surface); color: var(--text); border-color: var(--border-control); }
        .btn-outline:hover:not(:disabled) { background: var(--raised); }
        .btn-positive { background: var(--positive-ink); color: #fdfbf7; }
        .btn-positive:hover:not(:disabled) { background: #166534; }
        .btn-danger-ghost { background: transparent; color: var(--danger-ink); border-color: var(--danger-border); min-height: 32px; padding: 0 12px; font-size: 13px; }
        .btn-danger-ghost:hover:not(:disabled) { background: var(--danger-bg); }
        .btn-sm { min-height: 32px; padding: 0 12px; font-size: 13px; border-radius: 6px; }
        .btn-lg { min-height: 44px; padding: 0 20px; }
        .btn-block { width: 100%; }

        /* Quiet status tags (6px radius, not pills) */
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
        .tag-neutral { background: var(--raised); color: var(--text-secondary); border-color: var(--hairline); }
        .tag-info { background: var(--info-bg); color: var(--info-ink); border-color: var(--info-border); }
        .tag-warn { background: var(--warn-bg); color: var(--warn-ink); border-color: var(--warn-border); }
        .tag-positive { background: var(--positive-bg); color: var(--positive-ink); border-color: var(--positive-border); }
        .tag-danger { background: var(--danger-bg); color: var(--danger-ink); border-color: var(--danger-border); }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 16px;
            border: 1px solid transparent;
        }
        .alert-positive { background: var(--positive-bg); color: var(--positive-ink); border-color: var(--positive-border); }
        .alert-danger { background: var(--danger-bg); color: var(--danger-ink); border-color: var(--danger-border); }
        .alert-warn { background: var(--warn-bg); color: var(--warn-ink); border-color: var(--warn-border); }
        .alert-neutral { background: var(--raised); color: var(--text-secondary); border-color: var(--hairline); }

        /* 6-Stage production stepper */
        .stepper {
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
        }
        @media (min-width: 720px) {
            .stepper { grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 8px; }
        }
        .step {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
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
        .step.done {
            background: var(--positive-bg);
            border-color: var(--positive-border);
            color: var(--positive-ink);
        }
        .step.done .step-num { background: var(--positive-ink); color: #fdfbf7; }
        .step.active {
            background: var(--text);
            border-color: var(--text);
            color: #fdfbf7;
            font-weight: 500;
        }
        .step.active .step-num { background: var(--accent); color: #fdfbf7; }

        /* Signature Craft Moment: Workshop Proof Sheet */
        .proof-sheet {
            position: relative;
            background: var(--bg);
            border: 1px solid var(--border-control);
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
            border-color: rgba(194, 65, 12, 0.55);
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

        /* Stat figures */
        .stat-box {
            padding: 16px;
            border-radius: 10px;
            border: 1px solid var(--hairline);
            background: var(--bg);
        }
        .stat-label { font-size: 12px; color: var(--text-muted); margin-bottom: 4px; }
        .stat-val {
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
            font-size: 20px;
            font-weight: 500;
            line-height: 1.2;
            color: var(--text);
        }

        /* List rows */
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
            padding: 20px 16px 40px;
            border-top: 1px solid var(--hairline);
        }
    </style>
</head>
<body>
    @php($shopHeader = \App\Models\ShopSetting::current())
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ url('/order') }}" class="brand">
                <svg class="brand-glyph" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="6" />
                    <path d="M12 2v4M12 18v4M2 12h4M18 12h4" />
                </svg>
                <span>{{ $shopHeader->shop_name }}</span>
            </a>

            <a href="{{ url('/order') }}" class="nav-link">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <span>Buat pesanan baru</span>
            </a>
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
