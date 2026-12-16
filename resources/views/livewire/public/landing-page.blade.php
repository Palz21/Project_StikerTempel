<div>
    {{-- 1. Asymmetric Split Hero (Calm Editorial + Real Product Visual) --}}
    <section class="ca-hero" aria-label="Beranda Cindy Advertising">
        <div>
            <span class="ca-eyebrow">Sidoarjo | Kemasan &amp; Sablon UMKM</span>

            <h1 class="ca-hero-title">
                Cetak kemasan custom &amp; sablon DTF untuk usaha Anda
            </h1>

            <p class="ca-hero-sub">
                {{ $shop->shop_name }} melayani sablon gelas cup, plastik kemasan, sablon DTF kaos, dan stiker label di Sidoarjo. Pesan langsung tanpa daftar akun, tinjau mockup desain sebelum cetak, dan pantau progres hingga siap diambil.
            </p>

            <div class="ca-hero-cta">
                <a href="{{ route('public.order') }}" wire:navigate class="btn btn-primary btn-lg">
                    <span>Pesan Sekarang</span>
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 5l7 7-7 7" />
                    </svg>
                </a>
                <a href="{{ $waConsultUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-lg">
                    <span>Tanya via WhatsApp</span>
                </a>
            </div>

            <div class="ca-micro-trust">
                <span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                    Pesan satuan &amp; partai besar
                </span>
                <span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                    ACC mockup sebelum naik cetak
                </span>
                <span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                    Nota &amp; lacak status digital
                </span>
            </div>
        </div>

        <div class="ca-hero-media">
            <img
                src="{{ asset('images/landing/hero-3d-packaging.webp') }}"
                alt="Hasil produk kemasan custom {{ $shop->shop_name }}: gelas cup, plastik kemasan, kaos DTF, dan stiker"
                class="ca-hero-img"
            >
            <div class="ca-hero-caption">
                <span>Portofolio produksi {{ $shop->shop_name }}</span>
                <a href="#sec-galeri" style="color: var(--accent-ink); font-weight: 500;">Lihat hasil cetak &rarr;</a>
            </div>
        </div>
    </section>

    {{-- 2. Cek Status Pesanan (High-Contrast Functional Band) --}}
    <section class="ca-lookup-section" id="lacak-pesanan" aria-label="Cek Status Pesanan Anda">
        <div class="ca-lookup-grid">
            <div>
                <span class="mono" style="font-size: 12px; color: #7dd3fc; display: inline-block; margin-bottom: 8px;">Cek Status Pesanan</span>
                <h2 class="ca-lookup-title">Sudah memesan? Pantau progres &amp; ACC desain di sini</h2>
                <p class="ca-lookup-sub">
                    Masukkan kode pesanan dan 4 digit terakhir nomor WhatsApp Anda, atau langsung tempel tautan nota yang dikirim admin untuk melihat status produksi, mockup desain, dan sisa tagihan.
                </p>
                <div class="ca-lookup-points">
                    <span>Tahap produksi real-time</span>
                    <span>|</span>
                    <span>Persetujuan mockup 1 klik</span>
                    <span>|</span>
                    <span>Riwayat pembayaran transparan</span>
                </div>
            </div>

            <div class="ca-lookup-box">
                @if ($lookupError)
                    <div class="alert alert-danger" style="margin-bottom: 12px; font-size: 12.5px;">
                        {{ $lookupError }}
                    </div>
                @endif

                <form wire:submit="trackOrder" style="display: flex; flex-direction: column; gap: 12px;">
                    <div>
                        <label for="lookup-code" class="ca-dark-label">Kode pesanan atau tautan nota</label>
                        <input
                            id="lookup-code"
                            type="text"
                            wire:model="order_code"
                            class="ca-dark-input"
                            placeholder="ORD-2612-001"
                            autocomplete="off"
                        >
                        @error('order_code') <span style="display: block; margin-top: 4px; font-size: 12px; color: #fca5a5;">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="lookup-last4" class="ca-dark-label">4 digit terakhir nomor WhatsApp</label>
                        <input
                            id="lookup-last4"
                            type="text"
                            inputmode="numeric"
                            maxlength="4"
                            wire:model="phone_last4"
                            class="ca-dark-input"
                            placeholder="7890"
                            autocomplete="off"
                        >
                        <span style="display: block; margin-top: 4px; font-size: 11.5px; color: #94a3b8;">Wajib saat memakai kode pesanan; boleh kosong jika menempel tautan nota.</span>
                        @error('phone_last4') <span style="display: block; margin-top: 4px; font-size: 12px; color: #fca5a5;">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" style="margin-top: 4px;" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="trackOrder">Cek pesanan sekarang</span>
                        <span wire:loading wire:target="trackOrder">Memeriksa pesanan...</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- 3. Pilihan Layanan Cetak & Keunggulan --}}
    <section class="ca-section" id="sec-layanan" aria-labelledby="heading-layanan">
        <div class="ca-sec-head ca-sec-head-row">
            <div>
                <span class="ca-eyebrow">Layanan Utama</span>
                <h2 id="heading-layanan" class="ca-sec-h2">Pilihan layanan cetak untuk usaha Anda</h2>
            </div>
            <p class="ca-sec-p">Pilih kategori produk di bawah untuk langsung mengisi ukuran, bahan, dan jumlah pesanan.</p>
        </div>

        <div class="ca-service-grid">
            @foreach ($services as $svc)
                <a href="{{ route('public.order', ['category' => $svc['code']]) }}" wire:navigate class="ca-service-card">
                    <div>
                        <div class="ca-service-top">
                            <span class="ca-service-icon" aria-hidden="true">
                                @if ($svc['code'] === 'CUP')
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1.5 13h-9L6 7Z" /><path d="M5 7h14" /><path d="M9 7V4h6v3" /></svg>
                                @elseif ($svc['code'] === 'PLASTIK')
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l1 12H5L6 8Z" /><path d="M9 8V6a3 3 0 0 1 6 0v2" /></svg>
                                @elseif ($svc['code'] === 'DTF_BAJU')
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4 4 7l2 3 2-1v11h8V9l2 1 2-3-4-3-2 2h-4L8 4Z" /></svg>
                                @else
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v6l-6 7H7a3 3 0 0 1-3-3V7Z" /><path d="M14 20v-4a3 3 0 0 1 3-3h3" /></svg>
                                @endif
                            </span>
                            <span class="tag tag-neutral">{{ $svc['tag'] }}</span>
                        </div>
                        <h3 class="ca-service-title">{{ $svc['title'] }}</h3>
                        <p class="ca-service-desc">{{ $svc['subtitle'] }}</p>
                        @if (! empty($svc['specs']))
                            <div class="ca-spec-row">
                                @foreach ($svc['specs'] as $specChip)
                                    <span class="ca-spec-chip">{{ $specChip }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="ca-service-foot">
                        <span>Pesan produk ini</span>
                        <span aria-hidden="true">&rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="ca-adv-grid">
            @foreach ($advantages as $adv)
                <div class="ca-adv-item">
                    <div class="ca-adv-title">{{ $adv['title'] }}</div>
                    <p class="ca-adv-desc">{{ $adv['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 4. 3-Step Cara Pesan --}}
    <section class="ca-section" id="sec-alur" aria-labelledby="heading-alur">
        <div class="ca-sec-head">
            <span class="ca-eyebrow">Cara Pesan</span>
            <h2 id="heading-alur" class="ca-sec-h2">Tiga langkah ringkas mulai produksi</h2>
            <p class="ca-sec-p">Dari kirim spesifikasi hingga barang siap diambil di gerai atau dikirim kurir.</p>
        </div>

        <div class="ca-journey-grid">
            <div class="ca-j-card">
                <span class="ca-j-step">01</span>
                <h3 style="margin: 0 0 8px; font-size: 15px; font-weight: 600;">Pilih produk &amp; kirim desain</h3>
                <p style="margin: 0; font-size: 13.5px; color: var(--text-secondary); line-height: 1.6;">
                    Tentukan jenis produk, ukuran, serta jumlah pesanan pada formulir online, lalu unggah logo atau sketsa tanpa perlu mendaftar akun.
                </p>
            </div>

            <div class="ca-j-card">
                <span class="ca-j-step">02</span>
                <h3 style="margin: 0 0 8px; font-size: 15px; font-weight: 600;">Konfirmasi harga &amp; ACC mockup</h3>
                <p style="margin: 0; font-size: 13.5px; color: var(--text-secondary); line-height: 1.6;">
                    Tim {{ $shop->shop_name }} menyiapkan rincian biaya dan lembar mockup digital. Anda cukup cek dan klik ACC dari tautan nota Anda.
                </p>
            </div>

            <div class="ca-j-card">
                <span class="ca-j-step">03</span>
                <h3 style="margin: 0 0 8px; font-size: 15px; font-weight: 600;">Proses cetak &amp; pengambilan</h3>
                <p style="margin: 0; font-size: 13.5px; color: var(--text-secondary); line-height: 1.6;">
                    Setelah DP masuk dan desain disetujui, pesanan langsung diproduksi. Anda akan menerima kabar saat barang siap diambil atau dikirim.
                </p>
            </div>
        </div>
    </section>

    {{-- 5. Galeri Hasil Cetak Nyata --}}
    <section class="ca-section" id="sec-galeri" aria-labelledby="heading-galeri">
        <div class="ca-sec-head ca-sec-head-row">
            <div>
                <span class="ca-eyebrow">Portofolio Produksi</span>
                <h2 id="heading-galeri" class="ca-sec-h2">Hasil cetak nyata dari pelanggan kami</h2>
                <p class="ca-sec-p">Dokumentasi sablon gelas cup, paper cup, dan kemasan yang telah kami kerjakan.</p>
            </div>
            <a href="{{ route('public.order') }}" wire:navigate class="btn btn-outline btn-sm">
                <span>Pesan desain Anda &rarr;</span>
            </a>
        </div>

        <div class="ca-gallery-grid">
            @foreach ($galleryItems as $gal)
                <div class="ca-gal-card">
                    <div class="ca-gal-frame">
                        <img src="{{ $gal['image'] }}" alt="{{ $gal['title'] }}" loading="lazy">
                    </div>
                    <div class="ca-gal-meta">
                        <div style="min-width: 0;">
                            <div style="font-size: 13.5px; font-weight: 600; color: var(--text);">{{ $gal['title'] }}</div>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">{{ $gal['caption'] }}</div>
                        </div>
                        <span class="ca-gal-rate">{{ $gal['rating'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 6. Lokasi & Konsultasi Gerai --}}
    <section class="ca-editorial" aria-label="Konsultasi dan Lokasi Gerai">
        <img src="{{ asset('images/landing/hero-1.webp') }}" alt="Hasil cup sablon {{ $shop->shop_name }}" class="ca-editorial-img" loading="lazy">
        <div>
            <span class="ca-eyebrow">Gerai {{ $shop->shop_name }}</span>
            <h2 class="ca-sec-h2">Siap membuat kemasan usaha Anda tampil lebih rapi</h2>
            <p style="margin: 10px 0 0; font-size: 14px; color: var(--text-secondary); line-height: 1.65;">
                Melayani pemesanan satuan maupun partai besar setiap Senin–Sabtu, 08.00–17.00 WIB. Konsultasikan kebutuhan cetak via WhatsApp <span class="mono">+{{ $shopWa }}</span> atau kunjungi langsung di {{ $shop->address }}.
            </p>

            <div class="ca-editorial-actions">
                <a href="{{ route('public.order') }}" wire:navigate class="btn btn-primary">
                    <span>Ajukan pesanan custom</span>
                </a>
                <a href="{{ $waConsultUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline">
                    <span>Chat WhatsApp</span>
                </a>
                @if (! empty($shop->maps_url))
                    <a href="{{ $shop->maps_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline">
                        <span>Google Maps</span>
                    </a>
                @endif
            </div>
        </div>
    </section>
</div>
