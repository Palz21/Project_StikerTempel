<div>
    <style>
        /* Hero with Multi-Photo Background Crossfade + Directional Sky-Glass Scrim */
        .ca-hero {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            border: 1px solid var(--sky-border);
            background: #e0f2fe;
            padding: 22px;
            margin-bottom: 28px;
            box-shadow: 0 12px 32px -12px rgba(2, 132, 199, 0.16);
        }
        @media (min-width: 640px) {
            .ca-hero { padding: 32px; }
        }
        .ca-hero-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            overflow: hidden;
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
            6%   { opacity: 0.72; transform: scale(1.02); }
            25%  { opacity: 0.72; transform: scale(1.06); }
            31%  { opacity: 0; transform: scale(1.08); }
            100% { opacity: 0; transform: scale(1.08); }
        }
        @media (prefers-reduced-motion: reduce) {
            .ca-hero-slide { animation: none; opacity: 0; transform: none; }
            .ca-hero-slide.s1 { opacity: 0.55; }
        }

        .ca-hero-scrim {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background: linear-gradient(
                180deg,
                rgba(255, 255, 255, 0.94) 0%,
                rgba(240, 249, 255, 0.88) 58%,
                rgba(224, 242, 254, 0.78) 100%
            );
        }
        @media (min-width: 960px) {
            .ca-hero-scrim {
                background: linear-gradient(
                    102deg,
                    rgba(255, 255, 255, 0.96) 0%,
                    rgba(244, 248, 252, 0.92) 48%,
                    rgba(224, 242, 254, 0.72) 100%
                );
            }
        }

        .ca-hero-content {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr;
            gap: 22px;
            align-items: center;
        }
        @media (min-width: 960px) {
            .ca-hero-content {
                grid-template-columns: minmax(0, 1.2fr) minmax(0, 0.85fr);
                gap: 28px;
            }
        }

        .ca-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid var(--sky-border);
            color: var(--accent-ink);
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 14px;
            backdrop-filter: blur(6px);
        }
        .ca-pulse {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: var(--accent);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.22);
        }
        .ca-hero-title {
            margin: 0;
            font-size: 28px;
            line-height: 1.18;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--text);
        }
        @media (min-width: 640px) {
            .ca-hero-title { font-size: 36px; }
        }
        .ca-hero-title span {
            color: var(--accent);
        }
        .ca-hero-desc {
            margin: 12px 0 20px;
            font-size: 14.5px;
            line-height: 1.65;
            color: var(--text-secondary);
            max-width: 560px;
        }
        .ca-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }
        .btn-glow {
            box-shadow: 0 8px 20px -6px rgba(2, 132, 199, 0.45);
        }
        .btn-glow:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -6px rgba(2, 132, 199, 0.55);
        }
        .ca-trust-row {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            font-size: 12.5px;
            color: var(--text-secondary);
        }
        .ca-trust-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .ca-trust-item svg { color: var(--accent); }

        /* Lookup Card inside Hero */
        .ca-lookup-card {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(2, 132, 199, 0.28);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 14px 32px -12px rgba(15, 23, 42, 0.14);
            transition: border-color 180ms var(--ease), box-shadow 180ms var(--ease);
        }
        .ca-lookup-card:hover {
            border-color: var(--accent);
            box-shadow: 0 18px 36px -12px rgba(2, 132, 199, 0.22);
        }
        .ca-lookup-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }
        .ca-lookup-title {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
            color: var(--text);
        }
        .ca-lookup-sub {
            margin: 3px 0 0;
            font-size: 12.5px;
            color: var(--text-muted);
        }

        /* Section Headings */
        .ca-sec-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }
        .ca-sec-title {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: var(--text);
        }
        .ca-sec-sub {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: var(--text-secondary);
        }

        /* 4 Services Cards with Elevated Hover Effects */
        .ca-services-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
            margin-bottom: 28px;
        }
        @media (min-width: 640px) {
            .ca-services-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        }
        .ca-service-card {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
            transition: transform 200ms var(--ease), border-color 200ms var(--ease), box-shadow 200ms var(--ease);
        }
        .ca-service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #0284c7, #38bdf8);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 220ms var(--ease);
        }
        .ca-service-card:hover {
            transform: translateY(-4px);
            border-color: var(--sky-border);
            box-shadow: 0 16px 32px -12px rgba(2, 132, 199, 0.22);
        }
        .ca-service-card:hover::before {
            transform: scaleX(1);
        }
        .ca-service-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }
        .ca-service-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--sky-soft);
            color: var(--accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 200ms var(--ease), color 200ms var(--ease), transform 200ms var(--ease);
        }
        .ca-service-card:hover .ca-service-icon {
            background: var(--accent);
            color: #ffffff;
            transform: scale(1.06) rotate(-3deg);
        }
        .ca-service-title {
            margin: 0;
            font-size: 16.5px;
            font-weight: 600;
            color: var(--text);
        }
        .ca-service-desc {
            margin: 6px 0 14px;
            font-size: 13.5px;
            line-height: 1.55;
            color: var(--text-secondary);
        }
        .ca-spec-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 16px;
        }
        .ca-spec-pill {
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 500;
            background: var(--bg);
            border: 1px solid var(--hairline);
            color: var(--text-secondary);
        }
        .ca-service-cta {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--accent-ink);
        }
        .ca-service-cta svg {
            transition: transform 180ms var(--ease);
        }
        .ca-service-card:hover .ca-service-cta svg {
            transform: translateX(4px);
        }

        /* Curated Workshop Gallery with Hover Image Zoom */
        .ca-gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 28px;
        }
        @media (min-width: 840px) {
            .ca-gallery-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
        }
        .ca-gal-card {
            position: relative;
            overflow: hidden;
            border-radius: 14px;
            border: 1px solid var(--hairline);
            background: var(--surface);
            aspect-ratio: 6 / 7;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            transition: border-color 200ms var(--ease), box-shadow 200ms var(--ease);
        }
        .ca-gal-card:hover {
            border-color: var(--sky-border);
            box-shadow: 0 14px 28px -12px rgba(2, 132, 199, 0.25);
        }
        .ca-gal-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 420ms var(--ease);
        }
        .ca-gal-card:hover .ca-gal-img {
            transform: scale(1.07);
        }
        .ca-gal-overlay {
            position: absolute;
            inset: auto 0 0 0;
            padding: 28px 12px 12px;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0) 0%, rgba(15, 23, 42, 0.82) 100%);
            color: #ffffff;
        }
        .ca-gal-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.26);
            border: 1px solid rgba(186, 230, 253, 0.45);
            font-size: 10.5px;
            font-weight: 500;
            color: #e0f2fe;
            margin-bottom: 4px;
        }
        .ca-gal-title {
            font-size: 13px;
            font-weight: 600;
            line-height: 1.3;
        }
        .ca-gal-cap {
            font-size: 11px;
            color: #cbd5e1;
            margin-top: 2px;
        }

        /* 4-Step Flow */
        .ca-steps-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            margin-bottom: 28px;
        }
        @media (min-width: 640px) {
            .ca-steps-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (min-width: 960px) {
            .ca-steps-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
        .ca-step-card {
            background: var(--surface);
            border: 1px solid var(--hairline);
            border-radius: 14px;
            padding: 16px;
            transition: border-color 180ms var(--ease), transform 180ms var(--ease);
        }
        .ca-step-card:hover {
            border-color: var(--sky-border);
            transform: translateY(-2px);
        }
        .ca-step-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: var(--sky-soft);
            color: var(--accent-ink);
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .ca-step-title {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }
        .ca-step-desc {
            margin: 5px 0 0;
            font-size: 12.5px;
            line-height: 1.5;
            color: var(--text-secondary);
        }

        /* Workshop Footer Info + Internal Access */
        .ca-workshop-box {
            display: flex;
            flex-direction: column;
            gap: 16px;
            background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
            border: 1px solid var(--sky-border);
            border-radius: 16px;
            padding: 20px;
        }
        @media (min-width: 768px) {
            .ca-workshop-box {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding: 24px;
            }
        }
        .ca-workshop-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
    </style>

    {{-- HERO WITH BACKGROUND PHOTO CROSSFADE & ANTI-IDOR TRACKER --}}
    <section class="ca-hero" aria-label="Beranda Cindy Advertising">
        <div class="ca-hero-bg" aria-hidden="true">
            <div class="ca-hero-slide s1" style="background-image: url('{{ asset('images/landing/hero-1.jpg') }}');"></div>
            <div class="ca-hero-slide s2" style="background-image: url('{{ asset('images/landing/hero-2.jpg') }}');"></div>
            <div class="ca-hero-slide s3" style="background-image: url('{{ asset('images/landing/hero-3.jpg') }}');"></div>
            <div class="ca-hero-slide s4" style="background-image: url('{{ asset('images/landing/hero-4.jpg') }}');"></div>
        </div>
        <div class="ca-hero-scrim" aria-hidden="true"></div>

        <div class="ca-hero-content">
            <div>
                <div class="ca-pill">
                    <span class="ca-pulse"></span>
                    <span>Workshop Sidoarjo • Kemasan Custom &amp; Sablon DTF</span>
                </div>

                <h1 class="ca-hero-title">
                    Cetak Kemasan &amp; Sablon <span>{{ $shop->shop_name }}</span> Lebih Terpantau
                </h1>

                <p class="ca-hero-desc">
                    Pesan sablon gelas cup, plastik kemasan, sablon DTF baju, hingga stiker custom langsung secara daring tanpa perlu mendaftar akun. Pantau pratinjau mockup, ajukan revisi, dan cek tagihan kapan saja.
                </p>

                <div class="ca-hero-actions">
                    <a href="{{ route('public.order') }}" class="btn btn-primary btn-lg btn-glow">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        <span>Pesan Sekarang</span>
                    </a>
                    <a href="{{ $waConsultUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-lg">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                        </svg>
                        <span>Chat WhatsApp</span>
                    </a>
                </div>

                <div class="ca-trust-row">
                    <span class="ca-trust-item">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                        Tanpa Login Pelanggan
                    </span>
                    <span class="ca-trust-item">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                        ACC &amp; Revisi Mockup Daring
                    </span>
                    <span class="ca-trust-item">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                        Riwayat Bayar Transparan
                    </span>
                </div>
            </div>

            {{-- ANTI-IDOR ORDER TRACKER CARD --}}
            <div class="ca-lookup-card" id="lacak-pesanan">
                <div class="ca-lookup-head">
                    <div>
                        <h2 class="ca-lookup-title">Lacak Pesanan Anda</h2>
                        <p class="ca-lookup-sub">Masukkan kode nota beserta 4 digit terakhir nomor WhatsApp, atau tempel token UUID Anda.</p>
                    </div>
                    <span class="tag tag-info">Aman</span>
                </div>

                @if ($lookupError)
                    <div class="alert alert-danger" style="margin-bottom: 12px;">
                        {{ $lookupError }}
                    </div>
                @endif

                <form wire:submit="trackOrder" style="display: flex; flex-direction: column; gap: 12px;">
                    <div class="field">
                        <label class="label" for="lookup-code">Kode Pesanan / Token UUID</label>
                        <input
                            id="lookup-code"
                            type="text"
                            wire:model="order_code"
                            class="input mono"
                            placeholder="Contoh: ORD-2612-001"
                            autocomplete="off"
                        >
                        @error('order_code') <span class="err">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="lookup-last4">4 Digit Terakhir No. WhatsApp</label>
                        <input
                            id="lookup-last4"
                            type="text"
                            inputmode="numeric"
                            maxlength="4"
                            wire:model="phone_last4"
                            class="input mono"
                            placeholder="Contoh: 7890 (kosongkan jika memakai UUID)"
                            autocomplete="off"
                        >
                        @error('phone_last4') <span class="err">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn btn-dark btn-block" wire:loading.attr="disabled">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                        <span wire:loading.remove wire:target="trackOrder">Lacak Pesanan</span>
                        <span wire:loading wire:target="trackOrder">Mencari pesanan...</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- 4 LAYANAN UTAMA --}}
    <section aria-labelledby="sec-layanan">
        <div class="ca-sec-head">
            <div>
                <h2 id="sec-layanan" class="ca-sec-title">Layanan Percetakan Utama</h2>
                <p class="ca-sec-sub">Pilih layanan untuk langsung mengisi formulir pemesanan dengan spesifikasi yang sesuai.</p>
            </div>
            <a href="{{ route('public.order') }}" class="nav-link">
                <span>Buka Formulir Lengkap</span>
            </a>
        </div>

        <div class="ca-services-grid">
            @foreach ($services as $svc)
                <a href="{{ route('public.order', ['category' => $svc['code']]) }}" class="ca-service-card">
                    <div>
                        <div class="ca-service-top">
                            <span class="ca-service-icon" aria-hidden="true">
                                @if ($svc['code'] === 'CUP')
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1.5 13h-9L6 7Z" /><path d="M5 7h14" /><path d="M9 7V4h6v3" /></svg>
                                @elseif ($svc['code'] === 'PLASTIK')
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l1 12H5L6 8Z" /><path d="M9 8V6a3 3 0 0 1 6 0v2" /></svg>
                                @elseif ($svc['code'] === 'DTF_BAJU')
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4 4 7l2 3 2-1v11h8V9l2 1 2-3-4-3-2 2h-4L8 4Z" /></svg>
                                @else
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v6l-6 7H7a3 3 0 0 1-3-3V7Z" /><path d="M14 20v-4a3 3 0 0 1 3-3h3" /></svg>
                                @endif
                            </span>
                            <span class="tag tag-info">{{ $svc['tag'] }}</span>
                        </div>

                        <h3 class="ca-service-title">{{ $svc['title'] }}</h3>
                        <p class="ca-service-desc">{{ $svc['subtitle'] }}</p>

                        <div class="ca-spec-pills">
                            @foreach ($svc['specs'] as $pill)
                                <span class="ca-spec-pill">{{ $pill }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="ca-service-cta">
                        <span>Pesan Layanan Ini</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 5l7 7-7 7" />
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- GALERI HASIL PRODUKSI WORKSHOP --}}
    <section aria-labelledby="sec-galeri">
        <div class="ca-sec-head">
            <div>
                <h2 id="sec-galeri" class="ca-sec-title">Contoh Hasil Produksi Nyata</h2>
                <p class="ca-sec-sub">Dokumentasi hasil sablon dan kemasan custom dari workshop {{ $shop->shop_name }}.</p>
            </div>
        </div>

        <div class="ca-gallery-grid">
            @foreach ($galleryItems as $gal)
                <div class="ca-gal-card">
                    <img src="{{ $gal['image'] }}" alt="{{ $gal['title'] }}" class="ca-gal-img" loading="lazy">
                    <div class="ca-gal-overlay">
                        <span class="ca-gal-badge">{{ $gal['badge'] }}</span>
                        <div class="ca-gal-title">{{ $gal['title'] }}</div>
                        <div class="ca-gal-cap">{{ $gal['caption'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ALUR PEMESANAN RINGKAS --}}
    <section aria-labelledby="sec-alur">
        <div class="ca-sec-head">
            <div>
                <h2 id="sec-alur" class="ca-sec-title">Alur Pemesanan Mudah</h2>
                <p class="ca-sec-sub">Dari pengajuan spesifikasi hingga barang siap diambil dalam empat langkah jelas.</p>
            </div>
        </div>

        <div class="ca-steps-grid">
            <div class="ca-step-card">
                <span class="ca-step-num">01</span>
                <h3 class="ca-step-title">Kirim Spesifikasi</h3>
                <p class="ca-step-desc">Isi detail produk, jumlah, dan unggah logo mentah melalui halaman /order tanpa akun.</p>
            </div>
            <div class="ca-step-card">
                <span class="ca-step-num">02</span>
                <h3 class="ca-step-title">Cek &amp; ACC Mockup</h3>
                <p class="ca-step-desc">Tim mengirim tautan pelacakan pribadi untuk meninjau harga, pratinjau desain, atau ajukan revisi.</p>
            </div>
            <div class="ca-step-card">
                <span class="ca-step-num">03</span>
                <h3 class="ca-step-title">Masuk Antrean Cetak</h3>
                <p class="ca-step-desc">Setelah desain disetujui dan DP masuk, pesanan langsung dikerjakan sesuai jadwal produksi.</p>
            </div>
            <div class="ca-step-card">
                <span class="ca-step-num">04</span>
                <h3 class="ca-step-title">Ambil atau Kirim</h3>
                <p class="ca-step-desc">Pantau status siap diambil atau nomor resi pengiriman beserta ringkasan pelunasan secara transparan.</p>
            </div>
        </div>
    </section>

    {{-- INFO WORKSHOP & AKSES PANEL INTERNAL --}}
    <section class="ca-workshop-box" aria-label="Lokasi Workshop dan Akses Admin">
        <div>
            <h2 class="card-title" style="font-weight: 600;">Workshop {{ $shop->shop_name }}</h2>
            <p class="card-sub" style="margin-top: 6px; max-width: 540px;">
                {{ $shop->address }} · Hubungi WhatsApp resmi kami di <span class="mono">+{{ $shopWa }}</span> untuk konsultasi partai besar.
            </p>
        </div>

        <div class="ca-workshop-actions">
            @if (! empty($shop->maps_url))
                <a href="{{ $shop->maps_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline">
                    Buka Google Maps
                </a>
            @endif
            <a href="{{ url('/admin') }}" class="btn btn-dark">
                Masuk Panel Admin / Owner
            </a>
        </div>
    </section>
</div>
