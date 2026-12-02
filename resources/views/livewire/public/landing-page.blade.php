<div>
    <style>
        /* =========================================================
           HERO BANNER: Sky-Airy Background Crossfade + 3D Cutout + Inverted Notch
           ========================================================= */
        .ca-hero {
            position: relative;
            overflow: hidden;
            border-radius: 26px;
            border: 1px solid rgba(2, 132, 199, 0.22);
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 52%, #dbeafe 100%);
            padding: 26px 22px 34px;
            margin-bottom: 22px;
            box-shadow: 0 20px 44px -20px rgba(2, 132, 199, 0.35);
        }
        @media (min-width: 768px) {
            .ca-hero { padding: 42px 38px 54px; }
        }
        .ca-hero-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }
        .ca-hero-slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transform: scale(1.02);
            animation: caHeroFade 24s infinite ease-in-out;
            will-change: opacity, transform;
        }
        .ca-hero-slide.s1 { animation-delay: 0s; }
        .ca-hero-slide.s2 { animation-delay: 6s; }
        .ca-hero-slide.s3 { animation-delay: 12s; }
        .ca-hero-slide.s4 { animation-delay: 18s; }

        @keyframes caHeroFade {
            0%   { opacity: 0; transform: scale(1.00); }
            7%   { opacity: 0.42; transform: scale(1.02); }
            25%  { opacity: 0.42; transform: scale(1.06); }
            32%  { opacity: 0; transform: scale(1.08); }
            100% { opacity: 0; transform: scale(1.08); }
        }
        @media (prefers-reduced-motion: reduce) {
            .ca-hero-slide { animation: none; opacity: 0; transform: none; }
            .ca-hero-slide.s1 { opacity: 0.35; }
        }

        .ca-hero-scrim {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background: linear-gradient(
                180deg,
                rgba(240, 249, 255, 0.92) 0%,
                rgba(224, 242, 254, 0.84) 55%,
                rgba(219, 234, 254, 0.78) 100%
            );
        }
        @media (min-width: 960px) {
            .ca-hero-scrim {
                background: linear-gradient(
                    102deg,
                    rgba(255, 255, 255, 0.94) 0%,
                    rgba(240, 249, 255, 0.88) 48%,
                    rgba(224, 242, 254, 0.65) 100%
                );
            }
        }

        .ca-hero-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: center;
        }
        @media (min-width: 920px) {
            .ca-hero-grid {
                grid-template-columns: auto minmax(0, 1.05fr) minmax(0, 0.95fr);
                gap: 28px;
            }
        }

        /* Vertical 1-2-3 Step Rail from Reference 1 */
        .ca-vrail {
            display: none;
            flex-direction: column;
            align-items: center;
            gap: 0;
        }
        @media (min-width: 920px) {
            .ca-vrail { display: flex; }
        }
        .ca-vrail-dot {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(2, 132, 199, 0.25);
            color: var(--text);
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(2, 132, 199, 0.12);
        }
        .ca-vrail-dot.active {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
        }
        .ca-vrail-line {
            width: 1.5px;
            height: 36px;
            background: rgba(2, 132, 199, 0.28);
        }

        .ca-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--accent-ink);
            margin-bottom: 10px;
        }
        .ca-hero-title {
            margin: 0;
            font-size: 30px;
            line-height: 1.12;
            font-weight: 600;
            letter-spacing: -0.025em;
            color: var(--text);
        }
        @media (min-width: 640px) {
            .ca-hero-title { font-size: 40px; }
        }
        .ca-hero-title span { color: #0284c7; }
        .ca-hero-sub {
            margin: 14px 0 22px;
            font-size: 14.5px;
            line-height: 1.65;
            color: var(--text-secondary);
            max-width: 490px;
        }
        .ca-hero-cta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }
        .btn-pill { border-radius: 999px; }
        .btn-glow {
            box-shadow: 0 10px 24px -6px rgba(2, 132, 199, 0.55);
        }
        .btn-glow:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px -6px rgba(2, 132, 199, 0.68);
        }
        .ca-circle-btn {
            width: 44px;
            height: 44px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid rgba(2, 132, 199, 0.24);
            color: #0284c7;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
            transition: transform 180ms var(--ease), background-color 180ms var(--ease);
        }
        .ca-circle-btn:hover {
            transform: translateY(-2px);
            background: var(--sky-soft);
        }
        .ca-micro-trust {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 12px;
            color: var(--text-secondary);
        }
        .ca-micro-trust span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .ca-micro-trust svg { color: #0284c7; }

        /* Floating 3D Studio Product Render Showcase */
        .ca-3d-stage {
            position: relative;
            border-radius: 22px;
            padding: 10px;
            background: rgba(255, 255, 255, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            box-shadow: 0 22px 44px -18px rgba(15, 23, 42, 0.22);
            transition: transform 350ms var(--ease), box-shadow 350ms var(--ease);
        }
        .ca-3d-stage:hover {
            transform: translateY(-5px) scale(1.015);
            box-shadow: 0 28px 54px -18px rgba(2, 132, 199, 0.32);
        }
        .ca-3d-img {
            display: block;
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-radius: 16px;
        }
        .ca-3d-float-badge {
            position: absolute;
            top: 18px;
            left: 18px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.82);
            backdrop-filter: blur(8px);
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .ca-3d-float-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #38bdf8;
        }

        /* Inverted Curved Bottom-Right Notch (Signature of Reference 1) */
        .ca-hero-notch {
            position: relative;
            z-index: 3;
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid var(--hairline);
            border-radius: 18px;
            padding: 14px 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            box-shadow: 0 10px 24px -12px rgba(15, 23, 42, 0.12);
        }
        @media (min-width: 920px) {
            .ca-hero-notch {
                position: absolute;
                right: 0;
                bottom: 0;
                margin-top: 0;
                border-radius: 22px 0 0 0;
                border-right: none;
                border-bottom: none;
                padding: 14px 22px 14px 24px;
                min-width: 340px;
            }
        }
        .ca-avatar-stack {
            display: inline-flex;
            align-items: center;
        }
        .ca-avatar-stack img {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            object-fit: cover;
            border: 2px solid #ffffff;
            margin-left: -10px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.14);
        }
        .ca-avatar-stack img:first-child { margin-left: 0; }
        .ca-notch-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            transition: color 150ms var(--ease), transform 150ms var(--ease);
        }
        .ca-notch-link:hover { color: #0284c7; transform: translateX(3px); }

        /* Trust Strip */
        .ca-trust-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 14px 20px;
            margin-bottom: 28px;
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid var(--hairline);
        }
        .ca-trust-pill-row {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
        }
        .ca-trust-pill-row span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* =========================================================
           ROYAL COBALT SHOWCASE BAND (DNA of Reference 2 AirLume.Ai)
           Houses 3 Glassmorphic Cards + Anti-IDOR Order Lookup
           ========================================================= */
        .ca-cobalt-band {
            position: relative;
            overflow: hidden;
            border-radius: 26px;
            padding: 32px 20px;
            margin-bottom: 34px;
            background:
                repeating-linear-gradient(
                    90deg,
                    rgba(255, 255, 255, 0.025) 0px,
                    rgba(255, 255, 255, 0.025) 28px,
                    transparent 28px,
                    transparent 56px
                ),
                radial-gradient(circle at 20% 20%, rgba(56, 189, 248, 0.24), transparent 55%),
                linear-gradient(160deg, #061437 0%, #0b235d 52%, #12358c 100%);
            color: #ffffff;
            box-shadow: 0 24px 48px -20px rgba(6, 20, 55, 0.55);
        }
        @media (min-width: 768px) {
            .ca-cobalt-band { padding: 44px 36px; }
        }
        .ca-cobalt-head {
            text-align: center;
            max-width: 640px;
            margin: 0 auto 28px;
        }
        .ca-cobalt-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(186, 230, 253, 0.25);
            font-size: 12px;
            font-weight: 500;
            color: #bae6fd;
            margin-bottom: 12px;
        }
        .ca-cobalt-title {
            margin: 0;
            font-size: 25px;
            line-height: 1.22;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: #ffffff;
        }
        @media (min-width: 640px) {
            .ca-cobalt-title { font-size: 32px; }
        }
        .ca-cobalt-sub {
            margin: 10px 0 0;
            font-size: 14px;
            color: #cbd5e1;
            line-height: 1.6;
        }

        .ca-showcase-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
            align-items: stretch;
        }
        @media (min-width: 960px) {
            .ca-showcase-grid {
                grid-template-columns: 0.9fr 1.05fr 1.05fr;
                gap: 18px;
                align-items: center;
            }
        }
        .ca-glass-light {
            background: rgba(255, 255, 255, 0.96);
            color: var(--text);
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 18px 36px -14px rgba(0, 0, 0, 0.35);
            transition: transform 220ms var(--ease);
        }
        .ca-glass-light:hover { transform: translateY(-4px); }
        .ca-glass-dark {
            background: rgba(15, 23, 42, 0.46);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(147, 197, 253, 0.32);
            border-radius: 18px;
            padding: 22px;
            color: #ffffff;
            box-shadow: 0 18px 40px -14px rgba(0, 0, 0, 0.42);
            transition: border-color 200ms var(--ease), transform 220ms var(--ease);
        }
        .ca-glass-dark:hover {
            border-color: rgba(56, 189, 248, 0.72);
            transform: translateY(-3px);
        }
        .ca-dark-input {
            width: 100%;
            min-height: 42px;
            padding: 8px 12px;
            border-radius: 9px;
            border: 1px solid rgba(148, 163, 184, 0.35);
            background: rgba(255, 255, 255, 0.95);
            color: #0f172a;
            font-size: 14px;
            font-family: var(--font-mono);
        }
        .ca-dark-input:focus {
            outline: none;
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.28);
        }

        /* =========================================================
           BENTO GRID: 4 LAYANAN + 4 KEUNGGULAN (Reference 2 Rhythm)
           ========================================================= */
        .ca-sec-center {
            text-align: center;
            max-width: 620px;
            margin: 0 auto 22px;
        }
        .ca-sec-pill {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            background: var(--sky-soft);
            border: 1px solid var(--sky-border);
            color: var(--accent-ink);
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .ca-sec-h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            color: var(--text);
            letter-spacing: -0.02em;
        }
        @media (min-width: 640px) {
            .ca-sec-h2 { font-size: 28px; }
        }
        .ca-sec-p {
            margin: 6px 0 0;
            font-size: 14px;
            color: var(--text-secondary);
        }

        .ca-bento-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
            margin-bottom: 34px;
        }
        @media (min-width: 640px) {
            .ca-bento-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (min-width: 960px) {
            .ca-bento-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
        .ca-bento-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #ffffff;
            border: 1px solid var(--hairline);
            border-radius: 16px;
            padding: 20px;
            transition: transform 200ms var(--ease), border-color 200ms var(--ease), box-shadow 200ms var(--ease);
        }
        .ca-bento-card:hover {
            transform: translateY(-4px);
            border-color: var(--sky-border);
            box-shadow: 0 16px 32px -14px rgba(2, 132, 199, 0.24);
        }
        .ca-bento-card.featured {
            background: linear-gradient(155deg, #0284c7 0%, #1d4ed8 100%);
            border-color: #0284c7;
            color: #ffffff;
            box-shadow: 0 18px 34px -12px rgba(2, 132, 199, 0.48);
        }
        .ca-bento-card.featured:hover {
            box-shadow: 0 22px 40px -10px rgba(29, 78, 216, 0.56);
        }
        .ca-bento-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--sky-soft);
            color: #0284c7;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            transition: transform 200ms var(--ease);
        }
        .ca-bento-card:hover .ca-bento-icon { transform: scale(1.08) rotate(-3deg); }
        .ca-bento-card.featured .ca-bento-icon {
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
        }
        .ca-bento-title {
            margin: 0;
            font-size: 15.5px;
            font-weight: 600;
            line-height: 1.3;
        }
        .ca-bento-desc {
            margin: 6px 0 14px;
            font-size: 12.8px;
            line-height: 1.55;
            color: var(--text-secondary);
        }
        .ca-bento-card.featured .ca-bento-desc { color: #dbeafe; }
        .ca-bento-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #0284c7;
        }
        .ca-bento-card.featured .ca-bento-link { color: #ffffff; }
        .ca-bento-link svg { transition: transform 180ms var(--ease); }
        .ca-bento-card:hover .ca-bento-link svg { transform: translateX(4px); }

        /* =========================================================
           3-STEP ELEVATED JOURNEY (Signature of Reference 1)
           ========================================================= */
        .ca-journey-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
            align-items: center;
            margin-bottom: 34px;
        }
        @media (min-width: 840px) {
            .ca-journey-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
            }
        }
        .ca-j-card {
            background: #ffffff;
            border: 1px solid var(--hairline);
            border-radius: 18px;
            padding: 24px 20px;
            transition: transform 200ms var(--ease), border-color 200ms var(--ease);
        }
        .ca-j-card:hover { transform: translateY(-3px); border-color: var(--sky-border); }
        .ca-j-card.elevated {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #0ea5e9 0%, #1d4ed8 100%);
            border-color: #0284c7;
            color: #ffffff;
            padding: 32px 24px;
            box-shadow: 0 22px 44px -14px rgba(2, 132, 199, 0.52);
        }
        .ca-j-card.elevated:hover { transform: translateY(-5px); }
        .ca-j-orb {
            position: absolute;
            top: -18px;
            right: -18px;
            width: 112px;
            height: 112px;
            border-radius: 999px;
            object-fit: cover;
            opacity: 0.34;
            border: 3px solid rgba(255, 255, 255, 0.4);
            pointer-events: none;
        }

        /* =========================================================
           CURATED GALLERY CARDS WITH HOVER ZOOM & RATING PILL
           ========================================================= */
        .ca-gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 34px;
        }
        @media (min-width: 840px) {
            .ca-gallery-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
        }
        .ca-gal-card {
            background: #ffffff;
            border: 1px solid var(--hairline);
            border-radius: 16px;
            padding: 10px;
            transition: transform 200ms var(--ease), border-color 200ms var(--ease), box-shadow 200ms var(--ease);
        }
        .ca-gal-card:hover {
            transform: translateY(-4px);
            border-color: var(--sky-border);
            box-shadow: 0 16px 32px -14px rgba(2, 132, 199, 0.22);
        }
        .ca-gal-frame {
            overflow: hidden;
            border-radius: 12px;
            aspect-ratio: 6 / 7;
            background: var(--bg);
            margin-bottom: 10px;
        }
        .ca-gal-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 420ms var(--ease);
        }
        .ca-gal-card:hover .ca-gal-frame img { transform: scale(1.07); }
        .ca-gal-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 0 4px 4px;
        }
        .ca-gal-rate {
            padding: 3px 9px;
            border-radius: 999px;
            background: #0284c7;
            color: #ffffff;
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            flex-shrink: 0;
        }

        /* =========================================================
           EDITORIAL PROMO SPLIT (Bottom Reference 1) + WORKSHOP
           ========================================================= */
        .ca-editorial {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            align-items: center;
            background: #ffffff;
            border: 1px solid var(--hairline);
            border-radius: 22px;
            padding: 20px;
            margin-bottom: 24px;
        }
        @media (min-width: 840px) {
            .ca-editorial {
                grid-template-columns: 280px minmax(0, 1fr);
                gap: 28px;
                padding: 24px;
            }
        }
        .ca-editorial-img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-radius: 16px;
            display: block;
        }
        .ca-promo-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 16px;
            padding: 14px 18px;
            border-radius: 14px;
            background: linear-gradient(90deg, #e0f2fe 0%, #f0f9ff 100%);
            border: 1px solid var(--sky-border);
            font-weight: 600;
            color: var(--text);
            transition: transform 180ms var(--ease), box-shadow 180ms var(--ease);
        }
        .ca-promo-bar:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px -10px rgba(2, 132, 199, 0.35);
        }

        /* Mobile Sticky Bottom Quick CTA (<= 640px) */
        .ca-mobile-sticky {
            position: fixed;
            left: 12px;
            right: 12px;
            bottom: 12px;
            z-index: 40;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 8px;
            padding: 8px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border: 1px solid var(--sky-border);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        }
        @media (min-width: 641px) {
            .ca-mobile-sticky { display: none; }
        }
    </style>

    {{-- 1. HERO SECTION: Sky-Airy Background Crossfade + 1-2-3 Rail + 3D Packaging + Curved Notch --}}
    <section class="ca-hero" aria-label="Beranda Cindy Advertising">
        <div class="ca-hero-bg" aria-hidden="true">
            <div class="ca-hero-slide s1" style="background-image: url('{{ asset('images/landing/hero-1.jpg') }}');"></div>
            <div class="ca-hero-slide s2" style="background-image: url('{{ asset('images/landing/hero-2.jpg') }}');"></div>
            <div class="ca-hero-slide s3" style="background-image: url('{{ asset('images/landing/hero-3.jpg') }}');"></div>
            <div class="ca-hero-slide s4" style="background-image: url('{{ asset('images/landing/hero-4.jpg') }}');"></div>
        </div>
        <div class="ca-hero-scrim" aria-hidden="true"></div>

        <div class="ca-hero-grid">
            {{-- Vertical 1-2-3 Step Indicator --}}
            <div class="ca-vrail" aria-hidden="true">
                <span class="ca-vrail-dot active">1</span>
                <span class="ca-vrail-line"></span>
                <span class="ca-vrail-dot">2</span>
                <span class="ca-vrail-line"></span>
                <span class="ca-vrail-dot">3</span>
            </div>

            {{-- Left Value Proposition --}}
            <div>
                <div class="ca-kicker">
                    <span class="ca-3d-float-dot"></span>
                    <span>Workshop Sidoarjo • Kemasan Custom &amp; Sablon</span>
                </div>

                <h1 class="ca-hero-title">
                    Cetak Kemasan &amp; Sablon <span>{{ $shop->shop_name }}</span> Lebih Terpantau!
                </h1>

                <p class="ca-hero-sub">
                    Pesan sablon gelas cup, plastik kemasan, sablon DTF baju, dan stiker custom langsung dari HP atau komputer tanpa mendaftar akun. Mockup desain, progres cetak, hingga rincian pembayaran terpantau dalam satu tautan.
                </p>

                <div class="ca-hero-cta">
                    <a href="{{ route('public.order') }}" class="btn btn-primary btn-lg btn-pill btn-glow">
                        <span>Pesan Sekarang</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 5l7 7-7 7" />
                        </svg>
                    </a>
                    <a href="#lacak-pesanan" class="ca-circle-btn" title="Lacak Pesanan" aria-label="Lacak Pesanan">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </a>
                    <a href="{{ $waConsultUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-lg btn-pill">
                        <span>Chat WhatsApp</span>
                    </a>
                </div>

                <div class="ca-micro-trust">
                    <span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                        Tanpa Login Pelanggan
                    </span>
                    <span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                        ACC Mockup Sebelum Cetak
                    </span>
                </div>
            </div>

            {{-- Right 3D Studio Product Render --}}
            <div class="ca-3d-stage">
                <span class="ca-3d-float-badge">
                    <span class="ca-3d-float-dot"></span>
                    Cup • Plastik • DTF • Stiker
                </span>
                <img
                    src="{{ asset('images/landing/hero-3d-packaging.jpg') }}"
                    alt="Ilustrasi 3D produk kemasan custom Cindy Advertising: gelas cup, kemasan plastik, kaos DTF, dan stiker"
                    class="ca-3d-img"
                >
            </div>
        </div>

        {{-- Inverted Bottom-Right Notch --}}
        <div class="ca-hero-notch">
            <div class="ca-avatar-stack" aria-hidden="true">
                <img src="{{ asset('images/landing/gallery-1.jpg') }}" alt="">
                <img src="{{ asset('images/landing/gallery-2.jpg') }}" alt="">
                <img src="{{ asset('images/landing/gallery-3.jpg') }}" alt="">
            </div>
            <div>
                <a href="#sec-galeri" class="ca-notch-link">
                    <span>Lihat Hasil Cetak Nyata</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                </a>
                <div style="font-size: 11.5px; color: var(--text-muted);">Dokumentasi produksi Sidoarjo</div>
            </div>
        </div>
    </section>

    {{-- TRUST STRIP --}}
    <div class="ca-trust-strip">
        <span style="font-size: 12.5px; font-weight: 600; color: var(--text-secondary);">Dipercaya Pelaku Usaha Kuliner &amp; Komunitas</span>
        <div class="ca-trust-pill-row">
            <span>4–5 Order Harian · Partai Besar</span>
            <span>Pre-Order Terstruktur 6 Tahap</span>
            <span>Nota Digital Anti-Hilang</span>
            <span>Tersedia Pengambilan &amp; Ekspedisi</span>
        </div>
    </div>

    {{-- 2. ROYAL COBALT GLASSMORPHIC SHOWCASE + ANTI-IDOR LOOKUP (Reference 2 DNA) --}}
    <section class="ca-cobalt-band" id="lacak-pesanan" aria-label="Pelacakan Pesanan dan Ringkasan Sistem">
        <div class="ca-cobalt-head">
            <span class="ca-cobalt-pill">Pantau Produksi &amp; Pembayaran Tanpa Login</span>
            <h2 class="ca-cobalt-title">Lacak Progres Desain &amp; Tagihan Pesanan Anda</h2>
            <p class="ca-cobalt-sub">
                Cek status pengerjaan, pratinjau mockup untuk disetujui (ACC), serta sisa pembayaran secara aman memakai kode pesanan dan 4 digit terakhir WhatsApp.
            </p>
        </div>

        <div class="ca-showcase-grid">
            {{-- Left Light Floating Card --}}
            <div class="ca-glass-light">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
                    <span class="tag tag-info">Transparan</span>
                    <span class="mono" style="font-size:12px; color:#0284c7; font-weight:600;">6 TAHAP</span>
                </div>
                <div style="font-size:22px; font-weight:600; color:#0f172a; line-height:1.2;">100% Terpantau</div>
                <p style="margin:6px 0 14px; font-size:12.5px; color:#475569; line-height:1.5;">
                    Dari Pesanan Masuk, ACC Desain, Antre Produksi, Proses Cetak, hingga Siap Diambil.
                </p>
                <a href="{{ route('public.order') }}" class="btn btn-outline btn-sm btn-pill">
                    Buat Pesanan Baru &rarr;
                </a>
            </div>

            {{-- Center Tall Preview Card --}}
            <div class="ca-glass-light" style="display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <div style="font-size:11.5px; color:#64748b; text-transform:uppercase; letter-spacing:0.06em; margin-bottom:4px;">Pratinjau Nota Digital</div>
                    <div style="font-size:16px; font-weight:600; color:#0f172a; margin-bottom:10px;">ACC Mockup &amp; Sisa Tagihan Real-Time</div>
                </div>
                <img
                    src="{{ asset('images/landing/hero-2.jpg') }}"
                    alt="Contoh hasil cetak paper cup Cindy Advertising"
                    style="width:100%; height:145px; object-fit:cover; border-radius:12px; margin-bottom:10px;"
                >
                <div style="display:flex; align-items:center; justify-content:space-between; font-size:12px; color:#0369a1; background:#f0f9ff; padding:8px 10px; border-radius:10px;">
                    <span>Revisi desain terkunci aman saat produksi</span>
                    <span class="mono" style="font-weight:600;">UUID v4</span>
                </div>
            </div>

            {{-- Right Frosted Dark-Glass Anti-IDOR Lookup Form --}}
            <div class="ca-glass-dark">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
                    <span style="font-size:15px; font-weight:600;">Lacak Pesanan Cepat</span>
                    <span style="padding:3px 9px; border-radius:999px; background:rgba(56,189,248,0.22); color:#bae6fd; font-size:11px; font-weight:600;">Verifikasi Aman</span>
                </div>

                @if ($lookupError)
                    <div class="alert alert-danger" style="margin-bottom:10px; font-size:12.5px;">
                        {{ $lookupError }}
                    </div>
                @endif

                <form wire:submit="trackOrder" style="display:flex; flex-direction:column; gap:10px;">
                    <div>
                        <label for="lookup-code" style="display:block; font-size:12px; color:#cbd5e1; margin-bottom:4px;">Kode Pesanan / Token UUID</label>
                        <input
                            id="lookup-code"
                            type="text"
                            wire:model="order_code"
                            class="ca-dark-input"
                            placeholder="Contoh: ORD-2612-001"
                            autocomplete="off"
                        >
                        @error('order_code') <span style="display:block; margin-top:4px; font-size:11.5px; color:#fca5a5;">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="lookup-last4" style="display:block; font-size:12px; color:#cbd5e1; margin-bottom:4px;">4 Digit Terakhir No. WhatsApp</label>
                        <input
                            id="lookup-last4"
                            type="text"
                            inputmode="numeric"
                            maxlength="4"
                            wire:model="phone_last4"
                            class="ca-dark-input"
                            placeholder="Contoh: 7890 (opsional jika pakai UUID)"
                            autocomplete="off"
                        >
                        @error('phone_last4') <span style="display:block; margin-top:4px; font-size:11.5px; color:#fca5a5;">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-pill" style="margin-top:4px;" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="trackOrder">Lacak Pesanan Sekarang</span>
                        <span wire:loading wire:target="trackOrder">Memeriksa pesanan...</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- 3. BENTO GRID: 4 LAYANAN + 4 KEUNGGULAN SISTEM --}}
    <section id="sec-layanan" aria-labelledby="heading-layanan">
        <div class="ca-sec-center">
            <span class="ca-sec-pill">Layanan &amp; Keunggulan</span>
            <h2 id="heading-layanan" class="ca-sec-h2">Layanan Percetakan Terpadu {{ $shop->shop_name }}</h2>
            <p class="ca-sec-p">Klik kategori layanan untuk langsung membuka formulir pemesanan dengan spesifikasi khusus produk tersebut.</p>
        </div>

        <div class="ca-bento-grid">
            @foreach ($services as $svc)
                <a href="{{ route('public.order', ['category' => $svc['code']]) }}" class="ca-bento-card {{ $svc['featured'] ? 'featured' : '' }}">
                    <div>
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
                            <span class="ca-bento-icon" aria-hidden="true">
                                @if ($svc['code'] === 'CUP')
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1.5 13h-9L6 7Z" /><path d="M5 7h14" /><path d="M9 7V4h6v3" /></svg>
                                @elseif ($svc['code'] === 'PLASTIK')
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l1 12H5L6 8Z" /><path d="M9 8V6a3 3 0 0 1 6 0v2" /></svg>
                                @elseif ($svc['code'] === 'DTF_BAJU')
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4 4 7l2 3 2-1v11h8V9l2 1 2-3-4-3-2 2h-4L8 4Z" /></svg>
                                @else
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v6l-6 7H7a3 3 0 0 1-3-3V7Z" /><path d="M14 20v-4a3 3 0 0 1 3-3h3" /></svg>
                                @endif
                            </span>
                            <span style="font-size:11px; font-weight:600; padding:3px 9px; border-radius:999px; {{ $svc['featured'] ? 'background:rgba(255,255,255,0.2); color:#fff;' : 'background:#f0f9ff; color:#0369a1;' }}">
                                {{ $svc['tag'] }}
                            </span>
                        </div>
                        <h3 class="ca-bento-title">{{ $svc['title'] }}</h3>
                        <p class="ca-bento-desc">{{ $svc['subtitle'] }}</p>
                    </div>

                    <div class="ca-bento-link">
                        <span>Pesan Sekarang</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                    </div>
                </a>
            @endforeach

            @foreach ($advantages as $adv)
                <div class="ca-bento-card">
                    <div>
                        <span class="ca-bento-icon" aria-hidden="true">
                            @if ($adv['icon'] === 'shield')
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" /></svg>
                            @elseif ($adv['icon'] === 'sparkles')
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3Z" /></svg>
                            @elseif ($adv['icon'] === 'receipt')
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4Z" /><path d="M8 7h8M8 11h8M8 15h5" /></svg>
                            @else
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="20" x="5" y="2" rx="2" /><path d="M12 18h.01" /></svg>
                            @endif
                        </span>
                        <h3 class="ca-bento-title">{{ $adv['title'] }}</h3>
                        <p class="ca-bento-desc" style="margin-bottom:0;">{{ $adv['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 4. 3-STEP ELEVATED WORKFLOW (Signature of Reference 1) --}}
    <section id="sec-alur" aria-labelledby="heading-alur">
        <div class="ca-sec-center">
            <h2 id="heading-alur" class="ca-sec-h2">Pesan Kemasan Custom Jadi Sederhana!</h2>
            <p class="ca-sec-p">Alur pemesanan terstruktur dari pengajuan spesifikasi hingga pengambilan hasil cetak.</p>
        </div>

        <div class="ca-journey-grid">
            <div class="ca-j-card">
                <span class="tag tag-info" style="margin-bottom:12px;">Langkah 01</span>
                <h3 style="margin:0 0 8px; font-size:17px; font-weight:600;">Pilih Produk &amp; Unggah Logo</h3>
                <p style="margin:0; font-size:13.5px; color:var(--text-secondary); line-height:1.6;">
                    Isi ukuran, bahan, kuantitas, dan lampirkan desain mentah Anda langsung di halaman /order tanpa membuat akun.
                </p>
            </div>

            <div class="ca-j-card elevated">
                <img src="{{ asset('images/landing/hero-3d-packaging.jpg') }}" alt="" class="ca-j-orb" aria-hidden="true">
                <span style="display:inline-block; padding:4px 10px; border-radius:999px; background:rgba(255,255,255,0.2); font-size:11.5px; font-weight:600; margin-bottom:12px;">Langkah 02</span>
                <h3 style="margin:0 0 8px; font-size:19px; font-weight:600;">Review Harga &amp; ACC Mockup</h3>
                <p style="margin:0 0 18px; font-size:13.5px; color:#e0f2fe; line-height:1.6;">
                    Tim kami mengonfirmasi harga final dan mengunggah mockup digital. Anda bisa langsung klik ACC atau minta revisi melalui tautan pribadi.
                </p>
                <a href="{{ route('public.order') }}" style="display:inline-flex; align-items:center; gap:6px; font-size:13px; font-weight:600; color:#ffffff;">
                    <span>Mulai Isi Formulir</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                </a>
            </div>

            <div class="ca-j-card">
                <span class="tag tag-info" style="margin-bottom:12px;">Langkah 03</span>
                <h3 style="margin:0 0 8px; font-size:17px; font-weight:600;">Produksi &amp; Serah Terima</h3>
                <p style="margin:0; font-size:13.5px; color:var(--text-secondary); line-height:1.6;">
                    Stok bahan terpantau otomatis, proses cetak berjalan rapi, dan Anda mendapat info resi atau jadwal ambil beserta status pelunasan.
                </p>
            </div>
        </div>
    </section>

    {{-- 5. GALERI HASIL PRODUKSI NYATA (Reference 1 Popular Cards Style) --}}
    <section id="sec-galeri" aria-labelledby="heading-galeri">
        <div class="ca-sec-head" style="display:flex; flex-wrap:wrap; align-items:flex-end; justify-content:space-between; gap:12px; margin-bottom:16px;">
            <div>
                <h2 id="heading-galeri" class="ca-sec-h2">Hasil Produksi Nyata Workshop</h2>
                <p class="ca-sec-p">Contoh hasil sablon kemasan dan cup yang dikerjakan tim {{ $shop->shop_name }}.</p>
            </div>
            <a href="{{ route('public.order') }}" class="btn btn-dark btn-sm btn-pill">Pesan Custom Sekarang &rarr;</a>
        </div>

        <div class="ca-gallery-grid">
            @foreach ($galleryItems as $gal)
                <div class="ca-gal-card">
                    <div class="ca-gal-frame">
                        <img src="{{ $gal['image'] }}" alt="{{ $gal['title'] }}" loading="lazy">
                    </div>
                    <div class="ca-gal-meta">
                        <div>
                            <div style="font-size:13.5px; font-weight:600; color:var(--text);">{{ $gal['title'] }}</div>
                            <div style="font-size:11.5px; color:var(--text-muted);">{{ $gal['caption'] }}</div>
                        </div>
                        <span class="ca-gal-rate">&#9733; {{ $gal['rating'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 6. EDITORIAL PROMO SPLIT + WORKSHOP & ADMIN ENTRY --}}
    <section class="ca-editorial" aria-label="Konsultasi dan Lokasi Workshop">
        <img src="{{ asset('images/landing/hero-1.jpg') }}" alt="Hasil cup sablon {{ $shop->shop_name }}" class="ca-editorial-img" loading="lazy">
        <div>
            <div style="font-size:11.5px; font-weight:600; text-transform:uppercase; letter-spacing:0.08em; color:#0284c7; margin-bottom:6px;">
                {{ $shop->shop_name }} · {{ $shop->address }}
            </div>
            <h2 style="margin:0; font-size:24px; line-height:1.15; font-weight:600; letter-spacing:-0.02em; color:var(--text);">
                KEMASAN RAPI MENAIKKAN NILAI JUAL PRODUK ANDA
            </h2>
            <p style="margin:10px 0 0; font-size:13.5px; color:var(--text-secondary); line-height:1.6;">
                Melayani pemesanan satuan maupun partai besar setiap hari. Konsultasikan spesifikasi bahan via WhatsApp <span class="mono">+{{ $shopWa }}</span> atau kunjungi workshop kami.
            </p>

            <a href="{{ route('public.order') }}" class="ca-promo-bar">
                <span>Isi Formulir Pemesanan Tanpa Login</span>
                <span>&rarr;</span>
            </a>

            <div style="display:flex; flex-wrap:wrap; gap:10px; margin-top:14px;">
                @if (! empty($shop->maps_url))
                    <a href="{{ $shop->maps_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm btn-pill">
                        Buka Google Maps
                    </a>
                @endif
                <a href="{{ url('/admin') }}" class="btn btn-dark btn-sm btn-pill">
                    Masuk Panel Admin / Owner
                </a>
            </div>
        </div>
    </section>

    {{-- MOBILE STICKY QUICK ACTION BAR --}}
    <div class="ca-mobile-sticky">
        <a href="{{ route('public.order') }}" class="btn btn-primary btn-sm btn-pill">
            Pesan Sekarang
        </a>
        <a href="#lacak-pesanan" class="btn btn-outline btn-sm btn-pill">
            Lacak
        </a>
    </div>
</div>
