# Pedoman Style UI & Blade – Cindy Advertising

Dokumen ini menjadi acuan tunggal untuk perancangan antarmuka, token visual, tata letak responsif, design effect (Light Sweep, Lenis, GSAP), copywriting, serta konvensi penulisan komponen Blade di seluruh halaman web **Cindy Advertising** (publik maupun panel admin).

---

## 1. Prinsip & Sudut Pandang Produk

1. **Pelanggan sebagai Subjek Utama:** Seluruh halaman publik (`/`), formulir pemesanan (`/order`), dan pelacakan (`/track`) ditujukan untuk **pelanggan** (pemilik usaha kuliner, brand minuman, UMKM retail, komunitas). **Cindy Advertising** diposisikan sebagai penyedia jasa percetakan, bukan pengguna sistem.
2. **Sapaan Langsung & Bebas Jargon Internal:** Gunakan sapaan langsung (**"Anda"** / **"Usaha Anda"**). Hindari istilah teknis pengembangan atau proses internal dapur seperti `UUID v4`, `anti-IDOR`, `database`, atau `aliran kas`.
3. **Bahasa Profesional Non-Workshop:** Hindari kata `Workshop` atau `workshop`. Gunakan istilah bisnis yang lebih representatif seperti `gerai`, `tim produksi`, `percetakan`, atau `lokasi usaha`.
4. **Penggunaan En Dash (`–` / `&ndash;`) Baku:** Biasakan selalu menggunakan **en dash (`–` / `&ndash;`)** sebagai pemisah judul, label, rentang jam, dan keterangan UI di seluruh Blade maupun string PHP (Filament & Livewire). Dilarang menggunakan em dash (`—` / `&mdash;`).
5. **Identitas Usaha Baku (Sinkron dengan `ShopSetting`):**
   - Nama Usaha: `Cindy Advertising`
   - Alamat: `Jalan Wadung Asri No.141, Sidoarjo, Jawa Timur, Indonesia`
   - Jam Operasional: `Senin–Sabtu, 08.00–17.00 WIB`
6. **Pemisahan Akses Staf:** Halaman utama dan navbar tidak menampilkan tombol/tautan login staf yang menonjol. Tautan `Portal Staf / Admin` (`/admin`) hanya diletakkan secara halus pada baris sekunder di footer.

---

## 2. Arsitektur CSS, Aset Statis, & SPA Navigation

Seluruh halaman publik memakai **CSS statis mandiri** di [public-layout.css](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/public/css/public-layout.css) dan [landing.css](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/public/css/landing.css) (dimuat via `asset()` dengan `?v=filemtime(...)`), sehingga HTML Blade tetap ringkas, CSS ter-cache oleh browser, dan nol ketergantungan pada build Vite saat CI.

- **Navigasi SPA:** Gunakan `wire:navigate` pada tautan antar halaman publik (`/` ↔ `/order` ↔ `/track/{uuid}`) serta `->spa()` di [AdminPanelProvider.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/app/Providers/Filament/AdminPanelProvider.php). Data `ShopSetting::current()` di-cache melalui `Cache::remember`.
- **Bundle JS Lokal & Gambar WebP:** Library `Lenis` (`public/vendor/lenis/lenis.min.js`) dan `GSAP` (`public/vendor/gsap/*.min.js`) disimpan lokal (berasal dari `package.json`), dan gambar landing dikompres ke format `.webp` di `public/images/landing/`.
- **Dilarang bergantung pada class utilitas Tailwind yang belum terkompilasi** pada view publik agar tampilan selalu konsisten di lokal maupun CI.
- **Filament Panel Admin** menumpang ekstensi visual melalui [custom-styles.blade.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/resources/views/filament/custom-styles.blade.php) dengan prefix variabel `--ca-*`.

---

## 3. Palet Warna & Token Global

Semua token didefinisikan di `:root` pada [public.blade.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/resources/views/layouts/public.blade.php#L13-L42):

| Token | Nilai | Fungsi |
| :--- | :--- | :--- |
| `--bg` | `#eef5fc` | Latar dasar kanvas halaman publik |
| `--surface` | `#ffffff` | Permukaan kartu utama, panel form, dan container |
| `--raised` | `#f0f9ff` | Permukaan hover, highlight ringan, dan alert info |
| `--sky-soft` | `#e0f2fe` | Latar badge info, kategori terpilih, dan promo strip |
| `--sky-border` | `rgba(2, 132, 199, 0.24)` | Border aksen halus saat aktif/hover |
| `--hairline` | `rgba(15, 23, 42, 0.08)` | Garis pemisah tipis kartu, navbar, dan footer |
| `--border-control` | `rgba(15, 23, 42, 0.15)` | Border input, select, textarea, dan tombol outline |
| `--text` | `#0f172a` | Teks judul, label utama, dan tombol gelap |
| `--text-secondary` | `#475569` | Teks isi paragraf, deskripsi kartu, dan nav link |
| `--text-muted` | `#64748b` | Caption, hint formulir, dan meta sekunder |
| `--accent` | `#0284c7` | Aksen biru langit utama (CTA, fokus, status aktif) |
| `--accent-hover` | `#0369a1` | State hover tombol utama |
| `--accent-ink` | `#0369a1` | Teks aksen ber kontras tinggi di atas latar terang |
| `--positive-bg / --positive-ink` | `#ecfdf5` / `#047857` | Status selesai, ACC disetujui, dan pelunasan |
| `--warn-bg / --warn-ink` | `#fffbeb` / `#b45309` | Status menunggu ACC/DP dan peringatan |
| `--danger-bg / --danger-ink` | `#fef2f2` / `#b91c1c` | Validasi error dan status dibatalkan |

### Blok Gelap Kontras (*Royal Cobalt Band*)
Untuk section penekanan seperti pelacakan pesanan cepat (`#lacak-pesanan`), gunakan gradien `#061437 -> #0b235d -> #133b96` yang dilapisi vignette tepi gelap serta dua jenis kartu:
- Kartu informasi terang (`.ca-glass-light`): `rgba(255, 255, 255, 0.97)` dengan teks `#0f172a`.
- Kartu formulir gelap (`.ca-glass-dark`): `rgba(15, 23, 42, 0.50)` dengan `backdrop-filter: blur(16px)` dan input kontras tinggi `.ca-dark-input`.

---

## 4. Tipografi & Pasangan Font

Muat Google Fonts pada `<head>` di [public.blade.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/resources/views/layouts/public.blade.php#L9):

1. **Font Antarmuka (`--font-sans`):** `'Plus Jakarta Sans'` (bobot `400`, `500`, `600`, `700`, `800`).
2. **Aksen Editorial Italic (`--font-serif`):** `'Playfair Display'` italic (`600`, `700`) khusus untuk satu kata penekanan di brand wordmark (`Cindy <em>Advertising</em>`) atau headline section (`.ca-hero-italic`, `.font-italic-display`), berwarna `--accent`.
3. **Aksen Tulisan Tangan / Brush (`--font-brush`):** `'Caveat'` (`600`, `700`) untuk sub-aksen singkat di bawah headline hero (`.ca-brush-script`).
4. **Font Monospace (`--font-mono`):** `'IBM Plex Mono'` (`400`, `500`, `600`) wajib dengan `font-variant-numeric: tabular-nums` untuk kode pesanan (`ORD-2612-001`), nomor WhatsApp, rincian rupiah, tanggal, angka langkah, dan badge rating.

### Skala Tipografi
- **Hero Display (`.ca-hero-title`):** `clamp(28px, 3.6vw, 54px)`, `line-height: 1.12`, `font-weight: 800`, `letter-spacing: -0.03em`.
- **Sub-judul Section (`.ca-sec-h2` / `.ca-cobalt-title`):** `clamp(22px, 2.8vw, 36px)`, `line-height: 1.2`, `font-weight: 700`, `letter-spacing: -0.02em`.
- **Judul Halaman Sub-Rute (`.page-title` untuk `/order` & `/track`):** `clamp(24px, 3vw, 32px)`, `font-weight: 700`.
- **Judul Kartu (`.card-title` / `.ca-bento-title`):** `16px–16.5px`, `font-weight: 700`.
- **Body & Form Input:** `14px`, `line-height: 1.6`.
- **Meta & Caption:** `11.5px–13px`.

---

## 5. Latar Belakang Grafis & Vignette Halaman

Seluruh halaman publik maupun panel Filament admin (`/`, `/order`, `/track/{uuid}`, `/admin/login`, `/admin/*`) mewarisi kanvas studio bersama dari komponen [studio-backdrop.blade.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/resources/views/components/studio-backdrop.blade.php) (`position: fixed; inset: 0; z-index: 0; pointer-events: none;`) agar tepi kiri, kanan, dan sudut atas tidak terlihat polos sekaligus menjaga konten utama tetap menonjol:
1. `.ca-bg-mesh`: gradasi radial multi-titik warna sky-cobalt dengan animasi halus `caBgAuraDrift`.
2. `.ca-bg-grid`: pola kotak arsitektural `46px × 46px` pudar radial dari tengah ke tepi.
3. `.ca-bg-grain`: overlay static PNG (`public/images/bg-grain.png`) untuk tekstur kertas studio cetak.
4. `.ca-bg-halftone`: overlay static PNG (`public/images/bg-halftone.png`) bermasker horizontal pada sisi luar kiri-kanan.
5. `.ca-bg-flank` & `.ca-bg-rail`: ornamen vektor orbital cetak, kurva kontur, mistar registrasi, dan swatch palet warna Cindy Advertising di sudut atas dan margin luar layar lebar (`>= 1240px`).
6. `.ca-bg-vignette` & `.bg-reg-marks`: spotlight terang di tengah kanvas dengan vignette gelap lembut ke tepi luar serta tanda potong registrasi di keempat sudut.

Di luar kanvas utama:
- **Favicon 2D/3D Minimalis:** Menggunakan aset terpadu `public/favicon-32x32.png`, `public/favicon-16x16.png`, `public/apple-touch-icon.png`, `public/favicon.ico`, dan vektor `public/favicon.svg` di seluruh halaman publik serta panel Filament admin (`->favicon()`).
- **Ambient Weather Widget:** Komponen [weather-widget.blade.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/resources/views/components/weather-widget.blade.php) menampilkan cuaca lokal Sidoarjo secara asynchronous via Open-Meteo (cache 15 menit di `localStorage` + jam lokal WIB) dalam gaya glassmorphism.
- Header sub-rute (`.hero-band`) pada `/order` dan `/track/{uuid}` memakai radial sky highlight serta edge vignette lembut agar selaras dengan hero landing.
- Galeri (`.ca-gal-frame::after`) memakai vignette foto halus agar gambar menyatu ke bingkai putih.
- Panel Admin Filament (`.fi-body`, `.fi-simple-layout`, dan `.ca-hero` di [custom-styles.blade.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/resources/views/filament/custom-styles.blade.php)) turut menerapkan lapisan gradien vignette studio, grid `46px × 46px`, serta static PNG `bg-grain.png` & `bg-halftone.png` pada tema terang maupun gelap, disertai chart interaktif responsif (`.ca-chart-stage` + `.ca-chart-inspector` + tombol bulan yang dapat diklik pada batang maupun label) serta strip `Rekap total kas periodik` (hari ini, kemarin, minggu ini, minggu lalu, saldo kumulatif).

---

## 6. Tata Letak Responsif, Navbar, & Spacing

1. **Lebar Kontainer & Kapsul Navbar Kompak (Opsi 3.1):**
   - Kerangka global (`.container`, `.footer`) memakai `width: 100%; max-width: 1760px; margin: 0 auto;` dengan padding horizontal responsif `clamp(12px, 2.5vw, 40px)`.
   - Navbar `.topbar` di desktop (`>= 920px`) memakai kapsul kompak terpusat (`width: fit-content; min-width: min(820px, 100%); max-width: min(1040px, 100%)`) agar tidak meninggalkan ruang kosong berlebih di layar laptop, sementara pada mobile (`< 920px`) melebar penuh `100%`.
   - Halaman alur transaksi (`/order`, `/track`) menjaga keterbacaan kolom form dengan `.hero-band`, `.split-order` (`1fr` -> `minmax(0, 1fr) 340px`), dan `.split-track` (`1fr` -> `minmax(0, 1.35fr) minmax(0, 0.85fr)`) berlebar maksimal `1320px`.
   - Border elemen kartu, form input, dan tabel memakai ketebalan tegas `1.5px` (`--hairline: rgba(15, 23, 42, 0.16)`, `--ca-border-strong: rgba(15, 23, 42, 0.28)`).
2. **Navbar Floating Glass Pill (`.topbar`):**
   - Tanpa kotak ikon logo; gunakan wordmark murni `Cindy <em>Advertising</em>` + subjudul `Kemasan Custom & Sablon DTF`.
   - Navigasi tengah (`.nav-center`) hanya muncul di desktop (`>= 920px`).
   - Tombol aksi kanan `.nav-link` (`Pesan Sekarang`) wajib memakai `white-space: nowrap` agar tetap **1 baris utuh** pada layar HP `375px`.
3. **Mobile Sticky Bar (`.ca-mobile-sticky`):**
   Tampil hanya pada `<= 640px` di bawah layar sebagai akses cepat dua tombol (`Pesan Sekarang` dan `Lacak`), dengan `padding-bottom: 84px` pada `.footer` agar konten terbawah tidak tertutup.

---

## 7. Panduan Komponen Blade Siap Pakai

Gunakan class standar berikut di seluruh view publik baru maupun hasil pembaruan:

| Komponen | Class Blade | Catatan Implementasi |
| :--- | :--- | :--- |
| **Header Sub-Halaman** | `.hero-band`, `.page-meta`, `.page-title`, `.page-sub` | Dipakai di `/order` dan `/track` untuk pengenal konteks halaman |
| **Kartu Umum** | `.card`, `.ca-sweep-card`, `.card-header`, `.card-title`, `.card-sub` | Radius `16px`, padding `20px` (mobile) / `24px` (desktop), border `var(--hairline)`; tambahkan `.ca-sweep-card` hanya pada kartu non-dropdown |
| **Grid Kategori** | `.cat-grid`, `.cat-tile`, `.cat-tile.selected` | 2 kolom mobile, 5 kolom desktop; border & background `--sky-soft` saat dipilih |
| **Kontrol Formulir** | `.field`, `.label`, `.req`, `.input`, `.select`, `.textarea`, `.hint`, `.err` | Min height `40px`, radius `8px`, placeholder singkat agar tidak terpotong di `375px` |
| **Tombol** | `.btn`, `.btn-primary`, `.btn-dark`, `.btn-outline`, `.btn-positive`, `.btn-danger-ghost` | Ukuran `.btn-sm` / default / `.btn-lg`, tambahan `.btn-pill` (`999px`) atau `.btn-block`, wajib `white-space: nowrap` |
| **Status & Alert** | `.tag` (`-neutral`, `-info`, `-warn`, `-positive`, `-danger`), `.alert` (`-positive`, `-danger`, `-warn`, `-sky`) | Gunakan `tag` untuk status ringkas tanpa membungkus baris |
| **Stepper 6 Tahap** | `.stepper`, `.step`, `.step.done`, `.step.active`, `.step-num` | 1 kolom vertical di mobile, 6 kolom horizontal di desktop (`>= 720px`) |
| **Proof Sheet Mockup** | `.proof-sheet`, `.proof-frame`, `.proof-crop` (`.tl`, `.tr`, `.bl`, `.br`), `.mockup-img`, `.proof-meta` | Tanda potong sudut 10px khas percetakan untuk pratinjau desain |
| **Galeri & Promo Bar** | `.ca-gallery-grid`, `.ca-gal-card`, `.ca-gal-meta`, `.ca-gal-rate`, `.ca-promo-bar` | `.ca-gal-meta` memakai `flex-wrap: nowrap; align-items: flex-start` agar badge sejajar kanan; `.ca-promo-bar` memakai `flex-wrap: nowrap` |

---

## 8. Aturan Elemen Terlarang (*Zero-Clutter Guardrails*)

1. **Dilarang memakai em dash (`—`, `&mdash;`):** Seluruh pemisah di UI wajib memakai en dash (`–`, `&ndash;`).
2. **Dilarang memakai kata `Workshop` / `workshop`:** Seluruh penyebutan lokasi usaha di UI publik maupun admin menggunakan `Toko`, `gerai`, atau `percetakan`.
3. **Dilarang memakai titik biru dekoratif, label lokasi uppercase, & kapsul overlay gambar:** Elemen seperti `.ca-3d-float-dot`, `.ca-3d-float-badge`, `.ca-kicker`, `.ca-cobalt-pill`, maupun baris uppercase `Lokasi Percetakan ...` di atas judul promo tidak boleh dipakai lagi.
4. **Dilarang memakai karakter middot (`•`, `·`)** di seluruh halaman publik maupun admin; gunakan spasi, pemisah garis `|`, en dash `&ndash;`, atau koma `, ` sesuai konteks.
5. **Hindari pengulangan kata/label berlebihan** di dalam tombol dan kartu sempit mobile; pastikan badge/pill penting memiliki `white-space: nowrap; flex-shrink: 0;` dan kontainer header memakai `flex-wrap: wrap` bila judul panjang.

---

## 9. Design Effects: Light Sweep, Lenis, GSAP, Spring Physics, & Morphing Icon

1. **Light Sweep (Wajib di Semua Blade & UI):**
   - Efek pantulan cahaya specular dua pita (`rgba(255, 255, 255, 0.88)` + `rgba(56, 189, 248, 0.24)`) melalui pseudo-elemen `::after` saat hover pada tombol/kartu serta `::before` ambient sweep halus pada `.btn-glow`.
   - Halaman publik ([public-layout.css](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/public/css/public-layout.css) & [landing.css](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/public/css/landing.css)): diterapkan ke `.btn`, `.nav-link`, `.hero-band`, `.cat-tile`, `.proof-sheet`, `.ca-sweep-card`, serta kartu landing (`.ca-3d-stage`, `.ca-glass-light`, `.ca-glass-dark`, `.ca-bento-card`, `.ca-j-card`, `.ca-gal-card`, `.ca-editorial`, `.ca-promo-bar`).
   - Panel Admin Filament ([custom-styles.blade.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/resources/views/filament/custom-styles.blade.php)): diterapkan ke `.fi-btn`, `.fi-wi-stats-overview-stat`, `.ca-hero`, `.ca-card`, `.ca-stage-card`, `.ca-stage-pill`, dan `.ca-btn`. Jangan pasang `overflow: hidden` ke container `.card` yang berisi `<select>` atau `.fi-section` agar dropdown tidak terpotong.
   - Wordmark admin & publik bebas ikon logo dummy: gunakan wordmark tipografi `Cindy <em>Advertising</em>` (tanpa `.ca-brand-icon`).
2. **Spring Physics (Elastic Bounce):**
   - Token kurva pegas: `--ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1)` (`--ca-ease-spring` di panel admin) dan GSAP `back.out(1.35)` di landing page.
   - Diterapkan pada micro-interaction tombol/pil (hover lift + `:active scale(0.94)`), seleksi tile layanan (`.cat-tile.selected` dengan `@keyframes caSpringPop`), switch toggle kustom (`.ca-toggle-track` & `.ca-toggle-thumb`), sheet menu mobile (`.ca-mobile-drawer` dengan `@keyframes caSpringSheetIn`), panel revisi (`.ca-spring-sheet`), dan kartu bento/galeri.
3. **Morphing Icon (State Transition):**
   - Tombol hamburger menu mobile (`.ca-morph-burger`) bertransisi mulus menjadi tanda silang (`X`) melalui rotasi dan translasi garis SVG dengan `--ease-spring`.
   - Kontainer `.ca-morph-icon` (`.ca-icon-default` <-> `.ca-icon-active`) dipakai pada tombol salin (`Salin Tautan Nota`, `Salin info`, `Salin link`, `Salin teks`) dari ikon clipboard ke centang, serta pada tombol `Ajukan revisi` <-> `Tutup form revisi`.
4. **Lenis Smooth Scroll (Wajib di Semua Blade & UI):**
   - Dimuat lokal lewat [lenis-scripts.blade.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/resources/views/components/lenis-scripts.blade.php) (`public/vendor/lenis/lenis.min.js`, `data-navigate-once`), di-include pada `public.blade.php` dan hook `panels::body.end` di [AdminPanelProvider.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/app/Providers/Filament/AdminPanelProvider.php).
   - Wajib mengecualikan modal, dropdown panel, `<select>`, `<textarea>`, dan `[data-lenis-prevent]` melalui opsi `prevent`, serta menangani anchor `#hash` saat `livewire:navigated`. Hindari `html { scroll-behavior: smooth; }` di CSS agar tidak bentrok dengan Lenis.
   - **Smooth Page Transition (`@view-transition` + `#ca-nav-progress` + `.ca-page-leaving`/`.ca-page-entering`)**: disuntikkan via [lenis-scripts.blade.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/resources/views/components/lenis-scripts.blade.php) untuk seluruh halaman publik maupun panel Filament admin agar perpindahan antar halaman terasa halus dan segera membersihkan class animasi pada `animationend` sehingga `position: sticky` tetap berfungsi.
   - **Micro Sweep & Smooth Anchor Slider (`smoothSlideToTarget` + `.ca-section-arrive` + `.ca-arrival-beam`)**: tautan maupun tombol yang mengarah ke `#div` / `[data-scroll-target]` di halaman yang sama meluncur halus memakai easing eksponensial (`duration: 1.15s`) dengan `history.replaceState`, disertai pantulan mikro pada tombol yang diklik serta arrival halo & specular sweep lembut pada section tujuan setelah slider tiba.
5. **GSAP + ScrollTrigger (Khusus Landing Page):**
   - Dimuat lokal di [landing-page.blade.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/resources/views/livewire/public/landing-page.blade.php) (`public/vendor/gsap/*.min.js`) untuk timeline entrance hero, parallax `ScrollTrigger` `.ca-3d-img` dan `.ca-editorial-img`, serta stagger reveal antar kartu yang tersinkronisasi dengan `window.__caLenis` (`ScrollTrigger.update` & `gsap.ticker`) dan di-cleanup pada `livewire:navigating`.
6. **Aksesibilitas & Reduced Motion:**
   - Kurva easing standar: `--ease: cubic-bezier(0.22, 1, 0.36, 1)`, `--ease-expo: cubic-bezier(0.16, 1, 0.3, 1)`, dan `--ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1)`.
   - Saat `prefers-reduced-motion: reduce` aktif, amplitudo gerak GSAP & `lerp` Lenis diturunkan ke mode halus (bukan dimatikan paksa total) agar efek tetap aman tanpa memicu disorientasi.
   - Seluruh tombol interaktif wajib memiliki state `:focus-visible` dan input memiliki ring fokus `box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14)`.

---

## 10. Checklist Penerapan ke Halaman Blade Lain

Saat membuat atau merapikan file Blade baru (misalnya halaman katalog, detail produk, atau pembaruan `/order` dan `/track`):
1. Gunakan layout `#[Layout('layouts.public')]` atau `<x-layouts::public>` agar mewarisi token, font, background vignette, navbar, dan footer seragam.
2. Pastikan sudut pandang teks menyapa **pelanggan** secara langsung, mencantumkan alamat `{{ $shop->address }}` serta jam buka `Senin–Sabtu, 08.00–17.00 WIB` bila relevan.
3. Periksa hasil render pada viewport `1440×900` (desktop) dan `375×812` (mobile) untuk memastikan tombol navbar, pill badge, placeholder input, dan link footer tidak terpotong ataupun patah baris secara canggung.
4. Pastikan lolos `php vendor\bin\pint --test` dan `php artisan test` sebelum commit.
