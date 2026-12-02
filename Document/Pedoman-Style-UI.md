# Pedoman Style UI & Blade — Cindy Advertising

Dokumen ini menjadi acuan tunggal untuk perancangan antarmuka, token visual, tata letak responsif, motion, copywriting, serta konvensi penulisan komponen Blade di seluruh halaman web **Cindy Advertising** (publik maupun panel admin).

---

## 1. Prinsip & Sudut Pandang Produk

1. **Pelanggan sebagai Subjek Utama:** Seluruh halaman publik (`/`), formulir pemesanan (`/order`), dan pelacakan (`/track`) ditujukan untuk **pelanggan** (pemilik usaha kuliner, brand minuman, UMKM retail, komunitas). **Cindy Advertising** diposisikan sebagai penyedia jasa percetakan, bukan pengguna sistem.
2. **Sapaan Langsung & Bebas Jargon Internal:** Gunakan sapaan langsung (**"Anda"** / **"Usaha Anda"**). Hindari istilah teknis pengembangan atau proses internal dapur seperti `UUID v4`, `anti-IDOR`, `database`, atau `aliran kas`.
3. **Bahasa Profesional Non-Workshop:** Hindari kata `Workshop` atau `workshop`. Gunakan istilah bisnis yang lebih representatif seperti `gerai`, `tim produksi`, `percetakan`, atau `lokasi usaha`.
4. **Identitas Usaha Baku (Sinkron dengan `ShopSetting`):**
   - Nama Usaha: `Cindy Advertising`
   - Alamat: `Jalan Wadung Asri No.141, Sidoarjo, Jawa Timur, Indonesia`
   - Jam Operasional: `Senin–Sabtu, 08.00–17.00 WIB`
5. **Pemisahan Akses Staf:** Halaman utama dan navbar tidak menampilkan tombol/tautan login staf yang menonjol. Tautan `Portal Staf / Admin` (`/admin`) hanya diletakkan secara halus pada baris sekunder di footer.

---

## 2. Arsitektur CSS & Kompilasi

Seluruh halaman publik memakai **CSS modular mandiri** di dalam [public.blade.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/resources/views/layouts/public.blade.php) serta `<style>` lokal per komponen apabila dibutuhkan oleh halaman spesifik (seperti [landing-page.blade.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/resources/views/livewire/public/landing-page.blade.php)).

- **Dilarang bergantung pada class utilitas Tailwind yang belum terkompilasi** pada view publik agar tampilan selalu konsisten meskipun tanpa build step Vite saat development lokal atau CI.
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

Semua halaman publik mewarisi 3 lapisan `.bg-canvas` (`position: fixed; inset: 0; z-index: -1`) dari [public.blade.php](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/resources/views/layouts/public.blade.php#L73-L114) agar kanvas luar tidak terlihat putih polos:
1. `.bg-mesh`: gradasi radial multi-titik warna langit dan biru lembut dengan animasi halus `caAuraDrift`.
2. `.bg-grid`: pola kotak arsitektural `46px × 46px` dengan `mask-image` radial agar memudar ke tepi.
3. `.bg-vignette`: vignette tepi lembut untuk mengarahkan fokus ke konten utama di tengah.

---

## 6. Tata Letak Responsif, Navbar, & Spacing

1. **Lebar Kontainer Dinamis (Fullscreen dengan Margin Tepi):**
   - Halaman utama & kerangka global (`.topbar`, `.container`, `.footer`): `width: 100%; max-width: 1760px; margin: 0 auto;` dengan padding horizontal responsif `clamp(12px, 2.5vw, 40px)`.
   - Halaman alur transaksi (`/order`, `/track`) menjaga keterbacaan kolom form dengan `.hero-band`, `.split-order` (`1fr` -> `minmax(0, 1fr) 340px`), dan `.split-track` (`1fr` -> `minmax(0, 1.35fr) minmax(0, 0.85fr)`) berlebar maksimal `1320px`.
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
| **Kartu Umum** | `.card`, `.card-header`, `.card-title`, `.card-sub` | Radius `16px`, padding `20px` (mobile) / `24px` (desktop), border `var(--hairline)` |
| **Grid Kategori** | `.cat-grid`, `.cat-tile`, `.cat-tile.selected` | 2 kolom mobile, 5 kolom desktop; border & background `--sky-soft` saat dipilih |
| **Kontrol Formulir** | `.field`, `.label`, `.req`, `.input`, `.select`, `.textarea`, `.hint`, `.err` | Min height `40px`, radius `8px`, placeholder singkat agar tidak terpotong di `375px` |
| **Tombol** | `.btn`, `.btn-primary`, `.btn-dark`, `.btn-outline`, `.btn-positive`, `.btn-danger-ghost` | Ukuran `.btn-sm` / default / `.btn-lg`, tambahan `.btn-pill` (`999px`) atau `.btn-block`, wajib `white-space: nowrap` |
| **Status & Alert** | `.tag` (`-neutral`, `-info`, `-warn`, `-positive`, `-danger`), `.alert` (`-positive`, `-danger`, `-warn`, `-sky`) | Gunakan `tag` untuk status ringkas tanpa membungkus baris |
| **Stepper 6 Tahap** | `.stepper`, `.step`, `.step.done`, `.step.active`, `.step-num` | 1 kolom vertical di mobile, 6 kolom horizontal di desktop (`>= 720px`) |
| **Proof Sheet Mockup** | `.proof-sheet`, `.proof-frame`, `.proof-crop` (`.tl`, `.tr`, `.bl`, `.br`), `.mockup-img`, `.proof-meta` | Tanda potong sudut 10px khas percetakan untuk pratinjau desain |
| **Galeri & Promo Bar** | `.ca-gallery-grid`, `.ca-gal-card`, `.ca-gal-meta`, `.ca-gal-rate`, `.ca-promo-bar` | `.ca-gal-meta` memakai `flex-wrap: nowrap; align-items: flex-start` agar badge sejajar kanan; `.ca-promo-bar` memakai `flex-wrap: nowrap` |

---

## 8. Aturan Elemen Terlarang (*Zero-Clutter Guardrails*)

1. **Dilarang memakai titik biru dekoratif & kapsul overlay gambar:** Elemen seperti `.ca-3d-float-dot`, `.ca-3d-float-badge`, `.ca-kicker`, dan `.ca-cobalt-pill` tidak boleh dipakai lagi di kartu, kicker, maupun gambar utama.
2. **Dilarang memakai karakter middot (`•`, `·`)** sebagai pemisah teks di landing page atau elemen baru; gunakan spasi, pemisah garis `|`, atau tata letak kolom grid/flex (`gap`). *(Catatan: apabila melakukan pembaruan pada `order-tracker.blade.php` atau `public-order-form.blade.php`, ganti `<span>·</span>` yang tersisa dengan `|` atau gap).*
3. **Hindari pengulangan kata/label berlebihan** di dalam tombol dan kartu sempit mobile; pastikan badge/pill penting memiliki `white-space: nowrap; flex-shrink: 0;` dan kontainer header memakai `flex-wrap: wrap` bila judul panjang.

---

## 9. Motion & Aksesibilitas

- **Kurva Easing Baku:** `--ease: cubic-bezier(0.22, 1, 0.36, 1)` dan `--ease-expo: cubic-bezier(0.16, 1, 0.3, 1)`.
- **Scroll Reveal (`.ca-reveal`):** Kelas pembantu `.js-motion` hanya aktif ketika JavaScript dan `IntersectionObserver` tersedia; elemen muncul bertahap lewat `.ca-delay-1` sampai `.ca-delay-4` (`0.06s`–`0.24s`).
- **Reduced Motion:** Wajib mematikan animasi slide, float, spin, mesh drift, dan transisi reveal di dalam `@media (prefers-reduced-motion: reduce)`.
- **Kontras & Fokus:** Seluruh tombol interaktif wajib memiliki state `:focus-visible` dan input memiliki ring fokus `box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14)`.

---

## 10. Checklist Penerapan ke Halaman Blade Lain

Saat membuat atau merapikan file Blade baru (misalnya halaman katalog, detail produk, atau pembaruan `/order` dan `/track`):
1. Gunakan layout `#[Layout('layouts.public')]` atau `<x-layouts::public>` agar mewarisi token, font, background vignette, navbar, dan footer seragam.
2. Pastikan sudut pandang teks menyapa **pelanggan** secara langsung, mencantumkan alamat `{{ $shop->address }}` serta jam buka `Senin–Sabtu, 08.00–17.00 WIB` bila relevan.
3. Periksa hasil render pada viewport `1440×900` (desktop) dan `375×812` (mobile) untuk memastikan tombol navbar, pill badge, placeholder input, dan link footer tidak terpotong ataupun patah baris secara canggung.
4. Pastikan lolos `php vendor\bin\pint --test` dan `php artisan test` sebelum commit.
