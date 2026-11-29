<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Cindy Advertising — Pemesanan & Pelacakan' }}</title>
    @livewireStyles
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        :root {
            --bg: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #0f172a;
            --primary-hover: #1e293b;
            --success-bg: #ecfdf5; --success-text: #047857; --success-border: #a7f3d0;
            --warn-bg: #fffbeb; --warn-text: #b45309; --warn-border: #fde68a;
            --danger-bg: #fef2f2; --danger-text: #b91c1c; --danger-border: #fecaca;
            --info-bg: #eff6ff; --info-text: #1d4ed8; --info-border: #bfdbfe;
        }
        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 30;
        }
        .topbar-inner {
            max-width: 860px;
            margin: 0 auto;
            padding: 0.875rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: -0.01em;
        }
        .brand-mark {
            width: 2rem;
            height: 2rem;
            border-radius: 0.5rem;
            background: var(--primary);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            font-weight: 800;
        }
        .container {
            max-width: 860px;
            margin: 0 auto;
            padding: 1.25rem 1rem 3rem;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 0.875rem;
            padding: 1.25rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            margin-bottom: 1rem;
        }
        @media (min-width: 640px) {
            .card { padding: 1.5rem; }
        }
        .card-title {
            margin: 0 0 0.25rem;
            font-size: 1.05rem;
            font-weight: 650;
            color: var(--text);
        }
        .card-sub {
            margin: 0 0 1rem;
            font-size: 0.875rem;
            color: var(--muted);
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.875rem;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        @media (min-width: 640px) {
            .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        .field { display: flex; flex-direction: column; gap: 0.35rem; }
        .label { font-size: 0.84rem; font-weight: 600; color: #334155; }
        .req { color: #dc2626; }
        .input, .select, .textarea {
            width: 100%;
            min-height: 2.625rem;
            padding: 0.55rem 0.75rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.55rem;
            background: #fff;
            color: var(--text);
            font-size: 0.925rem;
            font-family: inherit;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .textarea { min-height: 4.75rem; resize: vertical; }
        .input:focus, .select:focus, .textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.1);
        }
        .hint { font-size: 0.78rem; color: var(--muted); }
        .err { font-size: 0.8rem; color: #dc2626; font-weight: 500; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            min-height: 2.625rem;
            padding: 0.55rem 1rem;
            border-radius: 0.55rem;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: inherit;
            border: 1px solid transparent;
            cursor: pointer;
            transition: background-color 0.15s, opacity 0.15s;
        }
        .btn:disabled { opacity: 0.6; cursor: not-allowed; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover:not(:disabled) { background: var(--primary-hover); }
        .btn-outline { background: #fff; color: var(--text); border-color: #cbd5e1; }
        .btn-outline:hover:not(:disabled) { background: #f1f5f9; }
        .btn-success { background: #059669; color: #fff; }
        .btn-success:hover:not(:disabled) { background: #047857; }
        .btn-wa { background: #16a34a; color: #fff; }
        .btn-wa:hover:not(:disabled) { background: #15803d; }
        .btn-danger-ghost { background: #fff; color: #dc2626; border-color: #fecaca; padding: 0.35rem 0.7rem; min-height: 2.1rem; font-size: 0.8rem; }
        .btn-block { width: 100%; }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.22rem 0.65rem;
            border-radius: 999px;
            font-size: 0.775rem;
            font-weight: 600;
            border: 1px solid transparent;
            white-space: nowrap;
        }
        .badge-gray { background: #f1f5f9; color: #475569; border-color: #e2e8f0; }
        .badge-info { background: var(--info-bg); color: var(--info-text); border-color: var(--info-border); }
        .badge-warn { background: var(--warn-bg); color: var(--warn-text); border-color: var(--warn-border); }
        .badge-success { background: var(--success-bg); color: var(--success-text); border-color: var(--success-border); }
        .badge-danger { background: var(--danger-bg); color: var(--danger-text); border-color: var(--danger-border); }
        .alert {
            padding: 0.875rem 1rem;
            border-radius: 0.65rem;
            font-size: 0.88rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
        }
        .alert-success { background: var(--success-bg); color: var(--success-text); border-color: var(--success-border); }
        .alert-danger { background: var(--danger-bg); color: var(--danger-text); border-color: var(--danger-border); }
        .alert-warn { background: var(--warn-bg); color: var(--warn-text); border-color: var(--warn-border); }
        .alert-info { background: var(--info-bg); color: var(--info-text); border-color: var(--info-border); }
        .subpanel {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 0.65rem;
            padding: 0.95rem;
        }
        .stepper {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.55rem;
        }
        @media (min-width: 720px) {
            .stepper { grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 0.45rem; }
        }
        .step {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.6rem 0.7rem;
            border-radius: 0.6rem;
            border: 1px solid var(--border);
            background: #f8fafc;
            font-size: 0.8rem;
            color: var(--muted);
        }
        @media (min-width: 720px) {
            .step { flex-direction: column; text-align: center; gap: 0.35rem; padding: 0.65rem 0.4rem; }
        }
        .step-num {
            width: 1.55rem;
            height: 1.55rem;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            background: #e2e8f0;
            color: #475569;
            flex-shrink: 0;
        }
        .step.done { background: var(--success-bg); border-color: var(--success-border); color: var(--success-text); }
        .step.done .step-num { background: #059669; color: #fff; }
        .step.active { background: #0f172a; border-color: #0f172a; color: #fff; font-weight: 600; }
        .step.active .step-num { background: #fff; color: #0f172a; }
        .stat-box {
            padding: 0.85rem 1rem;
            border-radius: 0.65rem;
            border: 1px solid var(--border);
            background: #f8fafc;
        }
        .stat-label { font-size: 0.78rem; color: var(--muted); margin-bottom: 0.2rem; }
        .stat-val { font-size: 1.05rem; font-weight: 700; color: var(--text); }
        .mockup-img {
            display: block;
            width: 100%;
            max-height: 400px;
            object-fit: contain;
            background: #f1f5f9;
            border-radius: 0.65rem;
            border: 1px solid var(--border);
        }
        .item-row {
            padding: 0.85rem 0;
            border-bottom: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }
        .item-row:last-child { border-bottom: none; padding-bottom: 0; }
        @media (min-width: 640px) {
            .item-row { flex-direction: row; justify-content: space-between; align-items: flex-start; }
        }
        .footer {
            text-align: center;
            font-size: 0.8rem;
            color: var(--muted);
            padding: 1.5rem 1rem 2.5rem;
        }
    </style>
</head>
<body>
    @php($shopHeader = \App\Models\ShopSetting::current())
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ url('/order') }}" class="brand">
                <span class="brand-mark">CA</span>
                <span>{{ $shopHeader->shop_name }}</span>
            </a>
            <div style="display:flex; align-items:center; gap:0.5rem;">
                <a href="{{ url('/order') }}" class="btn btn-outline" style="min-height:2.15rem; padding:0.35rem 0.75rem; font-size:0.82rem;">
                    + Pesan Baru
                </a>
            </div>
        </div>
    </header>

    <main class="container">
        {{ $slot }}
    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} {{ $shopHeader->shop_name }} &bull; {{ $shopHeader->address }}
    </footer>

    @livewireScripts
</body>
</html>
