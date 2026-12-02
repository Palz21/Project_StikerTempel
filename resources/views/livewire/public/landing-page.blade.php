<div>
    <style>
        /* =========================================================
           HERO BANNER: Strong Studio Vignette + Crossfade + 3D Float + Orbital Motion
           ========================================================= */
        .ca-hero {
            position: relative;
            overflow: hidden;
            border-radius: clamp(20px, 2.2vw, 30px);
            border: 1px solid rgba(2, 132, 199, 0.25);
            background: linear-gradient(135deg, #dff0fe 0%, #c6e6fd 52%, #dceafe 100%);
            padding: clamp(24px, 3.8vw, 56px) clamp(18px, 4vw, 56px) clamp(32px, 4.8vw, 68px);
            margin-bottom: 24px;
            box-shadow:
                0 28px 64px -22px rgba(2, 132, 199, 0.34),
                inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }
        /* Graphic decorative orbital ring & smooth rotation */
        .ca-hero-orb-svg {
            position: absolute;
            top: -90px;
            right: -70px;
            width: clamp(340px, 38vw, 580px);
            height: clamp(340px, 38vw, 580px);
            z-index: 1;
            opacity: 0.42;
            pointer-events: none;
            animation: caSlowSpin 48s linear infinite;
        }
        /* Graphic geometric wave ribbon at bottom-left of hero */
        .ca-hero-wave-svg {
            position: absolute;
            left: -40px;
            bottom: -30px;
            width: clamp(280px, 34vw, 520px);
            z-index: 1;
            opacity: 0.35;
            pointer-events: none;
        }
        @keyframes caSlowSpin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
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
            animation: caHeroFade 24s infinite cubic-bezier(0.37, 0, 0.63, 1);
            will-change: opacity, transform;
        }
        .ca-hero-slide.s1 { animation-delay: 0s; }
        .ca-hero-slide.s2 { animation-delay: 6s; }
        .ca-hero-slide.s3 { animation-delay: 12s; }
        .ca-hero-slide.s4 { animation-delay: 18s; }

        @keyframes caHeroFade {
            0%   { opacity: 0; transform: scale(1.00); }
            8%   { opacity: 0.42; transform: scale(1.02); }
            25%  { opacity: 0.42; transform: scale(1.06); }
            33%  { opacity: 0; transform: scale(1.08); }
            100% { opacity: 0; transform: scale(1.08); }
        }

        /* Strong Studio Vignette + Directional Scrim over Hero Photos */
        .ca-hero-scrim {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background:
                radial-gradient(ellipse 75% 75% at 62% 45%, transparent 32%, rgba(12, 74, 110, 0.24) 100%),
                linear-gradient(
                    180deg,
                    rgba(255, 255, 255, 0.94) 0%,
                    rgba(240, 249, 255, 0.87) 55%,
                    rgba(219, 234, 254, 0.78) 100%
                );
        }
        @media (min-width: 960px) {
            .ca-hero-scrim {
                background:
                    radial-gradient(ellipse 72% 78% at 68% 46%, transparent 34%, rgba(7, 89, 133, 0.22) 100%),
                    linear-gradient(
                        102deg,
                        rgba(255, 255, 255, 0.96) 0%,
                        rgba(240, 249, 255, 0.90) 48%,
                        rgba(224, 242, 254, 0.60) 100%
                    );
            }
        }

        .ca-hero-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr;
            gap: clamp(22px, 3vw, 44px);
            align-items: center;
        }
        @media (min-width: 960px) {
            .ca-hero-grid {
                grid-template-columns: auto minmax(0, 1.08fr) minmax(0, 0.95fr);
            }
        }

        /* Vertical 1-2-3 Step Indicator */
        .ca-vrail {
            display: none;
            flex-direction: column;
            align-items: center;
        }
        @media (min-width: 960px) {
            .ca-vrail { display: flex; }
        }
        .ca-vrail-dot {
            width: 30px;
            height: 30px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(2, 132, 199, 0.28);
            color: var(--text);
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.14);
        }
        .ca-vrail-dot.active {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
        }
        .ca-vrail-line {
            width: 1.5px;
            height: 44px;
            background: rgba(2, 132, 199, 0.28);
        }

        .ca-hero-title {
            margin: 0;
            font-size: clamp(28px, 3.6vw, 54px);
            line-height: 1.12;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--text);
        }
        .ca-hero-italic {
            font-family: var(--font-serif);
            font-style: italic;
            font-weight: 700;
            color: #0284c7;
        }
        .ca-brush-mark {
            position: relative;
            display: inline-block;
            z-index: 1;
        }
        .ca-brush-mark::after {
            content: '';
            position: absolute;
            left: -4px;
            right: -4px;
            bottom: 3px;
            height: 0.28em;
            background: rgba(56, 189, 248, 0.42);
            border-radius: 6px;
            transform: rotate(-1.2deg);
            z-index: -1;
        }
        .ca-brush-script {
            font-family: var(--font-brush);
            font-size: clamp(22px, 2.2vw, 30px);
            font-weight: 700;
            color: #0369a1;
            display: inline-block;
            transform: rotate(-1.2deg);
        }

        .ca-hero-sub {
            margin: 16px 0 24px;
            font-size: clamp(14px, 1.2vw, 16px);
            line-height: 1.7;
            color: var(--text-secondary);
            max-width: 580px;
        }
        .ca-hero-cta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .btn-pill { border-radius: 999px; }
        .btn-glow {
            box-shadow: 0 12px 26px -6px rgba(2, 132, 199, 0.52);
        }
        .btn-glow:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px -6px rgba(2, 132, 199, 0.65);
        }
        /* Landing Light Sweep Specular Pass across Interactive Cards & 3D Stage */
        .ca-3d-stage,
        .ca-glass-light,
        .ca-glass-dark,
        .ca-bento-card,
        .ca-j-card,
        .ca-gal-card,
        .ca-editorial,
        .ca-promo-bar {
            position: relative;
            overflow: hidden;
        }
        .ca-3d-stage::after,
        .ca-glass-light::after,
        .ca-glass-dark::after,
        .ca-bento-card::after,
        .ca-j-card::after,
        .ca-gal-card::after,
        .ca-editorial::after,
        .ca-promo-bar::after {
            content: '';
            position: absolute;
            inset: 0;
            transform: translateX(-135%) skewX(-18deg);
            background: linear-gradient(110deg, transparent 24%, rgba(255, 255, 255, 0.42) 50%, transparent 76%);
            pointer-events: none;
            transition: transform 680ms var(--ease-expo);
            z-index: 2;
        }
        .ca-bento-card::after,
        .ca-j-card::after,
        .ca-gal-card::after,
        .ca-editorial::after {
            background: linear-gradient(110deg, transparent 26%, rgba(2, 132, 199, 0.09) 50%, transparent 74%);
        }
        .ca-bento-card.featured::after,
        .ca-j-card.elevated::after,
        .ca-glass-dark::after {
            background: linear-gradient(110deg, transparent 24%, rgba(255, 255, 255, 0.24) 50%, transparent 76%);
        }
        .ca-3d-stage:hover::after,
        .ca-glass-light:hover::after,
        .ca-glass-dark:hover::after,
        .ca-bento-card:hover::after,
        .ca-j-card:hover::after,
        .ca-gal-card:hover::after,
        .ca-editorial:hover::after,
        .ca-promo-bar:hover::after {
            transform: translateX(145%) skewX(-18deg);
        }
        @media (prefers-reduced-motion: reduce) {
            .ca-3d-stage::after,
            .ca-glass-light::after,
            .ca-glass-dark::after,
            .ca-bento-card::after,
            .ca-j-card::after,
            .ca-gal-card::after,
            .ca-editorial::after,
            .ca-promo-bar::after {
                display: none;
            }
        }
        .ca-circle-btn {
            width: 46px;
            height: 46px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid rgba(2, 132, 199, 0.24);
            color: #0284c7;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
            transition: transform 200ms var(--ease-expo), background-color 200ms var(--ease-expo);
        }
        .ca-circle-btn:hover {
            transform: translateY(-2px) scale(1.04);
            background: var(--sky-soft);
        }
        .ca-micro-trust {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-secondary);
        }
        .ca-micro-trust span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .ca-micro-trust svg { color: #0284c7; }

        /* Floating 3D Studio Product Render with Gentle Float Motion */
        .ca-3d-stage {
            position: relative;
            border-radius: 24px;
            padding: 12px;
            background: rgba(255, 255, 255, 0.68);
            border: 1px solid rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            box-shadow: 0 26px 52px -18px rgba(15, 23, 42, 0.24);
            animation: caFloat3D 6.5s ease-in-out infinite;
            transition: transform 420ms var(--ease-expo), box-shadow 420ms var(--ease-expo);
        }
        .ca-3d-stage:hover {
            animation-play-state: paused;
            transform: translateY(-8px) scale(1.015);
            box-shadow: 0 34px 64px -18px rgba(2, 132, 199, 0.34);
        }
        @keyframes caFloat3D {
            0%, 100% { transform: translateY(0px); }
            50%      { transform: translateY(-9px); }
        }
        .ca-3d-img {
            display: block;
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-radius: 18px;
        }

        /* Inverted Curved Bottom-Right Notch */
        .ca-hero-notch {
            position: relative;
            z-index: 3;
            margin-top: 24px;
            background: #ffffff;
            border: 1px solid var(--hairline);
            border-radius: 20px;
            padding: 14px 18px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            box-shadow: 0 12px 28px -12px rgba(15, 23, 42, 0.14);
        }
        @media (min-width: 960px) {
            .ca-hero-notch {
                position: absolute;
                right: 0;
                bottom: 0;
                margin-top: 0;
                border-radius: 24px 0 0 0;
                border-right: none;
                border-bottom: none;
                padding: 16px 28px 16px 26px;
                min-width: 380px;
            }
        }
        .ca-avatar-stack {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
        }
        .ca-avatar-stack img {
            width: 38px;
            height: 38px;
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
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text);
            transition: color 180ms var(--ease-expo), transform 180ms var(--ease-expo);
        }
        .ca-notch-link:hover { color: #0284c7; transform: translateX(3px); }

        /* Business Credibility Strip */
        .ca-trust-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 16px clamp(16px, 2.5vw, 28px);
            margin-bottom: 32px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(8px);
            border: 1px solid var(--hairline);
        }
        .ca-trust-pill-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .ca-trust-chip {
            padding: 5px 12px;
            border-radius: 999px;
            background: var(--bg);
            border: 1px solid var(--hairline);
            font-size: 12px;
            font-weight: 500;
            color: var(--text-secondary);
            white-space: nowrap;
        }

        /* =========================================================
           ROYAL COBALT SHOWCASE BAND WITH VIGNETTE & ANTI-IDOR LOOKUP
           ========================================================= */
        .ca-cobalt-band {
            position: relative;
            overflow: hidden;
            border-radius: clamp(20px, 2.2vw, 28px);
            padding: clamp(24px, 4vw, 52px) clamp(14px, 3.5vw, 44px);
            margin-bottom: 40px;
            background:
                radial-gradient(circle at 50% 50%, transparent 34%, rgba(2, 6, 23, 0.58) 100%),
                repeating-linear-gradient(
                    90deg,
                    rgba(255, 255, 255, 0.028) 0px,
                    rgba(255, 255, 255, 0.028) 32px,
                    transparent 32px,
                    transparent 64px
                ),
                radial-gradient(circle at 18% 20%, rgba(56, 189, 248, 0.28), transparent 55%),
                linear-gradient(155deg, #061437 0%, #0b235d 50%, #133b96 100%);
            color: #ffffff;
            box-shadow: 0 28px 56px -22px rgba(6, 20, 55, 0.6);
        }
        .ca-cobalt-head {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 28px;
        }
        .ca-cobalt-title {
            margin: 0;
            font-size: clamp(22px, 2.8vw, 36px);
            line-height: 1.2;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #ffffff;
        }
        .ca-cobalt-sub {
            margin: 10px 0 0;
            font-size: 14px;
            color: #cbd5e1;
            line-height: 1.65;
        }

        .ca-showcase-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
            align-items: stretch;
        }
        @media (min-width: 960px) {
            .ca-showcase-grid {
                grid-template-columns: 0.92fr 1.04fr 1.08fr;
                gap: 22px;
                align-items: center;
            }
        }
        .ca-glass-light {
            background: rgba(255, 255, 255, 0.97);
            color: var(--text);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 20px 40px -14px rgba(0, 0, 0, 0.38);
            transition: transform 280ms var(--ease-expo);
        }
        .ca-glass-light:hover { transform: translateY(-4px); }
        .ca-note-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
            color: #0369a1;
            background: #f0f9ff;
            padding: 9px 12px;
            border-radius: 10px;
            line-height: 1.4;
        }
        .ca-glass-dark {
            background: rgba(15, 23, 42, 0.50);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(147, 197, 253, 0.34);
            border-radius: 20px;
            padding: 20px;
            color: #ffffff;
            box-shadow: 0 20px 44px -14px rgba(0, 0, 0, 0.45);
            transition: border-color 240ms var(--ease-expo), transform 280ms var(--ease-expo);
        }
        @media (min-width: 640px) {
            .ca-glass-light, .ca-glass-dark { padding: 24px; }
        }
        .ca-glass-dark:hover {
            border-color: rgba(56, 189, 248, 0.78);
            transform: translateY(-3px);
        }
        .ca-lookup-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 12px;
        }
        .ca-dark-input {
            width: 100%;
            min-height: 42px;
            padding: 8px 12px;
            border-radius: 9px;
            border: 1px solid rgba(148, 163, 184, 0.35);
            background: rgba(255, 255, 255, 0.96);
            color: #0f172a;
            font-size: 13.5px;
            font-family: var(--font-mono);
        }
        .ca-dark-input:focus {
            outline: none;
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.28);
        }

        /* =========================================================
           BENTO GRID (Wide 4-Col Laptop Layout)
           ========================================================= */
        .ca-sec-center {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 26px;
        }
        .ca-sec-h2 {
            margin: 0;
            font-size: clamp(23px, 2.6vw, 34px);
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.02em;
            line-height: 1.2;
        }
        .ca-sec-p {
            margin: 8px 0 0;
            font-size: 14.5px;
            color: var(--text-secondary);
        }

        .ca-bento-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
            margin-bottom: 42px;
        }
        @media (min-width: 640px) {
            .ca-bento-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (min-width: 980px) {
            .ca-bento-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
        }
        .ca-bento-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--hairline);
            border-radius: 18px;
            padding: 22px;
            transition: transform 280ms var(--ease-expo), border-color 240ms var(--ease-expo), box-shadow 280ms var(--ease-expo);
        }
        .ca-bento-card:hover {
            transform: translateY(-5px);
            border-color: var(--sky-border);
            box-shadow: 0 18px 34px -14px rgba(2, 132, 199, 0.24);
        }
        .ca-bento-card.featured {
            background: linear-gradient(155deg, #0284c7 0%, #1d4ed8 100%);
            border-color: #0284c7;
            color: #ffffff;
            box-shadow: 0 20px 38px -12px rgba(2, 132, 199, 0.48);
        }
        .ca-bento-card.featured:hover {
            box-shadow: 0 24px 44px -10px rgba(29, 78, 216, 0.56);
        }
        .ca-bento-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--sky-soft);
            color: #0284c7;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            transition: transform 260ms var(--ease-expo);
        }
        .ca-bento-card:hover .ca-bento-icon { transform: scale(1.08) rotate(-3deg); }
        .ca-bento-card.featured .ca-bento-icon {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }
        .ca-bento-title {
            margin: 0;
            font-size: 16.5px;
            font-weight: 700;
            line-height: 1.3;
        }
        .ca-bento-desc {
            margin: 7px 0 14px;
            font-size: 13.5px;
            line-height: 1.58;
            color: var(--text-secondary);
        }
        .ca-bento-card.featured .ca-bento-desc { color: #dbeafe; }
        .ca-bento-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13.5px;
            font-weight: 600;
            color: #0284c7;
        }
        .ca-bento-card.featured .ca-bento-link { color: #ffffff; }
        .ca-bento-link svg { transition: transform 200ms var(--ease-expo); }
        .ca-bento-card:hover .ca-bento-link svg { transform: translateX(4px); }

        /* =========================================================
           3-STEP ELEVATED WORKFLOW
           ========================================================= */
        .ca-journey-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
            align-items: center;
            margin-bottom: 42px;
        }
        @media (min-width: 840px) {
            .ca-journey-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 20px;
            }
        }
        .ca-j-card {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--hairline);
            border-radius: 20px;
            padding: 26px 24px;
            transition: transform 280ms var(--ease-expo), border-color 240ms var(--ease-expo);
        }
        .ca-j-card:hover { transform: translateY(-4px); border-color: var(--sky-border); }
        .ca-j-card.elevated {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #0ea5e9 0%, #1d4ed8 100%);
            border-color: #0284c7;
            color: #ffffff;
            padding: 36px 26px;
            box-shadow: 0 24px 48px -14px rgba(2, 132, 199, 0.52);
        }
        .ca-j-card.elevated:hover { transform: translateY(-6px); }
        .ca-j-orb {
            position: absolute;
            top: -18px;
            right: -18px;
            width: 120px;
            height: 120px;
            border-radius: 999px;
            object-fit: cover;
            opacity: 0.34;
            border: 3px solid rgba(255, 255, 255, 0.42);
            pointer-events: none;
        }

        /* =========================================================
           GALERI HASIL PRODUKSI NYATA
           ========================================================= */
        .ca-gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 42px;
        }
        @media (min-width: 840px) {
            .ca-gallery-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
        }
        .ca-gal-card {
            background: #ffffff;
            border: 1px solid var(--hairline);
            border-radius: 18px;
            padding: 10px;
            transition: transform 280ms var(--ease-expo), border-color 240ms var(--ease-expo), box-shadow 280ms var(--ease-expo);
        }
        @media (min-width: 640px) {
            .ca-gal-card { padding: 12px; }
        }
        .ca-gal-card:hover {
            transform: translateY(-5px);
            border-color: var(--sky-border);
            box-shadow: 0 18px 36px -14px rgba(2, 132, 199, 0.24);
        }
        .ca-gal-frame {
            overflow: hidden;
            border-radius: 14px;
            aspect-ratio: 6 / 7;
            background: var(--bg);
            margin-bottom: 10px;
        }
        .ca-gal-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 520ms var(--ease-expo);
        }
        .ca-gal-card:hover .ca-gal-frame img { transform: scale(1.07); }
        .ca-gal-meta {
            display: flex;
            flex-wrap: nowrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            padding: 0 4px 4px;
        }
        .ca-gal-rate {
            padding: 4px 10px;
            border-radius: 999px;
            background: #0284c7;
            color: #ffffff;
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* =========================================================
           EDITORIAL PROMO SPLIT & BUSINESS LOCATION
           ========================================================= */
        .ca-editorial {
            display: grid;
            grid-template-columns: 1fr;
            gap: 22px;
            align-items: center;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid var(--hairline);
            border-radius: 24px;
            padding: clamp(18px, 3vw, 32px);
            margin-bottom: 24px;
            box-shadow: 0 12px 32px -18px rgba(15, 23, 42, 0.14);
        }
        @media (min-width: 840px) {
            .ca-editorial {
                grid-template-columns: 360px minmax(0, 1fr);
                gap: 34px;
            }
        }
        .ca-editorial-img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-radius: 18px;
            display: block;
        }
        .ca-promo-bar {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 18px;
            padding: 14px 18px;
            border-radius: 14px;
            background: linear-gradient(90deg, #e0f2fe 0%, #f0f9ff 100%);
            border: 1px solid var(--sky-border);
            font-size: clamp(13px, 1.5vw, 15px);
            font-weight: 600;
            color: var(--text);
            transition: transform 200ms var(--ease-expo), box-shadow 200ms var(--ease-expo);
        }
        .ca-promo-bar:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px -10px rgba(2, 132, 199, 0.35);
        }

        /* Scroll-Triggered Stagger Reveal Motion */
        .ca-reveal {
            opacity: 1;
            transform: none;
            transition: opacity 0.72s var(--ease-expo), transform 0.72s var(--ease-expo);
        }
        .js-motion .ca-reveal {
            opacity: 0;
            transform: translateY(22px);
        }
        .js-motion .ca-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .ca-delay-1 { transition-delay: 0.06s; }
        .ca-delay-2 { transition-delay: 0.12s; }
        .ca-delay-3 { transition-delay: 0.18s; }
        .ca-delay-4 { transition-delay: 0.24s; }

        @media (prefers-reduced-motion: reduce) {
            .ca-hero-slide, .ca-3d-stage, .ca-hero-orb-svg { animation: none; }
            .ca-hero-slide.s1 { opacity: 0.35; }
            .js-motion .ca-reveal { opacity: 1; transform: none; transition: none; }
        }

        /* Mobile Sticky Bottom Quick CTA */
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
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border: 1px solid var(--sky-border);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        }
        @media (min-width: 641px) {
            .ca-mobile-sticky { display: none; }
        }
    </style>

    {{-- 1. HERO SECTION --}}
    <section class="ca-hero" aria-label="Beranda Cindy Advertising">
        <div class="ca-hero-bg" aria-hidden="true">
            <div class="ca-hero-slide s1" style="background-image: url('{{ asset('images/landing/hero-1.jpg') }}');"></div>
            <div class="ca-hero-slide s2" style="background-image: url('{{ asset('images/landing/hero-2.jpg') }}');"></div>
            <div class="ca-hero-slide s3" style="background-image: url('{{ asset('images/landing/hero-3.jpg') }}');"></div>
            <div class="ca-hero-slide s4" style="background-image: url('{{ asset('images/landing/hero-4.jpg') }}');"></div>
        </div>
        <div class="ca-hero-scrim" aria-hidden="true"></div>

        {{-- Decorative Orbital Rings & Wave Graphic --}}
        <svg class="ca-hero-orb-svg" viewBox="0 0 400 400" fill="none" aria-hidden="true">
            <circle cx="200" cy="200" r="185" stroke="#0284c7" stroke-width="1" stroke-dasharray="6 8" />
            <circle cx="200" cy="200" r="135" stroke="#38bdf8" stroke-width="1" />
            <circle cx="200" cy="200" r="85" stroke="#0284c7" stroke-width="0.75" stroke-dasharray="3 6" />
        </svg>
        <svg class="ca-hero-wave-svg" viewBox="0 0 500 180" fill="none" aria-hidden="true">
            <path d="M0 120C90 70 160 165 260 110C350 60 415 140 500 90" stroke="#0284c7" stroke-width="1.2" stroke-dasharray="5 6" />
            <path d="M0 150C110 100 190 175 290 135C380 95 430 155 500 115" stroke="#38bdf8" stroke-width="1" />
        </svg>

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
                <h1 class="ca-hero-title">
                    Cetak Kemasan <span class="ca-hero-italic">Custom</span> &amp; Sablon DTF untuk <span class="ca-brush-mark">Brand Anda</span>
                </h1>

                <div style="margin-top: 8px;">
                    <span class="ca-brush-script">Tampil lebih profesional di setiap gelas, kemasan, dan kaos</span>
                </div>

                <p class="ca-hero-sub">
                    {{ $shop->shop_name }} melayani jasa sablon gelas cup, plastik kemasan, sablon DTF kaos, dan stiker label custom di Sidoarjo. Pesan langsung secara online tanpa perlu mendaftar akun, cek pratinjau desain sebelum naik cetak, dan pantau progres pesanan Anda hingga siap diambil.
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
                        <span>Tanya via WhatsApp</span>
                    </a>
                </div>

                <div class="ca-micro-trust">
                    <span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                        Bisa Pesan Satuan &amp; Partai Besar
                    </span>
                    <span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                        Preview Desain Disetujui Sebelum Cetak
                    </span>
                </div>
            </div>

            {{-- Right 3D Studio Product Render --}}
            <div class="ca-3d-stage">
                <img
                    src="{{ asset('images/landing/hero-3d-packaging.jpg') }}"
                    alt="Ilustrasi 3D produk kemasan custom {{ $shop->shop_name }}: gelas cup, kemasan plastik, kaos DTF, dan stiker"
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
                    <span>Lihat Hasil Cetak Kami</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                </a>
                <div style="font-size: 11.5px; color: var(--text-muted);">Portofolio produksi nyata {{ $shop->shop_name }}</div>
            </div>
        </div>
    </section>

    {{-- CUSTOMER VALUE STRIP --}}
    <div class="ca-trust-strip ca-reveal">
        <span style="font-size: 13px; font-weight: 600; color: var(--text);">Melayani pelaku usaha minuman, kuliner UMKM, toko retail, hingga komunitas di Sidoarjo dan sekitarnya</span>
        <div class="ca-trust-pill-row">
            <span class="ca-trust-chip">Tinta Pekat &amp; Tahan Embun</span>
            <span class="ca-trust-chip">ACC Desain Sebelum Cetak</span>
            <span class="ca-trust-chip">Harga &amp; DP Transparan</span>
            <span class="ca-trust-chip">Ambil di Lokasi atau Ekspedisi</span>
        </div>
    </div>

    {{-- 2. ROYAL COBALT SHOWCASE + CEK STATUS PESANAN --}}
    <section class="ca-cobalt-band ca-reveal" id="lacak-pesanan" aria-label="Cek Status Pesanan Anda">
        <div class="ca-cobalt-head">
            <h2 class="ca-cobalt-title">Sudah Memesan? Pantau Status Pesanan <span class="font-italic-display" style="color:#7dd3fc;">Anda</span> di Sini</h2>
            <p class="ca-cobalt-sub">
                Cek tahap pengerjaan, setujui mockup desain, atau lihat sisa pembayaran Anda cukup menggunakan kode pesanan dan 4 digit terakhir nomor WhatsApp.
            </p>
        </div>

        <div class="ca-showcase-grid">
            {{-- Left Light Floating Card --}}
            <div class="ca-glass-light ca-reveal ca-delay-1">
                <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px; margin-bottom:10px;">
                    <span class="tag tag-info">Transparansi Proses</span>
                </div>
                <div style="font-size:21px; font-weight:700; color:#0f172a; line-height:1.25;">Dari Desain hingga Siap Ambil</div>
                <p style="margin:8px 0 14px; font-size:13px; color:#475569; line-height:1.6;">
                    Anda tidak perlu repot menanyakan progres berkali-kali. Setiap tahap mulai dari pengecekan desain, antrean produksi, hingga pesanan selesai tercatat jelas.
                </p>
                <a href="{{ route('public.order') }}" class="btn btn-outline btn-sm btn-pill">
                    Buat Pesanan Baru &rarr;
                </a>
            </div>

            {{-- Center Tall Preview Card --}}
            <div class="ca-glass-light ca-reveal ca-delay-2" style="display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <div style="font-size:11.5px; color:#64748b; text-transform:uppercase; letter-spacing:0.06em; margin-bottom:4px;">Jaminan Kesesuaian Desain</div>
                    <div style="font-size:16px; font-weight:700; color:#0f172a; margin-bottom:10px;">Setujui Mockup Sebelum Masuk Mesin Cetak</div>
                </div>
                <img
                    src="{{ asset('images/landing/hero-2.jpg') }}"
                    alt="Contoh hasil cetak paper cup {{ $shop->shop_name }}"
                    style="width:100%; height:155px; object-fit:cover; border-radius:12px; margin-bottom:10px;"
                >
                <div class="ca-note-strip">
                    <span>Desain hanya diproses setelah Anda menyetujui tampilan mockup akhir.</span>
                </div>
            </div>

            {{-- Right Frosted Dark-Glass Order Lookup Form --}}
            <div class="ca-glass-dark ca-reveal ca-delay-3">
                <div class="ca-lookup-header">
                    <span style="font-size:16px; font-weight:700;">Cek Status Pesanan</span>
                </div>

                @if ($lookupError)
                    <div class="alert alert-danger" style="margin-bottom:10px; font-size:12.5px;">
                        {{ $lookupError }}
                    </div>
                @endif

                <form wire:submit="trackOrder" style="display:flex; flex-direction:column; gap:10px;">
                    <div>
                        <label for="lookup-code" style="display:block; font-size:12px; color:#cbd5e1; margin-bottom:4px;">Kode Pesanan / Link Nota</label>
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
                            placeholder="Contoh: 7890 (opsional)"
                            autocomplete="off"
                        >
                        @error('phone_last4') <span style="display:block; margin-top:4px; font-size:11.5px; color:#fca5a5;">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-pill" style="margin-top:4px;" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="trackOrder">Cek Pesanan Sekarang</span>
                        <span wire:loading wire:target="trackOrder">Memeriksa pesanan...</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- 3. BENTO GRID: 4 PRODUK CETAK + 4 ALASAN MEMILIH KAMI --}}
    <section id="sec-layanan" aria-labelledby="heading-layanan">
        <div class="ca-sec-center ca-reveal">
            <h2 id="heading-layanan" class="ca-sec-h2">Pilihan Layanan Cetak untuk <span class="ca-hero-italic">Usaha Anda</span></h2>
            <p class="ca-sec-p">Pilih kategori produk di bawah ini untuk langsung mengisi ukuran, bahan, dan jumlah pesanan yang Anda butuhkan.</p>
        </div>

        <div class="ca-bento-grid">
            @foreach ($services as $idx => $svc)
                <a href="{{ route('public.order', ['category' => $svc['code']]) }}" class="ca-bento-card ca-reveal ca-delay-{{ ($idx % 4) + 1 }} {{ $svc['featured'] ? 'featured' : '' }}">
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
                            <span style="font-size:11px; font-weight:600; padding:3px 10px; border-radius:999px; white-space:nowrap; {{ $svc['featured'] ? 'background:rgba(255,255,255,0.2); color:#fff;' : 'background:#f0f9ff; color:#0369a1;' }}">
                                {{ $svc['tag'] }}
                            </span>
                        </div>
                        <h3 class="ca-bento-title">{{ $svc['title'] }}</h3>
                        <p class="ca-bento-desc">{{ $svc['subtitle'] }}</p>
                    </div>

                    <div class="ca-bento-link">
                        <span>Pesan Produk Ini</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                    </div>
                </a>
            @endforeach

            @foreach ($advantages as $idx => $adv)
                <div class="ca-bento-card ca-reveal ca-delay-{{ ($idx % 4) + 1 }}">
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

    {{-- 4. 3-STEP CARA PESAN UNTUK PELANGGAN --}}
    <section id="sec-alur" aria-labelledby="heading-alur">
        <div class="ca-sec-center ca-reveal">
            <h2 id="heading-alur" class="ca-sec-h2">Cara Pesan Cetak <span class="ca-hero-italic">Custom</span> di {{ $shop->shop_name }}</h2>
            <p class="ca-sec-p">Tiga langkah ringkas dari pengajuan ide hingga pesanan Anda selesai diproduksi.</p>
        </div>

        <div class="ca-journey-grid">
            <div class="ca-j-card ca-reveal ca-delay-1">
                <h3 style="margin:0 0 8px; font-size:17px; font-weight:700;">1. Pilih Produk &amp; Kirim Desain</h3>
                <p style="margin:0; font-size:13.5px; color:var(--text-secondary); line-height:1.65;">
                    Tentukan jenis produk, ukuran, serta jumlah pesanan pada formulir online, lalu unggah file logo atau desain Anda tanpa perlu mendaftar akun.
                </p>
            </div>

            <div class="ca-j-card elevated ca-reveal ca-delay-2">
                <img src="{{ asset('images/landing/hero-3d-packaging.jpg') }}" alt="" class="ca-j-orb" aria-hidden="true">
                <h3 style="margin:0 0 8px; font-size:19px; font-weight:700;">2. Konfirmasi Harga &amp; ACC Mockup</h3>
                <p style="margin:0 0 18px; font-size:13.5px; color:#e0f2fe; line-height:1.65;">
                    Tim {{ $shop->shop_name }} mengonfirmasi rincian harga dan menyiapkan mockup digital untuk Anda tinjau. Jika sudah pas, cukup klik setuju dari tautan pesanan Anda.
                </p>
                <a href="{{ route('public.order') }}" style="display:inline-flex; align-items:center; gap:6px; font-size:13.5px; font-weight:600; color:#ffffff;">
                    <span>Isi Formulir Pesanan</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                </a>
            </div>

            <div class="ca-j-card ca-reveal ca-delay-3">
                <h3 style="margin:0 0 8px; font-size:17px; font-weight:700;">3. Proses Cetak &amp; Pengambilan</h3>
                <p style="margin:0; font-size:13.5px; color:var(--text-secondary); line-height:1.65;">
                    Setelah DP masuk dan mockup disetujui, pesanan langsung kami produksi. Anda akan menerima kabar beserta rincian pelunasan saat barang siap diambil atau dikirim.
                </p>
            </div>
        </div>
    </section>

    {{-- 5. GALERI HASIL PRODUKSI NYATA --}}
    <section id="sec-galeri" aria-labelledby="heading-galeri">
        <div class="ca-sec-head ca-reveal" style="display:flex; flex-wrap:wrap; align-items:flex-end; justify-content:space-between; gap:12px; margin-bottom:18px;">
            <div>
                <h2 id="heading-galeri" class="ca-sec-h2">Hasil Cetak <span class="ca-hero-italic">Nyata</span> dari Pelanggan Kami</h2>
                <p class="ca-sec-p">Dokumentasi sablon gelas cup, paper cup, dan kemasan yang telah kami kerjakan untuk berbagai usaha.</p>
            </div>
            <a href="{{ route('public.order') }}" class="btn btn-dark btn-sm btn-pill">Pesan Desain Anda &rarr;</a>
        </div>

        <div class="ca-gallery-grid">
            @foreach ($galleryItems as $idx => $gal)
                <div class="ca-gal-card ca-reveal ca-delay-{{ ($idx % 4) + 1 }}">
                    <div class="ca-gal-frame">
                        <img src="{{ $gal['image'] }}" alt="{{ $gal['title'] }}" loading="lazy">
                    </div>
                    <div class="ca-gal-meta">
                        <div style="min-width:0;">
                            <div style="font-size:13.5px; font-weight:700; color:var(--text);">{{ $gal['title'] }}</div>
                            <div style="font-size:11.5px; color:var(--text-muted);">{{ $gal['caption'] }}</div>
                        </div>
                        <span class="ca-gal-rate">&#9733; {{ $gal['rating'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 6. EDITORIAL PROMO SPLIT & LOKASI GERAI --}}
    <section class="ca-editorial ca-reveal" aria-label="Konsultasi dan Lokasi Gerai">
        <img src="{{ asset('images/landing/hero-1.jpg') }}" alt="Hasil cup sablon {{ $shop->shop_name }}" class="ca-editorial-img" loading="lazy">
        <div>
            <h2 style="margin:0; font-size:clamp(22px, 2.4vw, 32px); line-height:1.18; font-weight:700; letter-spacing:-0.02em; color:var(--text);">
                Siap Membuat Kemasan Brand Anda Tampil Lebih <span class="ca-hero-italic">Menonjol</span>?
            </h2>
            <p style="margin:10px 0 0; font-size:14px; color:var(--text-secondary); line-height:1.65;">
                Melayani pemesanan satuan maupun partai besar setiap hari kerja (Senin–Sabtu, 08.00–17.00 WIB). Konsultasikan kebutuhan cetak via WhatsApp <span class="mono">+{{ $shopWa }}</span> atau kunjungi langsung gerai {{ $shop->shop_name }} di {{ $shop->address }}.
            </p>

            <a href="{{ route('public.order') }}" class="ca-promo-bar">
                <span>Ajukan Pesanan Custom Sekarang</span>
                <span>&rarr;</span>
            </a>

            <div style="display:flex; flex-wrap:wrap; gap:10px; margin-top:14px;">
                @if (! empty($shop->maps_url))
                    <a href="{{ $shop->maps_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm btn-pill">
                        Lihat Rute di Google Maps
                    </a>
                @endif
                <a href="{{ $waConsultUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-dark btn-sm btn-pill">
                    Chat WhatsApp Sekarang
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

    {{-- GSAP + ScrollTrigger Motion Engine (Landing Page Only, Paired with Global Lenis) --}}
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js" defer></script>
    <script>
        (function () {
            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            let gsapCtx = null;

            const initFallbackObserver = () => {
                if (!('IntersectionObserver' in window)) {
                    return;
                }
                document.documentElement.classList.add('js-motion');
                const els = document.querySelectorAll('.ca-reveal:not(.is-visible)');
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { rootMargin: '0px 0px -60px 0px', threshold: 0.08 });
                els.forEach((el) => observer.observe(el));
            };

            const initLandingGsap = () => {
                if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
                    initFallbackObserver();
                    return;
                }

                window.gsap.registerPlugin(window.ScrollTrigger);
                document.documentElement.classList.remove('js-motion');
                document.querySelectorAll('.ca-reveal').forEach((el) => el.classList.add('is-visible'));

                if (window.__caLenis && !window.__caLenisGsapTickerBound) {
                    window.__caLenisGsapTickerBound = true;
                    window.__caLenis.on('scroll', window.ScrollTrigger.update);
                    window.gsap.ticker.add((time) => {
                        window.__caLenis.raf(time * 1000);
                    });
                    window.gsap.ticker.lagSmoothing(0);
                }

                if (gsapCtx) {
                    gsapCtx.revert();
                }

                gsapCtx = window.gsap.context(() => {
                    const heroTl = window.gsap.timeline({ defaults: { ease: 'power3.out', duration: 0.72 } });
                    heroTl
                        .from('.ca-hero-title', { y: 24, opacity: 0, clearProps: 'transform,opacity' })
                        .from('.ca-brush-script', { y: 16, opacity: 0, clearProps: 'transform,opacity' }, '-=0.48')
                        .from('.ca-hero-sub', { y: 16, opacity: 0, clearProps: 'transform,opacity' }, '-=0.48')
                        .from('.ca-hero-cta > *', { y: 14, opacity: 0, stagger: 0.08, clearProps: 'transform,opacity' }, '-=0.45')
                        .from('.ca-micro-trust span', { y: 10, opacity: 0, stagger: 0.08, clearProps: 'transform,opacity' }, '-=0.4')
                        .from('.ca-3d-stage', { y: 26, scale: 0.96, opacity: 0, duration: 0.85, clearProps: 'transform,opacity' }, 0.12)
                        .from('.ca-hero-notch', { y: 18, opacity: 0, duration: 0.65, clearProps: 'transform,opacity' }, '-=0.5');

                    // Subtle ScrollTrigger parallax depth on studio visual frames
                    window.gsap.to('.ca-3d-img', {
                        yPercent: -6,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: '.ca-hero',
                            start: 'top top',
                            end: 'bottom top',
                            scrub: 0.6,
                        },
                    });

                    window.gsap.to('.ca-editorial-img', {
                        yPercent: -5,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: '.ca-editorial',
                            start: 'top bottom',
                            end: 'bottom top',
                            scrub: 0.6,
                        },
                    });

                    // Staggered ScrollTrigger reveals across landing bands
                    ['.ca-bento-grid .ca-bento-card', '.ca-journey-grid .ca-j-card', '.ca-gallery-grid .ca-gal-card', '.ca-showcase-grid > div'].forEach((selector) => {
                        const items = window.gsap.utils.toArray(selector);
                        if (items.length === 0) {
                            return;
                        }
                        window.gsap.from(items, {
                            y: 24,
                            opacity: 0,
                            duration: 0.65,
                            stagger: 0.08,
                            ease: 'power3.out',
                            clearProps: 'transform,opacity',
                            scrollTrigger: {
                                trigger: items[0].parentElement,
                                start: 'top 84%',
                                once: true,
                            },
                        });
                    });
                });
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initLandingGsap, { once: true });
            } else {
                initLandingGsap();
            }
            window.addEventListener('load', () => {
                if (!gsapCtx) {
                    initLandingGsap();
                } else if (window.ScrollTrigger) {
                    window.ScrollTrigger.refresh();
                }
            }, { once: true });
            document.addEventListener('livewire:navigated', initLandingGsap);
        })();
    </script>
</div>
