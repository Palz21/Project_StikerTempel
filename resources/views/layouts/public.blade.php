<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Cindy Advertising – Percetakan Kemasan Custom & Sablon DTF' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=IBM+Plex+Mono:wght@400;500;600&family=Playfair+Display:ital,wght@0,600;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        :root {
            --bg: #eef5fc;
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
            --ease-expo: cubic-bezier(0.16, 1, 0.3, 1);
            --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --font-serif: 'Playfair Display', Georgia, serif;
            --font-brush: 'Caveat', cursive;
            --font-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            position: relative;
            font-family: var(--font-sans);
            font-size: 14px;
            font-weight: 400;
            line-height: 1.6;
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
        .font-italic-display {
            font-family: var(--font-serif);
            font-style: italic;
            font-weight: 600;
        }
        .font-brush {
            font-family: var(--font-brush);
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        /* 3-Layer Atmospheric Graphic Background: Mesh Aura + Technical Grid + Studio Vignette */
        .bg-canvas {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            overflow: hidden;
            background-color: #edf4fc;
        }
        .bg-mesh {
            position: absolute;
            inset: -8%;
            background:
                radial-gradient(48% 42% at 12% 14%, rgba(56, 189, 248, 0.24), transparent 65%),
                radial-gradient(45% 40% at 88% 12%, rgba(37, 99, 235, 0.16), transparent 65%),
                radial-gradient(50% 45% at 82% 85%, rgba(14, 165, 233, 0.18), transparent 68%),
                radial-gradient(44% 40% at 14% 84%, rgba(99, 102, 241, 0.12), transparent 65%);
            filter: blur(36px);
            animation: caAuraDrift 18s ease-in-out infinite alternate;
        }
        .bg-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(to right, rgba(2, 132, 199, 0.055) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(2, 132, 199, 0.055) 1px, transparent 1px);
            background-size: 46px 46px;
            mask-image: radial-gradient(ellipse 88% 82% at 50% 45%, rgba(0, 0, 0, 0.72) 25%, transparent 92%);
            -webkit-mask-image: radial-gradient(ellipse 88% 82% at 50% 45%, rgba(0, 0, 0, 0.72) 25%, transparent 92%);
        }
        .bg-vignette {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 76% 70% at 50% 42%, rgba(255, 255, 255, 0.24) 36%, rgba(14, 116, 144, 0.10) 76%, rgba(15, 23, 42, 0.19) 100%);
        }
        @keyframes caAuraDrift {
            0%   { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(-1.8%, 1.5%, 0) scale(1.04); }
        }
        @media (prefers-reduced-motion: reduce) {
            .bg-mesh { animation: none; }
        }

        /* Modern Floating Glass Pill Navbar (Icon-Free Wordmark, Wide Fullscreen with Breathing Gap) */
        .topbar-wrap {
            position: sticky;
            top: 0;
            z-index: 40;
            padding: clamp(10px, 1.4vh, 16px) clamp(12px, 2.5vw, 40px) 0;
        }
        .topbar {
            width: 100%;
            max-width: 1760px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.80);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow:
                0 10px 30px -14px rgba(15, 23, 42, 0.14),
                0 0 0 1px rgba(2, 132, 199, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
            border-radius: 999px;
            transition: box-shadow 260ms var(--ease-expo), border-color 260ms var(--ease-expo);
        }
        .topbar:hover {
            box-shadow:
                0 16px 38px -14px rgba(2, 132, 199, 0.22),
                0 0 0 1px rgba(2, 132, 199, 0.24),
                inset 0 1px 0 rgba(255, 255, 255, 0.98);
        }
        .topbar-inner {
            min-height: 56px;
            padding: 6px clamp(14px, 2.4vw, 30px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .brand {
            display: inline-flex;
            flex-direction: column;
            line-height: 1.08;
            color: var(--text);
            min-width: 0;
        }
        .brand-wordmark {
            font-size: clamp(15px, 1.5vw, 19px);
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--text);
            white-space: nowrap;
        }
        .brand-wordmark em {
            font-family: var(--font-serif);
            font-style: italic;
            font-weight: 700;
            color: var(--accent);
            margin-left: 2px;
        }
        .brand-sub {
            font-size: clamp(9.5px, 0.9vw, 11px);
            font-weight: 500;
            color: var(--text-muted);
            letter-spacing: 0.02em;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .nav-center {
            display: none;
            align-items: center;
            gap: 4px;
            padding: 4px;
            border-radius: 999px;
            background: rgba(241, 245, 249, 0.78);
            border: 1px solid rgba(15, 23, 42, 0.06);
        }
        .nav-center a {
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-secondary);
            white-space: nowrap;
            transition: background-color 180ms var(--ease-expo), color 180ms var(--ease-expo), transform 180ms var(--ease-expo);
        }
        .nav-center a:hover {
            background: #ffffff;
            color: var(--accent-ink);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        }
        @media (min-width: 920px) {
            .nav-center { display: inline-flex; }
        }

        .nav-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 13px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            color: #ffffff;
            background: var(--text);
            border: 1px solid var(--text);
            transition: background-color 180ms var(--ease-expo), transform 180ms var(--ease-expo), box-shadow 180ms var(--ease-expo);
        }
        @media (min-width: 640px) {
            .nav-link { height: 38px; padding: 0 20px; font-size: 13px; }
        }
        .nav-link:hover {
            background: var(--accent);
            border-color: var(--accent);
            transform: translateY(-1px);
            box-shadow: 0 8px 18px -6px rgba(2, 132, 199, 0.45);
        }

        /* Near-Fullscreen Wide Dynamic Container with Clean Edge Breathing Margin */
        .container {
            width: 100%;
            max-width: 1760px;
            margin: 0 auto;
            padding: clamp(16px, 2.2vw, 30px) clamp(12px, 2.5vw, 40px) clamp(48px, 6vw, 80px);
        }
        .split-order,
        .split-track {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            align-items: start;
            max-width: 1320px;
            margin: 0 auto;
        }
        @media (min-width: 960px) {
            .split-order { grid-template-columns: minmax(0, 1fr) 340px; gap: 24px; }
            .split-track { grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.85fr); gap: 24px; }
            .sticky-rail { position: sticky; top: 88px; }
        }

        /* Shared Header Band for /order and /track */
        .hero-band {
            max-width: 1320px;
            margin: 0 auto 24px;
            background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
            border: 1px solid var(--sky-border);
            border-radius: 18px;
            padding: clamp(20px, 3vw, 28px);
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
            line-height: 1.2;
            font-weight: 700;
            color: var(--text);
        }
        .page-sub {
            margin: 8px 0 0;
            max-width: 680px;
            font-size: 14px;
            line-height: 1.65;
            color: var(--text-secondary);
        }

        /* Cards & panels */
        .card {
            background: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(2, 132, 199, 0.05);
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
            font-weight: 600;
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

        /* Buttons & Global Light Sweep Design Effect */
        .btn {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            border: 1px solid transparent;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 200ms var(--ease-expo), border-color 200ms var(--ease-expo), color 200ms var(--ease-expo), transform 200ms var(--ease-expo), box-shadow 200ms var(--ease-expo);
        }
        .btn > * { position: relative; z-index: 1; }
        .btn::after,
        .nav-link::after {
            content: '';
            position: absolute;
            inset: 0;
            transform: translateX(-135%) skewX(-20deg);
            background: linear-gradient(108deg, transparent 22%, rgba(255, 255, 255, 0.34) 50%, transparent 78%);
            pointer-events: none;
            transition: transform 620ms var(--ease-expo);
            z-index: 0;
        }
        .btn-outline::after {
            background: linear-gradient(108deg, transparent 22%, rgba(2, 132, 199, 0.14) 50%, transparent 78%);
        }
        .btn:hover:not(:disabled)::after,
        .nav-link:hover::after {
            transform: translateX(145%) skewX(-20deg);
        }
        .nav-link {
            position: relative;
            overflow: hidden;
        }
        .hero-band,
        .cat-tile,
        .proof-sheet {
            position: relative;
            overflow: hidden;
        }
        .hero-band::after,
        .cat-tile::after,
        .proof-sheet::after {
            content: '';
            position: absolute;
            inset: 0;
            transform: translateX(-130%) skewX(-18deg);
            background: linear-gradient(108deg, transparent 28%, rgba(255, 255, 255, 0.55) 50%, transparent 72%);
            pointer-events: none;
            transition: transform 760ms var(--ease-expo);
        }
        .cat-tile::after {
            background: linear-gradient(108deg, transparent 25%, rgba(2, 132, 199, 0.12) 50%, transparent 75%);
            transition-duration: 580ms;
        }
        .hero-band:hover::after,
        .cat-tile:hover::after,
        .proof-sheet:hover::after {
            transform: translateX(140%) skewX(-18deg);
        }
        @media (prefers-reduced-motion: reduce) {
            .btn::after,
            .nav-link::after,
            .hero-band::after,
            .cat-tile::after,
            .proof-sheet::after {
                display: none;
            }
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
        .btn-sm { min-height: 34px; padding: 0 14px; font-size: 13px; border-radius: 8px; }
        .btn-lg { min-height: 46px; padding: 0 22px; }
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

        /* Proof Sheet */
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
            width: 100%;
            max-width: 1760px;
            margin: 0 auto;
            text-align: center;
            font-size: 12.5px;
            color: var(--text-muted);
            padding: 24px clamp(12px, 2.5vw, 40px) 84px;
            border-top: 1px solid var(--hairline);
        }
        @media (min-width: 641px) {
            .footer { padding-bottom: 40px; }
        }
    </style>
</head>
<body>
    <div class="bg-canvas" aria-hidden="true">
        <div class="bg-mesh"></div>
        <div class="bg-grid"></div>
        <div class="bg-vignette"></div>
    </div>

    @php($shopHeader = \App\Models\ShopSetting::current())
    <div class="topbar-wrap">
        <header class="topbar">
            <div class="topbar-inner">
                <a href="{{ route('public.home') }}" class="brand">
                    <span class="brand-wordmark">Cindy <em>Advertising</em></span>
                    <span class="brand-sub">Kemasan Custom &amp; Sablon DTF</span>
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
        <div>{{ $shopHeader->shop_name }} &ndash; {{ $shopHeader->address }}</div>
        <div style="margin-top: 6px; display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 4px 10px;">
            <span style="white-space: nowrap;">Buka Senin–Sabtu, 08.00–17.00 WIB</span>
            <span style="opacity: 0.45;" aria-hidden="true">|</span>
            <a href="{{ url('/admin') }}" style="color: var(--text-muted); text-decoration: underline; text-underline-offset: 3px; white-space: nowrap;">Portal Staf / Admin</a>
        </div>
    </footer>

    @livewireScripts
    @include('components.lenis-scripts')
</body>
</html>
