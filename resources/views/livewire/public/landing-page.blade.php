<div>
    {{-- 1. HERO SECTION --}}
    <section class="ca-hero" aria-label="Beranda Cindy Advertising">
        <div class="ca-hero-bg" aria-hidden="true">
            <div class="ca-hero-slide s1" style="background-image: url('{{ asset('images/landing/hero-1.webp') }}');"></div>
            <div class="ca-hero-slide s2" style="background-image: url('{{ asset('images/landing/hero-2.webp') }}');"></div>
            <div class="ca-hero-slide s3" style="background-image: url('{{ asset('images/landing/hero-3.webp') }}');"></div>
            <div class="ca-hero-slide s4" style="background-image: url('{{ asset('images/landing/hero-4.webp') }}');"></div>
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
                    <a href="{{ route('public.order') }}" wire:navigate class="btn btn-primary btn-lg btn-pill btn-glow">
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
                    src="{{ asset('images/landing/hero-3d-packaging.webp') }}"
                    alt="Ilustrasi 3D produk kemasan custom {{ $shop->shop_name }}: gelas cup, kemasan plastik, kaos DTF, dan stiker"
                    class="ca-3d-img"
                >
            </div>
        </div>

        {{-- Inverted Bottom-Right Notch --}}
        <div class="ca-hero-notch">
            <div class="ca-avatar-stack" aria-hidden="true">
                <img src="{{ asset('images/landing/gallery-1.webp') }}" alt="">
                <img src="{{ asset('images/landing/gallery-2.webp') }}" alt="">
                <img src="{{ asset('images/landing/gallery-3.webp') }}" alt="">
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

    {{-- CUSTOMER VALUE STRIP + AMBIENT WEATHER --}}
    <div class="ca-trust-strip ca-reveal">
        <div style="display:flex; flex-direction:column; gap:10px; flex:1 1 520px; min-width:0;">
            <span style="font-size: 13px; font-weight: 600; color: var(--text);">Melayani pelaku usaha minuman, kuliner UMKM, toko retail, hingga komunitas di Sidoarjo dan sekitarnya</span>
            <div class="ca-trust-pill-row">
                <span class="ca-trust-chip">Tinta Pekat &amp; Tahan Embun</span>
                <span class="ca-trust-chip">ACC Desain Sebelum Cetak</span>
                <span class="ca-trust-chip">Harga &amp; DP Transparan</span>
                <span class="ca-trust-chip">Ambil di Lokasi atau Ekspedisi</span>
            </div>
        </div>
        <x-weather-widget variant="public" />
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
                <a href="{{ route('public.order') }}" wire:navigate class="btn btn-outline btn-sm btn-pill">
                    <span>Buat Pesanan Baru &rarr;</span>
                </a>
            </div>

            {{-- Center Tall Preview Card --}}
            <div class="ca-glass-light ca-reveal ca-delay-2" style="display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <div style="font-size:11.5px; font-weight:600; color:#334155; text-transform:uppercase; letter-spacing:0.06em; margin-bottom:4px;">Jaminan Kesesuaian Desain</div>
                    <div style="font-size:16px; font-weight:700; color:#0f172a; margin-bottom:10px;">Setujui Mockup Sebelum Masuk Mesin Cetak</div>
                </div>
                <img
                    src="{{ asset('images/landing/hero-2.webp') }}"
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
                        <label for="lookup-code" style="display:block; font-size:12px; font-weight:500; color:#f1f5f9; margin-bottom:4px;">Kode Pesanan / Link Nota</label>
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
                        <label for="lookup-last4" style="display:block; font-size:12px; font-weight:500; color:#f1f5f9; margin-bottom:4px;">4 Digit Terakhir No. WhatsApp</label>
                        <input
                            id="lookup-last4"
                            type="text"
                            inputmode="numeric"
                            maxlength="4"
                            wire:model="phone_last4"
                            class="ca-dark-input"
                            placeholder="Contoh: 7890"
                            autocomplete="off"
                        >
                        <span style="display:block; margin-top:4px; font-size:11.5px; color:#e2e8f0; line-height:1.45;">Wajib saat memakai kode pesanan; boleh kosong jika langsung menempel tautan nota.</span>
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
                <a href="{{ route('public.order', ['category' => $svc['code']]) }}" wire:navigate class="ca-bento-card ca-reveal ca-delay-{{ ($idx % 4) + 1 }} {{ $svc['featured'] ? 'featured' : '' }}">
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
                        @if (! empty($svc['specs']))
                            <div class="ca-spec-row">
                                @foreach ($svc['specs'] as $specChip)
                                    <span class="ca-spec-chip">{{ $specChip }}</span>
                                @endforeach
                            </div>
                        @endif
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
                <div>
                    <span class="ca-j-step">01</span>
                    <h3 style="margin:0 0 8px; font-size:17px; font-weight:700;">1. Pilih Produk &amp; Kirim Desain</h3>
                    <p style="margin:0; font-size:13.5px; color:var(--text-secondary); line-height:1.65;">
                        Tentukan jenis produk, ukuran, serta jumlah pesanan pada formulir online, lalu unggah file logo atau desain Anda tanpa perlu mendaftar akun.
                    </p>
                </div>
            </div>

            <div class="ca-j-card elevated ca-reveal ca-delay-2">
                <img src="{{ asset('images/landing/hero-3d-packaging.webp') }}" alt="" class="ca-j-orb" aria-hidden="true">
                <div>
                    <span class="ca-j-step">02</span>
                    <h3 style="margin:0 0 8px; font-size:19px; font-weight:700;">2. Konfirmasi Harga &amp; ACC Mockup</h3>
                    <p style="margin:0 0 18px; font-size:13.5px; color:#e0f2fe; line-height:1.65;">
                        Tim {{ $shop->shop_name }} mengonfirmasi rincian harga dan menyiapkan mockup digital untuk Anda tinjau. Jika sudah pas, cukup klik setuju dari tautan pesanan Anda.
                    </p>
                </div>
                <a href="{{ route('public.order') }}" wire:navigate style="display:inline-flex; align-items:center; gap:6px; font-size:13.5px; font-weight:600; color:#ffffff;">
                    <span>Isi Formulir Pesanan</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                </a>
            </div>

            <div class="ca-j-card ca-reveal ca-delay-3">
                <div>
                    <span class="ca-j-step">03</span>
                    <h3 style="margin:0 0 8px; font-size:17px; font-weight:700;">3. Proses Cetak &amp; Pengambilan</h3>
                    <p style="margin:0; font-size:13.5px; color:var(--text-secondary); line-height:1.65;">
                        Setelah DP masuk dan mockup disetujui, pesanan langsung kami produksi. Anda akan menerima kabar beserta rincian pelunasan saat barang siap diambil atau dikirim.
                    </p>
                </div>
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
            <a href="{{ route('public.order') }}" wire:navigate class="btn btn-dark btn-sm btn-pill">
                <span>Pesan Desain Anda &rarr;</span>
            </a>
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
        <img src="{{ asset('images/landing/hero-1.webp') }}" alt="Hasil cup sablon {{ $shop->shop_name }}" class="ca-editorial-img" loading="lazy">
        <div>
            <h2 style="margin:0; font-size:clamp(22px, 2.4vw, 32px); line-height:1.18; font-weight:700; letter-spacing:-0.02em; color:var(--text);">
                Siap Membuat Kemasan Brand Anda Tampil Lebih <span class="ca-hero-italic">Menonjol</span>?
            </h2>
            <p style="margin:10px 0 0; font-size:14px; color:var(--text-secondary); line-height:1.65;">
                Melayani pemesanan satuan maupun partai besar setiap hari kerja (Senin–Sabtu, 08.00–17.00 WIB). Konsultasikan kebutuhan cetak via WhatsApp <span class="mono">+{{ $shopWa }}</span> atau kunjungi langsung gerai {{ $shop->shop_name }} di {{ $shop->address }}.
            </p>

            <a href="{{ route('public.order') }}" wire:navigate class="ca-promo-bar">
                <span>Ajukan Pesanan Custom Sekarang</span>
                <span>&rarr;</span>
            </a>

            <div style="display:flex; flex-wrap:wrap; gap:10px; margin-top:14px;">
                @if (! empty($shop->maps_url))
                    <a href="{{ $shop->maps_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm btn-pill">
                        <span>Lihat Rute di Google Maps</span>
                    </a>
                @endif
                <a href="{{ $waConsultUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-dark btn-sm btn-pill">
                    <span>Chat WhatsApp Sekarang</span>
                </a>
            </div>
        </div>
    </section>

    {{-- MOBILE STICKY QUICK ACTION BAR --}}
    <div class="ca-mobile-sticky">
        <a href="{{ route('public.order') }}" wire:navigate class="btn btn-primary btn-sm btn-pill">
            <span>Pesan Sekarang</span>
        </a>
        <a href="#lacak-pesanan" class="btn btn-outline btn-sm btn-pill">
            <span>Lacak</span>
        </a>
    </div>

    {{-- GSAP + ScrollTrigger Motion Engine (Local Bundle, Synchronized with Lenis & SPA Navigation) --}}
    <script src="{{ asset('vendor/gsap/gsap.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('vendor/gsap/ScrollTrigger.min.js') }}" data-navigate-once></script>
    <script data-navigate-once>
        (function () {
            let gsapCtx = null;

            const cleanupLandingGsap = () => {
                if (gsapCtx) {
                    gsapCtx.revert();
                    gsapCtx = null;
                }
            };

            const initLandingGsap = () => {
                if (!document.querySelector('.ca-hero')) {
                    cleanupLandingGsap();
                    return;
                }

                if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
                    return;
                }

                const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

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

                cleanupLandingGsap();

                gsapCtx = window.gsap.context(() => {
                    const yOffset = reducedMotion ? 16 : 30;
                    const dur = reducedMotion ? 0.5 : 0.78;
                    const springEase = reducedMotion ? 'power2.out' : 'back.out(1.35)';

                    const heroTl = window.gsap.timeline({ defaults: { ease: 'power3.out', duration: dur } });
                    heroTl
                        .from('.ca-hero-title', { y: yOffset, opacity: 0, clearProps: 'transform,opacity' })
                        .from('.ca-brush-script', { y: 18, opacity: 0, clearProps: 'transform,opacity' }, '-=0.55')
                        .from('.ca-hero-sub', { y: 18, opacity: 0, clearProps: 'transform,opacity' }, '-=0.55')
                        .from('.ca-hero-cta > *', { y: 16, scale: 0.94, opacity: 0, ease: springEase, stagger: 0.08, clearProps: 'transform,opacity' }, '-=0.50')
                        .from('.ca-micro-trust span', { y: 12, opacity: 0, stagger: 0.08, clearProps: 'transform,opacity' }, '-=0.45')
                        .from('.ca-3d-stage', { y: yOffset + 8, scale: 0.93, opacity: 0, ease: springEase, duration: dur + 0.12, clearProps: 'transform,opacity' }, 0.08)
                        .from('.ca-hero-notch', { y: 20, scale: 0.96, opacity: 0, ease: springEase, clearProps: 'transform,opacity' }, '-=0.52');

                    // Parallax Depth on Scroll
                    window.gsap.to('.ca-3d-img', {
                        yPercent: reducedMotion ? -6 : -14,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: '.ca-hero',
                            start: 'top top',
                            end: 'bottom top',
                            scrub: 0.8,
                        },
                    });

                    window.gsap.to('.ca-editorial-img', {
                        yPercent: reducedMotion ? -5 : -10,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: '.ca-editorial',
                            start: 'top bottom',
                            end: 'bottom top',
                            scrub: 0.8,
                        },
                    });

                    // Staggered ScrollTrigger Reveals
                    [
                        '.ca-bento-grid .ca-bento-card',
                        '.ca-journey-grid .ca-j-card',
                        '.ca-gallery-grid .ca-gal-card',
                        '.ca-showcase-grid > div',
                    ].forEach((selector) => {
                        const items = window.gsap.utils.toArray(selector);
                        if (items.length === 0) {
                            return;
                        }
                        window.gsap.from(items, {
                            y: reducedMotion ? 16 : 30,
                            scale: reducedMotion ? 1 : 0.96,
                            opacity: 0,
                            duration: reducedMotion ? 0.45 : 0.64,
                            stagger: 0.06,
                            ease: springEase,
                            clearProps: 'transform,opacity',
                            scrollTrigger: {
                                trigger: items[0].parentElement,
                                start: 'top 95%',
                                once: true,
                            },
                        });
                    });
                });

                window.ScrollTrigger.refresh();
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initLandingGsap, { once: true });
            } else {
                initLandingGsap();
            }
            document.addEventListener('livewire:navigating', cleanupLandingGsap);
            document.addEventListener('livewire:navigated', initLandingGsap);
        })();
    </script>
</div>
