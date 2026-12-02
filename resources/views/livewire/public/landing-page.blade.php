<div>
    <style>
        /* =========================================================
           HERO SECTION: Asymmetric Split + Stock Product Frame
           ========================================================= */
        .us-hero {
            padding: 32px 0 40px;
        }
        @media (min-width: 960px) {
            .us-hero {
                padding: 56px 0 56px;
            }
        }
        .us-hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
            align-items: center;
        }
        @media (min-width: 960px) {
            .us-hero-grid {
                grid-template-columns: minmax(0, 1.04fr) minmax(0, 0.96fr);
                gap: 48px;
            }
        }
        .us-hero-title {
            margin: 0;
            font-size: clamp(36px, 4vw, 56px);
            line-height: 1.06;
            font-weight: 500;
            letter-spacing: -0.025em;
            color: var(--text);
        }
        .us-hero-accent {
            color: var(--accent);
        }
        .us-hero-sub {
            margin: 20px 0 28px;
            max-width: 34rem;
            font-size: clamp(16px, 1.4vw, 18px);
            line-height: 1.6;
            font-weight: 400;
            color: var(--text-secondary);
        }
        .us-hero-cta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }
        .us-hero-specs {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 24px;
            padding-top: 20px;
            border-top: 1px solid var(--hairline);
            font-size: 13px;
            color: var(--text-secondary);
        }
        .us-spec-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .us-spec-item svg {
            color: var(--accent);
            flex-shrink: 0;
        }

        /* Print Registration Crop Frame (Signature Detail matching /track) */
        .us-plate {
            position: relative;
            background: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 16px;
            padding: 12px;
            box-shadow: 0 8px 24px rgba(23, 22, 20, 0.06);
        }
        .us-crop {
            position: absolute;
            width: 8px;
            height: 8px;
            border-color: rgba(23, 22, 20, 0.34);
            border-style: solid;
            pointer-events: none;
            z-index: 2;
        }
        .us-crop.tl { top: 4px; left: 4px; border-width: 1px 0 0 1px; }
        .us-crop.tr { top: 4px; right: 4px; border-width: 1px 1px 0 0; }
        .us-crop.bl { bottom: 4px; left: 4px; border-width: 0 0 1px 1px; }
        .us-crop.br { bottom: 4px; right: 4px; border-width: 0 1px 1px 0; }

        .us-plate-img {
            display: block;
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-radius: 8px;
            background: var(--bg);
        }
        .us-plate-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 12px 4px 4px;
            font-size: 12px;
            color: var(--text-muted);
        }
        .us-plate-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-weight: 500;
            color: var(--text);
            transition: color 140ms var(--ease);
        }
        .us-plate-link:hover { color: var(--accent); }

        /* Horizontal Capability Ledger (Replaces chip clutter) */
        .us-ledger {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
            padding: 20px 0;
            margin-bottom: 48px;
            border-top: 1px solid var(--hairline);
            border-bottom: 1px solid var(--hairline);
        }
        @media (min-width: 640px) {
            .us-ledger { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (min-width: 960px) {
            .us-ledger { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 24px; }
        }
        .us-ledger-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .us-ledger-num {
            font-family: var(--font-mono);
            font-size: 12px;
            font-variant-numeric: tabular-nums;
            color: var(--text-muted);
            padding-top: 2px;
            flex-shrink: 0;
        }
        .us-ledger-title {
            font-size: 14px;
            font-weight: 500;
            color: var(--text);
            line-height: 1.35;
        }
        .us-ledger-sub {
            margin-top: 4px;
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.45;
        }

        /* =========================================================
           CARBON INK CONSOLE: DIGITAL PROOF + CEK STATUS PESANAN
           ========================================================= */
        .us-carbon {
            background: #171614;
            color: #f2eee6;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 64px;
        }
        @media (min-width: 768px) {
            .us-carbon { padding: 40px; }
        }
        .us-carbon-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: stretch;
        }
        @media (min-width: 960px) {
            .us-carbon-grid {
                grid-template-columns: minmax(0, 1.12fr) minmax(0, 0.88fr);
                gap: 32px;
                align-items: center;
            }
        }
        .us-carbon-title {
            margin: 0;
            font-size: clamp(24px, 2.8vw, 34px);
            line-height: 1.15;
            font-weight: 500;
            letter-spacing: -0.02em;
            color: #f2eee6;
        }
        .us-carbon-sub {
            margin: 12px 0 24px;
            max-width: 34rem;
            font-size: 14px;
            line-height: 1.6;
            color: #b5afa4;
        }
        .us-proof-specimen {
            position: relative;
            background: #201e1b;
            border: 1px solid rgba(242, 238, 230, 0.10);
            border-radius: 12px;
            padding: 16px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
            align-items: center;
        }
        @media (min-width: 600px) {
            .us-proof-specimen { grid-template-columns: 180px minmax(0, 1fr); }
        }
        .us-proof-specimen .us-crop {
            border-color: rgba(242, 238, 230, 0.28);
        }
        .us-proof-thumb {
            display: block;
            width: 100%;
            height: 132px;
            object-fit: cover;
            border-radius: 8px;
        }
        .us-proof-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            padding: 6px 0;
            border-bottom: 1px solid rgba(242, 238, 230, 0.08);
            font-size: 13px;
        }
        .us-proof-row:last-of-type { border-bottom: none; }
        .us-proof-key { color: #8b857b; }
        .us-proof-val { color: #f2eee6; font-weight: 500; text-align: right; }

        .us-lookup-card {
            background: #201e1b;
            border: 1px solid rgba(242, 238, 230, 0.12);
            border-radius: 12px;
            padding: 24px;
        }
        .us-lookup-title {
            margin: 0 0 4px;
            font-size: 18px;
            font-weight: 500;
            color: #f2eee6;
        }
        .us-lookup-desc {
            margin: 0 0 20px;
            font-size: 13px;
            color: #b5afa4;
        }
        .us-dark-label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: #b5afa4;
            margin-bottom: 8px;
        }
        .us-dark-input {
            width: 100%;
            height: 44px;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid rgba(242, 238, 230, 0.16);
            background: #171614;
            color: #f2eee6;
            font-size: 14px;
            font-family: var(--font-mono);
            transition: border-color 140ms var(--ease);
        }
        .us-dark-input::placeholder { color: #726d64; }
        .us-dark-input:focus {
            outline: none;
            border-color: #f2eee6;
        }
        .us-dark-btn {
            width: 100%;
            height: 44px;
            margin-top: 8px;
            padding: 0 16px;
            border: none;
            border-radius: 8px;
            background: #f2eee6;
            color: #171614;
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 140ms var(--ease), transform 140ms var(--ease);
        }
        .us-dark-btn:hover:not(:disabled) { background: #ffffff; }
        .us-dark-btn:active:not(:disabled) { transform: scale(0.98); }
        .us-dark-btn:disabled { opacity: 0.6; cursor: not-allowed; }

        /* =========================================================
           SECTION HEADINGS (Left-Aligned Editorial Hierarchy)
           ========================================================= */
        .us-sec-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }
        .us-sec-title {
            margin: 0;
            font-size: clamp(24px, 2.6vw, 32px);
            line-height: 1.15;
            font-weight: 500;
            letter-spacing: -0.02em;
            color: var(--text);
        }
        .us-sec-sub {
            margin: 8px 0 0;
            max-width: 36rem;
            font-size: 14px;
            color: var(--text-secondary);
        }

        /* =========================================================
           4 PRODUK CETAK + 4 STANDAR LAYANAN (Varied Proportions)
           ========================================================= */
        .us-services-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
            margin-bottom: 32px;
        }
        @media (min-width: 640px) {
            .us-services-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (min-width: 980px) {
            .us-services-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
        .us-svc-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 12px;
            padding: 20px;
            transition: border-color 140ms var(--ease), background-color 140ms var(--ease);
        }
        .us-svc-card:hover {
            border-color: var(--border-control);
            background: #fdfcfa;
        }
        .us-svc-card.featured {
            border-color: var(--sky-border);
            box-shadow: inset 0 2px 0 var(--accent);
        }
        .us-svc-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 16px;
        }
        .us-icon-box {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--raised);
            color: var(--text-secondary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .us-svc-card.featured .us-icon-box {
            background: var(--sky-soft);
            color: var(--accent);
        }
        .us-svc-tag {
            font-family: var(--font-mono);
            font-size: 12px;
            color: var(--text-muted);
        }
        .us-svc-card.featured .us-svc-tag {
            color: var(--accent-ink);
            font-weight: 500;
        }
        .us-svc-title {
            margin: 0;
            font-size: 16px;
            font-weight: 500;
            color: var(--text);
            line-height: 1.3;
        }
        .us-svc-desc {
            margin: 8px 0 16px;
            font-size: 13px;
            line-height: 1.55;
            color: var(--text-secondary);
        }
        .us-svc-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 500;
            color: var(--accent-ink);
        }

        /* Editorial 4-column standards ledger below product cards */
        .us-standards {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            padding: 24px 0 0;
            margin-bottom: 64px;
            border-top: 1px solid var(--hairline);
        }
        @media (min-width: 640px) {
            .us-standards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (min-width: 980px) {
            .us-standards { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 24px; }
        }
        .us-std-row {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .us-std-head {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text);
            font-size: 14px;
            font-weight: 500;
        }
        .us-std-head svg {
            color: var(--text-secondary);
            flex-shrink: 0;
        }
        .us-std-desc {
            margin: 0;
            font-size: 13px;
            line-height: 1.55;
            color: var(--text-secondary);
        }

        /* =========================================================
           CARA PESAN (3-Step Clean Sheet)
           ========================================================= */
        .us-steps-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
            margin-bottom: 64px;
        }
        @media (min-width: 840px) {
            .us-steps-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        .us-step-card {
            background: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 12px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 16px;
        }
        .us-step-card.active-step {
            background: var(--sky-soft);
            border-color: var(--sky-border);
        }
        .us-step-num {
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 500;
            color: var(--accent-ink);
            margin-bottom: 8px;
        }
        .us-step-title {
            margin: 0 0 8px;
            font-size: 16px;
            font-weight: 500;
            color: var(--text);
        }
        .us-step-desc {
            margin: 0;
            font-size: 13px;
            line-height: 1.6;
            color: var(--text-secondary);
        }

        /* =========================================================
           GALERI HASIL PRODUKSI NYATA (Nested Radius: 16px card, 8px pad -> 8px img)
           ========================================================= */
        .us-gallery-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
            margin-bottom: 64px;
        }
        @media (min-width: 520px) {
            .us-gallery-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (min-width: 960px) {
            .us-gallery-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
        .us-gal-card {
            background: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 16px;
            padding: 8px;
            transition: border-color 140ms var(--ease);
        }
        .us-gal-card:hover { border-color: var(--border-control); }
        .us-gal-frame {
            overflow: hidden;
            border-radius: 8px;
            aspect-ratio: 6 / 7;
            background: var(--bg);
            margin-bottom: 12px;
        }
        .us-gal-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .us-gal-meta {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            padding: 0 4px 8px;
        }
        .us-gal-title {
            font-size: 14px;
            font-weight: 500;
            color: var(--text);
            line-height: 1.3;
        }
        .us-gal-cap {
            margin-top: 4px;
            font-size: 12px;
            color: var(--text-secondary);
            line-height: 1.4;
        }
        .us-gal-spec {
            font-family: var(--font-mono);
            font-size: 11px;
            font-variant-numeric: tabular-nums;
            color: var(--text-muted);
            background: var(--raised);
            padding: 4px 8px;
            border-radius: 6px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* =========================================================
           LOKASI GERAI & KONSULTASI
           ========================================================= */
        .us-location-card {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: center;
            background: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 16px;
        }
        @media (min-width: 840px) {
            .us-location-card {
                grid-template-columns: 360px minmax(0, 1fr);
                gap: 32px;
                padding: 20px;
            }
        }
        .us-location-img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-radius: 8px;
            display: block;
            background: var(--bg);
        }
        .us-location-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 20px;
            margin-bottom: 12px;
            font-size: 13px;
            color: var(--accent-ink);
        }
        .us-location-title {
            margin: 0;
            font-size: clamp(22px, 2.4vw, 28px);
            line-height: 1.2;
            font-weight: 500;
            letter-spacing: -0.02em;
            color: var(--text);
        }
        .us-location-desc {
            margin: 12px 0 20px;
            max-width: 40rem;
            font-size: 14px;
            line-height: 1.6;
            color: var(--text-secondary);
        }
        .us-location-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        /* Single Subtle Entrance Motion (No Looping Animations) */
        .ca-reveal {
            opacity: 1;
            transform: none;
            transition: opacity 360ms var(--ease), transform 360ms var(--ease);
        }
        .js-motion .ca-reveal {
            opacity: 0;
            transform: translateY(8px);
        }
        .js-motion .ca-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .ca-delay-1 { transition-delay: 40ms; }
        .ca-delay-2 { transition-delay: 80ms; }
        .ca-delay-3 { transition-delay: 120ms; }
        .ca-delay-4 { transition-delay: 160ms; }

        @media (prefers-reduced-motion: reduce) {
            .js-motion .ca-reveal { opacity: 1; transform: none; transition: none; }
        }

        /* Mobile Sticky Bottom Quick Bar */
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
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border: 1px solid var(--hairline);
            box-shadow: 0 8px 24px rgba(23, 22, 20, 0.12);
        }
        @media (min-width: 641px) {
            .ca-mobile-sticky { display: none; }
        }
    </style>

    {{-- 1. HERO SECTION --}}
    <section class="us-hero" aria-label="Beranda {{ $shop->shop_name }}">
        <div class="us-hero-grid">
            <div>
                <h1 class="us-hero-title">
                    Cetak kemasan custom dan sablon DTF untuk <span class="us-hero-accent">brand Anda</span>
                </h1>

                <p class="us-hero-sub">
                    {{ $shop->shop_name }} mengerjakan sablon gelas cup, plastik kemasan, sablon DTF kaos, dan stiker label di Sidoarjo. Anda bisa pesan langsung tanpa daftar akun, meninjau mockup sebelum naik cetak, dan memantau status pesanan hingga siap diambil.
                </p>

                <div class="us-hero-cta">
                    <a href="{{ route('public.order') }}" class="btn btn-primary btn-lg">
                        <span>Pesan Sekarang</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 5l7 7-7 7" />
                        </svg>
                    </a>
                    <a href="{{ $waConsultUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-lg">
                        <span>Tanya via WhatsApp</span>
                    </a>
                </div>

                <div class="us-hero-specs">
                    <span class="us-spec-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                        <span>Bisa pesan satuan dan partai besar</span>
                    </span>
                    <span class="us-spec-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                        <span>Acc mockup disetujui sebelum cetak</span>
                    </span>
                </div>
            </div>

            <div class="us-plate">
                <span class="us-crop tl" aria-hidden="true"></span>
                <span class="us-crop tr" aria-hidden="true"></span>
                <span class="us-crop bl" aria-hidden="true"></span>
                <span class="us-crop br" aria-hidden="true"></span>
                <img
                    src="{{ asset('images/landing/hero-3d-packaging.jpg') }}"
                    alt="Sampel kemasan custom {{ $shop->shop_name }}: gelas cup sablon, plastik kemasan, kaos DTF, dan stiker"
                    class="us-plate-img"
                >
                <div class="us-plate-foot">
                    <span class="mono">01 / Cup, Plastik, DTF, Stiker</span>
                    <a href="#sec-galeri" class="us-plate-link">
                        <span>Lihat hasil cetak</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- CAPABILITY LEDGER --}}
    <div class="us-ledger ca-reveal">
        <div class="us-ledger-item">
            <span class="us-ledger-num">01</span>
            <div>
                <div class="us-ledger-title">Tinta pekat tahan embun</div>
                <div class="us-ledger-sub">Sablon tajam dan melekat rapi untuk minuman dingin maupun panas</div>
            </div>
        </div>
        <div class="us-ledger-item">
            <span class="us-ledger-num">02</span>
            <div>
                <div class="us-ledger-title">Mockup dicek sebelum cetak</div>
                <div class="us-ledger-sub">Posisi logo dan ukuran disetujui bersama sebelum naik mesin</div>
            </div>
        </div>
        <div class="us-ledger-item">
            <span class="us-ledger-num">03</span>
            <div>
                <div class="us-ledger-title">Harga dan DP transparan</div>
                <div class="us-ledger-sub">Rincian total biaya serta sisa tagihan tersaji jelas di nota</div>
            </div>
        </div>
        <div class="us-ledger-item">
            <span class="us-ledger-num">04</span>
            <div>
                <div class="us-ledger-title">Ambil di gerai atau ekspedisi</div>
                <div class="us-ledger-sub">Buka Senin–Sabtu, 08.00–17.00 WIB di Sidoarjo</div>
            </div>
        </div>
    </div>

    {{-- 2. CARBON INK SHOWCASE & CEK STATUS PESANAN --}}
    <section class="us-carbon ca-reveal" id="lacak-pesanan" aria-label="Cek Status Pesanan Anda">
        <div class="us-carbon-grid">
            <div>
                <h2 class="us-carbon-title">Sudah memesan? Pantau status pesanan Anda di sini</h2>
                <p class="us-carbon-sub">
                    Cek tahap pengerjaan, setujui mockup desain, atau lihat sisa pembayaran Anda cukup memakai kode pesanan dan 4 digit terakhir nomor WhatsApp.
                </p>

                <div class="us-proof-specimen">
                    <span class="us-crop tl" aria-hidden="true"></span>
                    <span class="us-crop tr" aria-hidden="true"></span>
                    <span class="us-crop bl" aria-hidden="true"></span>
                    <span class="us-crop br" aria-hidden="true"></span>

                    <img
                        src="{{ asset('images/landing/hero-2.jpg') }}"
                        alt="Contoh hasil cetak paper cup {{ $shop->shop_name }}"
                        class="us-proof-thumb"
                    >

                    <div>
                        <div class="us-proof-row">
                            <span class="us-proof-key">Alur pengerjaan</span>
                            <span class="us-proof-val">Desain hingga siap ambil</span>
                        </div>
                        <div class="us-proof-row">
                            <span class="us-proof-key">Persetujuan</span>
                            <span class="us-proof-val">ACC mockup oleh Anda</span>
                        </div>
                        <div class="us-proof-row">
                            <span class="us-proof-key">Pembayaran</span>
                            <span class="us-proof-val">DP dan sisa tercatat</span>
                        </div>
                        <div style="margin-top: 12px;">
                            <a href="{{ route('public.order') }}" style="display:inline-flex; align-items:center; gap:6px; font-size:13px; font-weight:500; color:#f2eee6; text-decoration:underline; text-underline-offset:4px;">
                                <span>Buat pesanan baru</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="us-lookup-card">
                <h3 class="us-lookup-title">Cek Status Pesanan</h3>
                <p class="us-lookup-desc">Masukkan kode nota atau tautan pelacakan Anda</p>

                @if ($lookupError)
                    <div class="alert alert-danger" style="margin-bottom:12px; font-size:13px;">
                        {{ $lookupError }}
                    </div>
                @endif

                <form wire:submit="trackOrder" style="display:flex; flex-direction:column; gap:12px;">
                    <div>
                        <label for="lookup-code" class="us-dark-label">Kode pesanan atau link nota</label>
                        <input
                            id="lookup-code"
                            type="text"
                            wire:model="order_code"
                            class="us-dark-input"
                            placeholder="ORD-2612-001"
                            autocomplete="off"
                        >
                        @error('order_code') <span style="display:block; margin-top:4px; font-size:12px; color:#fca5a5;">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="lookup-last4" class="us-dark-label">4 digit terakhir no. WhatsApp</label>
                        <input
                            id="lookup-last4"
                            type="text"
                            inputmode="numeric"
                            maxlength="4"
                            wire:model="phone_last4"
                            class="us-dark-input"
                            placeholder="7890 (opsional)"
                            autocomplete="off"
                        >
                        @error('phone_last4') <span style="display:block; margin-top:4px; font-size:12px; color:#fca5a5;">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="us-dark-btn" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="trackOrder">Cek Pesanan Sekarang</span>
                        <span wire:loading wire:target="trackOrder">Memeriksa pesanan...</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- 3. PILIHAN LAYANAN CETAK + STANDAR PENGERJAAN --}}
    <section id="sec-layanan" aria-labelledby="heading-layanan">
        <div class="us-sec-head ca-reveal">
            <div>
                <h2 id="heading-layanan" class="us-sec-title">Pilihan layanan cetak untuk usaha Anda</h2>
                <p class="us-sec-sub">Pilih kategori produk di bawah ini untuk langsung mengisi ukuran, bahan, dan jumlah pesanan yang Anda butuhkan</p>
            </div>
        </div>

        <div class="us-services-grid">
            @foreach ($services as $idx => $svc)
                <a href="{{ route('public.order', ['category' => $svc['code']]) }}" class="us-svc-card ca-reveal ca-delay-{{ ($idx % 4) + 1 }} {{ $svc['featured'] ? 'featured' : '' }}">
                    <div>
                        <div class="us-svc-top">
                            <span class="us-icon-box" aria-hidden="true">
                                @if ($svc['code'] === 'CUP')
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1.5 13h-9L6 7Z" /><path d="M5 7h14" /><path d="M9 7V4h6v3" /></svg>
                                @elseif ($svc['code'] === 'PLASTIK')
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l1 12H5L6 8Z" /><path d="M9 8V6a3 3 0 0 1 6 0v2" /></svg>
                                @elseif ($svc['code'] === 'DTF_BAJU')
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4 4 7l2 3 2-1v11h8V9l2 1 2-3-4-3-2 2h-4L8 4Z" /></svg>
                                @else
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v6l-6 7H7a3 3 0 0 1-3-3V7Z" /><path d="M14 20v-4a3 3 0 0 1 3-3h3" /></svg>
                                @endif
                            </span>
                            <span class="us-svc-tag">{{ $svc['tag'] }}</span>
                        </div>
                        <h3 class="us-svc-title">{{ $svc['title'] }}</h3>
                        <p class="us-svc-desc">{{ $svc['subtitle'] }}</p>
                    </div>

                    <div class="us-svc-link">
                        <span>Pesan produk ini</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="us-standards">
            @foreach ($advantages as $idx => $adv)
                <div class="us-std-row ca-reveal ca-delay-{{ ($idx % 4) + 1 }}">
                    <div class="us-std-head">
                        @if ($adv['icon'] === 'shield')
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" /></svg>
                        @elseif ($adv['icon'] === 'sparkles')
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4" /><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" /></svg>
                        @elseif ($adv['icon'] === 'receipt')
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4Z" /><path d="M8 7h8M8 11h8M8 15h5" /></svg>
                        @else
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" /></svg>
                        @endif
                        <span>{{ $adv['title'] }}</span>
                    </div>
                    <p class="us-std-desc">{{ $adv['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 4. CARA PESAN (3 LANGKAH) --}}
    <section id="sec-alur" aria-labelledby="heading-alur">
        <div class="us-sec-head ca-reveal">
            <div>
                <h2 id="heading-alur" class="us-sec-title">Cara pesan cetak custom di {{ $shop->shop_name }}</h2>
                <p class="us-sec-sub">Tiga langkah ringkas dari pengajuan desain hingga pesanan Anda selesai diproduksi</p>
            </div>
        </div>

        <div class="us-steps-grid">
            <div class="us-step-card ca-reveal ca-delay-1">
                <div>
                    <div class="us-step-num">01</div>
                    <h3 class="us-step-title">Pilih produk dan kirim desain</h3>
                    <p class="us-step-desc">
                        Tentukan jenis produk, ukuran, serta jumlah pesanan pada formulir online, lalu unggah file logo atau desain Anda tanpa perlu mendaftar akun.
                    </p>
                </div>
            </div>

            <div class="us-step-card active-step ca-reveal ca-delay-2">
                <div>
                    <div class="us-step-num">02</div>
                    <h3 class="us-step-title">Konfirmasi harga dan ACC mockup</h3>
                    <p class="us-step-desc">
                        Tim {{ $shop->shop_name }} mengonfirmasi rincian harga dan menyiapkan mockup digital untuk Anda tinjau. Jika sudah sesuai, cukup klik setuju dari tautan pesanan Anda.
                    </p>
                </div>
                <div>
                    <a href="{{ route('public.order') }}" style="display:inline-flex; align-items:center; gap:6px; font-size:13px; font-weight:500; color:var(--accent-ink);">
                        <span>Isi formulir pesanan</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                    </a>
                </div>
            </div>

            <div class="us-step-card ca-reveal ca-delay-3">
                <div>
                    <div class="us-step-num">03</div>
                    <h3 class="us-step-title">Proses cetak dan pengambilan</h3>
                    <p class="us-step-desc">
                        Setelah DP masuk dan mockup disetujui, pesanan langsung kami produksi. Anda akan menerima kabar beserta rincian pelunasan saat barang siap diambil atau dikirim.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. GALERI HASIL PRODUKSI NYATA --}}
    <section id="sec-galeri" aria-labelledby="heading-galeri">
        <div class="us-sec-head ca-reveal">
            <div>
                <h2 id="heading-galeri" class="us-sec-title">Hasil cetak nyata dari pelanggan kami</h2>
                <p class="us-sec-sub">Dokumentasi sablon gelas cup, paper cup, dan kemasan yang telah kami kerjakan untuk berbagai usaha</p>
            </div>
            <a href="{{ route('public.order') }}" class="btn btn-outline btn-sm">
                <span>Pesan desain Anda</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
            </a>
        </div>

        <div class="us-gallery-grid">
            @foreach ($galleryItems as $idx => $gal)
                <div class="us-gal-card ca-reveal ca-delay-{{ ($idx % 4) + 1 }}">
                    <div class="us-gal-frame">
                        <img src="{{ $gal['image'] }}" alt="{{ $gal['title'] }}" loading="lazy">
                    </div>
                    <div class="us-gal-meta">
                        <div style="min-width:0;">
                            <div class="us-gal-title">{{ $gal['title'] }}</div>
                            <div class="us-gal-cap">{{ $gal['caption'] }}</div>
                        </div>
                        <span class="us-gal-spec">{{ $gal['spec'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 6. LOKASI GERAI DAN KONSULTASI --}}
    <section class="us-location-card ca-reveal" aria-label="Konsultasi dan Lokasi Gerai">
        <img src="{{ asset('images/landing/hero-1.jpg') }}" alt="Hasil cup sablon {{ $shop->shop_name }}" class="us-location-img" loading="lazy">
        <div>
            <div class="us-location-meta">
                <span>{{ $shop->address }}</span>
                <span class="mono" style="color: var(--text-muted);">Senin–Sabtu, 08.00–17.00 WIB</span>
            </div>
            <h2 class="us-location-title">Siap membuat kemasan brand Anda tampil lebih menonjol</h2>
            <p class="us-location-desc">
                Melayani pemesanan satuan maupun partai besar setiap hari kerja (Senin–Sabtu, 08.00–17.00 WIB). Konsultasikan kebutuhan cetak via WhatsApp <span class="mono">+{{ $shopWa }}</span> atau kunjungi langsung gerai {{ $shop->shop_name }} di {{ $shop->address }}.
            </p>

            <div class="us-location-actions">
                <a href="{{ route('public.order') }}" class="btn btn-primary btn-lg">
                    <span>Ajukan Pesanan Custom</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                </a>
                <a href="{{ $waConsultUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-lg">
                    <span>Chat WhatsApp</span>
                </a>
                @if (! empty($shop->maps_url))
                    <a href="{{ $shop->maps_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-lg">
                        <span>Lihat Google Maps</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- MOBILE STICKY QUICK BAR --}}
    <div class="ca-mobile-sticky">
        <a href="{{ route('public.order') }}" class="btn btn-primary btn-sm">
            Pesan Sekarang
        </a>
        <a href="#lacak-pesanan" class="btn btn-outline btn-sm">
            Lacak
        </a>
    </div>

    {{-- Subtle Entrance Motion Script --}}
    <script>
        (function () {
            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }
            if (!('IntersectionObserver' in window)) {
                return;
            }
            document.documentElement.classList.add('js-motion');
            const initReveal = () => {
                const els = document.querySelectorAll('.ca-reveal:not(.is-visible)');
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { rootMargin: '0px 0px -48px 0px', threshold: 0.08 });
                els.forEach((el) => observer.observe(el));
            };
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initReveal, { once: true });
            } else {
                initReveal();
            }
            document.addEventListener('livewire:navigated', initReveal);
        })();
    </script>
</div>
