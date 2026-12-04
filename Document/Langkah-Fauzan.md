# Langkah Eksekusi Fauzan (Master Runbook & Anti-Context-Loss Guide)

**Proyek:** UMKM Percetakan Kemasan Custom Berbasis Web — **Cindy Advertising (Sidoarjo)**  
**Penanggung Jawab Eksekusi Kode Tersisa:** Fauzan Alwahyu Utomo (`2424600054`)  
**Mitra UMKM:** Ibu Diana & Bapak Hermanto (Cindy Advertising, Sidoarjo; 4 tenaga kerja; 4–5 order/hari partai besar)  
**Dosen Pengampu:** Afifah Dwi Ramadhani, S.ST., M.Tr.T.  
**Target Penyelesaian:** Rampung minggu ini (Code Freeze, Uji Coba Mitra, Perbaikan Umpan Balik, Laporan Akhir <= 15 hal, Presentasi & Refleksi)  
**Baseline Git Saat Dokumen Ini Dibuat:** Branch `main` @ `3a1b109` (PR #4 Fondasi Laravel + PR #5 Seluruh Filament Resources & Halaman Publik Farrel sudah ter-merge dan CI hijau)

> **Cara Memakai Dokumen Ini di Sesi Baru / Setelah Context Window Penuh:**  
> Baca bagian **1 (Fakta Lingkungan & Aturan Keras)**, cek **Bagian 6 (Pelacak Progres)** untuk melihat fase terakhir yang berstatus `[ ]`, lalu langsung kerjakan fase berikutnya sesuai spesifikasi file, kontrak, dan perintah verifikasi pada bagian **3**. Setelah menyelesaikan satu fase, **wajib perbarui centang `[x]` dan catatan commit di Bagian 6**.

---

## 1. Fakta Lingkungan, Konteks Bisnis, & Aturan Keras (Jangan Dilanggar)

### 1.1. Lingkungan Lokal Mesin Windows Ini
- **Workspace Root:** `d:\File Kuliah\Semester 5\Praktikum Pemrograman Web dan Aplikasi\projek`
- **PHP 8.3.33 (Laragon):** `C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64\php.exe` (ekstensi `pdo_sqlite`, `sqlite3`, `intl`, `zip`, `mbstring`, `fileinfo`, `openssl`, `curl` aktif).
- **Composer 2.10.2 (Laragon):** `php C:\laragon\bin\composer\composer.phar` (gunakan `composer.phar` lewat `php` agar `cmd.exe` tidak menghapus karakter `^`).
- **Prefix PATH PowerShell untuk setiap perintah PHP/Artisan/Pint:**
  ```powershell
  $env:PATH = "C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64;" + $env:PATH
  ```
- **Framework & Database Terpasang:** Laravel Framework `11.57.2`, Filament `v3.3.58`, Livewire 3, SQLite (`database/database.sqlite` untuk runtime lokal; `:memory:` di `phpunit.xml` untuk pengujian otomatis).
- **GitHub CLI (`gh`):** Terpasang di `C:\Program Files\GitHub CLI\gh.exe`, login aktif sebagai `Gdihuntergd`.

### 1.2. Pembagian Peran Final Tim (Realokasi Minggu Penutupan)
1. **Muhammad Farrel Setiawan (`2424600036`):** Fondasi UI Filament (`OrderResource`, `RawMaterialResource`, `CashFlowResource`, `UserResource`, `ManageShopSettings`, custom `Dashboard`) dan halaman publik (`/order`, `/track/{uuid}`) **sudah selesai dan merged di PR #5 (`3a1b109`)**.
2. **Fauzan Alwahyu Utomo (`2424600054`):** Mengambil alih **seluruh pekerjaan kode tersisa** (Seeder & Factories 6 bulan, Landing Page tersentralisasi `/` + Lookup Tracking anti-IDOR, penutupan gap UX/peringatan piutang & WA cepat, perbaikan umpan balik uji coba mitra, dan finalisasi sinkronisasi dokumen teknis).
3. **Naufal Ridho Athallah (`2424600058`):** Fokus utama **Laporan Proyek Akhir (maks 15 halaman)**, slide presentasi 10 menit, dan **kode minor terisolasi** agar tetap memiliki riwayat commit kode pada basis Laravel (melindungi kelompok dari penalti rubrik Aspek 7 hingga 30%).

### 1.3. Aturan Keras & Guardrails (Anti-Salah-Arah)
1. **Branch Protection `origin/main`:** `main` dilindungi aturan wajib Pull Request + CI hijau + Review Approval. **Jangan pernah** mencoba push langsung ke `main` atau mem-bypass branch protection (`--admin`, `--force`). Selalu bekerja pada feature branch dan ajukan PR.
2. **File Terlarang Disentuh:** **Jangan pernah membaca, mengubah, atau meng-commit file `.env`**. Jangan meninggalkan file sementara (`.phpunit.result.cache`, log, render PNG) di root workspace.
3. **Zona File Naufal (Jangan Ditimpa Tanpa Koordinasi):**
   - Biarkan `app/Helpers/WaTemplateHelper.php` sebagai jatah PR kode minor Naufal (hook `OrderUiHelper::buildWhatsAppPayload()` sudah siap otomatis memanggil `WaTemplateHelper::forOrder($order, $shop)` bila kelas tersebut hadir, dan memiliki *fallback* bawaan jika belum ada).
   - Catatan: jika hingga batas waktu H-1 sebelum demo Naufal belum sempat membuat PR tersebut, baru konfirmasi ke Fauzan sebelum mengisinya.
4. **Pertahankan Arsitektur & Desain UI Farrel (`3a1b109`):**
   - **JANGAN** membongkar custom Dashboard (`app/Filament/Pages/Dashboard.php` + `resources/views/filament/pages/dashboard.blade.php`) menjadi `ChartWidget` Chart.js. Dashboard *sky-blue* sudah teruji dan lolos CI.
   - **JANGAN** menambah tabel database baru untuk Landing Page. Pertahankan tepat **8 tabel inti SQLite** (`users`, `raw_materials`, `orders`, `order_items`, `order_revisions`, `order_payments`, `cash_flows`, `shop_settings`).
   - **Styling Publik Wajib Self-Contained CSS:** `resources/views/layouts/public.blade.php` menggunakan CSS variabel self-contained (`--bg: #f4f8fc`, `--surface: #ffffff`, `--accent: #0284c7`, `--text: #0f172a`, font `DM Sans` & `IBM Plex Mono`) **tanpa** bergantung pada kompilasi kelas Tailwind tambahan (lihat commit `d7ab706`). Landing Page wajib memakai desain variabel CSS yang sama agar serasi 100% dan langsung tampil rapi tanpa `npm run build`.
5. **Keamanan Data & Anti-IDOR:**
   - Seluruh data contoh di Factories/Seeder wajib **fiktif/anonim** (jangan pernah menaruh data keuangan asli Cindy Advertising di repositori).
   - Kotak **"Lacak Pesanan"** di Landing Page (`/`) **dilarang** membuka pesanan hanya dari `order_code` berurutan (`ORD-2612-001`). Wajib verifikasi **Kode Pesanan + 4 digit terakhir Nomor WA pelanggan** (atau menempel langsung token UUID v4) sebelum redirect ke `/track/{uuid}`.
6. **Kualitas Kode:** Setiap selesai satu fase kode, wajib jalankan `php vendor\bin\pint` dan `php artisan test`, lalu bersihkan `.phpunit.result.cache` dan `storage/framework/testing/disks` sebelum commit.

---

## 2. Peta Codebase Saat Ini (`main` @ `3a1b109`)

Komponen yang **sudah tersedia dan lulus test** (tidak perlu dibuat ulang):
- **Core Backend (PR #4):**
  - `app/Enums/*` (8 enum termasuk `ServiceCategory::STIKER`, `OrderStatus` 6 tahap + `CANCELLED`)
  - `app/Models/*` (8 model Eloquent + `ShopSetting::current()`, `Order::normalizeWhatsApp()`, accessor `total_paid`, `remaining_balance`, `payment_status_label`)
  - `app/Policies/*` (RBAC `OWNER` vs `ADMIN`, blokir *hard delete* order, kunci edit/hapus baris kas otomatis)
  - `app/Services/*` (`OrderService`, `PaymentService`, `RevisionService`, `InventoryService`, `FinanceAnalyticsService`)
  - `app/Http/Controllers/FileController.php` (upload JPG/PNG/WEBP <= 2 MB + proteksi *path traversal*)
- **Admin Filament & Halaman Publik (PR #5):**
  - `app/Filament/Pages/Dashboard.php` & `ManageShopSettings.php`
  - `app/Filament/Resources/{Order,RawMaterial,CashFlow,User}Resource.php` + 3 Relation Managers (`Items`, `Payments`, `Revisions`) + `OrderUiHelper.php`
  - `app/Livewire/Public/{PublicOrderForm,OrderTracker}.php`
  - `resources/views/layouts/public.blade.php`, `resources/views/livewire/public/*`, `resources/views/filament/*`
- **Test Suite Saat Ini:**
  - `tests/Feature/CoreBackendTest.php`
  - `tests/Feature/Filament/AdminAndPublicUiTest.php`
  - `tests/Feature/Filament/RawMaterialResourceTest.php`

---

## 3. Rencana Eksekusi Bertahap (Fase A sampai Fase F)

Kerjakan berurutan dari **Fase A** hingga **Fase F**. Jangan melompati verifikasi sebelum berpindah fase.

---

### Fase A — Persiapan Branch Kerja & Verifikasi Baseline
**Tujuan:** Memastikan `main` lokal bersih, seluruh tes baseline dari PR #4 + PR #5 lulus di mesin ini, dan pekerjaan baru terisolasi pada branch khusus.

**Langkah:**
1. Pastikan berada di branch `main` terbaru (`git checkout main && git pull --ff-only origin main`).
2. Buat branch kerja baru:
   ```powershell
   git checkout -b feat/fauzan-landing-seeder-polish
   ```
3. Jalankan baseline test suite:
   ```powershell
   $env:PATH = "C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64;" + $env:PATH
   php artisan test
   ```

**Kriteria Selesai (Done):**
- Semua test existing (`CoreBackendTest`, `AdminAndPublicUiTest`, `RawMaterialResourceTest`) lulus 100% tanpa error.

---

### Fase B — Model Factories & `DatabaseSeeder` Data Contoh Realistis Lintas 6 Bulan (Prioritas #1 / Modul 4)
**Tujuan:** Memenuhi Modul 4 pedoman (`Seeder` dan `Factory`) serta mengisi dashboard, grafik 6 bulan, proporsi 4 layanan, daftar stok menipis, dan skenario demo agar hidup dan realistis dengan data 100% fiktif/anonim.

**File yang Dibuat / Diperbarui:**
1. `database/factories/RawMaterialFactory.php`
2. `database/factories/OrderFactory.php` (termasuk state helper seperti `cancelled()`, `fromClientLink()`, `inStage(OrderStatus)`)
3. `database/factories/OrderItemFactory.php` (menghasilkan struktur JSON `specs` valid sesuai `ServiceCategory`: `CUP`, `PLASTIK`, `DTF_BAJU`, `STIKER`)
4. `database/factories/OrderRevisionFactory.php`
5. `database/factories/OrderPaymentFactory.php`
6. `database/factories/CashFlowFactory.php`
7. `database/seeders/DatabaseSeeder.php` (diperluas secara **idempoten** — jika data demo sudah ada, tidak menduplikasi akun/setting/seed inti).

**Komposisi Data Contoh Wajib di `DatabaseSeeder` (100% Anonim):**
- **Akun Default (tetap sama dengan `README.md`):**
  - `owner@cindyadv.local` / `owner123` (`OWNER` — Ibu Diana)
  - `admin@cindyadv.local` / `admin123` (`ADMIN` — Admin Operasional)
- **`ShopSetting::current()`:** Cindy Advertising, Sidoarjo, Jawa Timur, nomor WA contoh `6281234567890`, rekening contoh.
- **Bahan Baku (`raw_materials`, minimal 8 item mencakup 4 kategori):**
  - Minimal **3 item dalam status Menipis** (`stock_qty <= min_stock`), misal: `Cup 16oz Oval` (stok 80, min 150), `Plastik Kresek 20x35 Putih` (stok 65, min 100), `Stiker Vinyl A3+` (stok 18, min 30).
  - Minimal **5 item dalam status Aman** (`stock_qty > min_stock`), mencakup Cup 12oz/14oz, Plastik 15x30, Kaos Polos Cotton Combed 30s, Stiker Chromo A3+.
- **Pesanan (`orders`, minimal 32 pesanan tersebar merata di 6 bulan terakhir):**
  - Mencakup keempat produk nyata Cindy Advertising (`CUP`, `PLASTIK`, `DTF_BAJU`, `STIKER`) dengan `specs` JSON valid sesuai kontrak blueprint.
  - Distribusi status lengkap untuk uji seluruh tab filter `OrderResource`:
    - `PENDING_REVIEW` (3 order dari `CLIENT_LINK` — siap didemokan konfirmasi harga)
    - `WAITING_ACC_PAYMENT` (4 order: termasuk minimal 1 order `WAITING_ACC` dengan mockup contoh siap demo ACC/Revisi di `/track/{uuid}`, dan 1 order `REVISION_REQUESTED` agar muncul di tab `Revisi Desain`)
    - `PRODUCTION_QUEUE` (3 order, `stock_deducted = true`)
    - `IN_PROGRESS` (3 order, `stock_deducted = true`)
    - `READY_FOR_PICKUP` (3 order: 2 lunas, 1 masih `Kurang Rp...` untuk uji peringatan piutang!)
    - `COMPLETED` (14+ order tersebar di 5–6 bulan terakhir untuk mengisi grafik tren 6 bulan)
    - `CANCELLED` (2 order: 1 batal belum bayar, 1 batal sudah bayar + tercatat `EXPENSE` kategori `Refund Pembatalan` di `cash_flows`)
  - **Pembayaran (`order_payments`) & Arus Kas (`cash_flows`):**
    - Setiap `OrderPayment` **wajib memiliki pasangan baris `INCOME` di `cash_flows`** (`order_payment_id` terisi, `date` diselaraskan dengan `paid_at` bulan bersangkutan agar grafik 6 bulan akurat!).
    - Tambahkan pengeluaran operasional manual bulanan (6 bulan) di `cash_flows` (kategori: `Kulakan Bahan`, `Tinta Sablon & Obat Afdruk`, `Film & Powder DTF`, `Kertas & Laminasi Stiker`, `Listrik, Air & Operasional`) dengan nominal realistis sehingga **Laba Bersih positif dan grafik 6 bulan proporsional**.
- **File Gambar Contoh Lokal (Opsional/Ringan):** Jika order contoh memiliki `current_mockup_url` atau `logo_url`, pastikan file PNG placeholder kecil ikut disalin/dibuat saat seed ke disk `local_uploads` (atau path yang tervalidasi) agar pratinjau gambar di `/track/{uuid}` tidak pecah saat demo.

**Verifikasi Fase B:**
- Tambahkan test di `tests/Feature/CoreBackendTest.php` (atau `tests/Feature/SeederTest.php`) yang memverifikasi:
  1. `$this->seed()` menghasilkan >= 30 orders lintas 6 bulan, mencakup semua 4 kategori layanan (`CUP`, `PLASTIK`, `DTF_BAJU`, `STIKER`), minimal 2 bahan stok menipis, dan setiap `OrderPayment` memiliki `CashFlow` `INCOME`.
  2. Menjalankan `$this->seed()` dua kali berturut-turut tetap aman/idempoten tanpa duplikasi data.
- Jalankan `php vendor\bin\pint` dan `php artisan test`.
- Commit: `feat(seeder): add model factories and 6-month anonymized demo seeder for Cindy Advertising`.

---

### Fase C — Landing Page Tersentralisasi (`/`) & Lookup Tracking Anti-IDOR
**Tujuan:** Menjadikan `/` sebagai pintu masuk utama Cindy Advertising yang menyatukan katalog 4 layanan, CTA pemesanan mandiri (`/order`), pelacakan pesanan cepat yang aman dari celah IDOR, dan akses internal ke panel Admin/Owner (`/admin`).

**File yang Dibuat / Diperbarui:**
1. `app/Livewire/Public/LandingPage.php`
   - Mengambil profil dinamis dari `ShopSetting::current()`.
   - Menyediakan aksi Livewire `trackOrder()`:
     - Mendukung **2 input verifikasi aman**:
       - `order_code` (contoh `ORD-2612-001`, case-insensitive, auto-trim) + `phone_last4` (4 digit terakhir nomor WA pelanggan).
       - Alternatif cepat: jika pengguna menempelkan langsung **UUID v4** (`Str::isUuid(...)`) pada input kode, langsung arahkan ke `/track/{uuid}` jika ditemukan.
     - Logika validasi anti-IDOR:
       - Normalisasi `order_code` ke uppercase.
       - Cari order berdasarkan `order_code`, cocokkan 4 digit terakhir `Order::normalizeWhatsApp($order->customer_wa)` dengan `phone_last4`.
       - Jika tidak ditemukan ATAU 4 digit WA tidak cocok, kembalikan **satu pesan error generik yang sama** (*"Pesanan tidak ditemukan atau 4 digit terakhir nomor WhatsApp tidak cocok."*) agar tidak membocorkan apakah kode pesanan ada atau tidak!
       - Jika cocok, redirect ke `route('public.track', ['uuid' => $order->uuid])`.
2. `resources/views/livewire/public/landing-page.blade.php`
   - Memakai `#[Layout('layouts.public')]` dengan **CSS variabel self-contained** (`--bg`, `--surface`, `--accent`, `--text`, `DM Sans`, `IBM Plex Mono`) selaras dengan `/order` dan `/track/{uuid}`.
   - Bagian halaman (ringkas, bersih, mobile-first `375px` hingga desktop `1280px+`):
     1. **Hero Section:** Badge lokasi (`Sidoarjo, Jawa Timur`), headline lugas solusi percetakan kemasan custom & sablon Cindy Advertising, tombol primer **"Pesan Sekarang"** (`url('/order')`), tombol sekunder **"Chat WhatsApp"** (`https://wa.me/{shop_wa}`).
     2. **Kartu Lacak Pesanan Cepat (Anti-IDOR):** Form `Kode Pesanan` + `4 Digit Terakhir WA` (dengan keterangan bahwa pelanggan juga dapat menempel langsung tautan/UUID) + tombol **"Lacak Pesanan"**.
     3. **Katalog 4 Layanan Utama (Grid 2x2 Desktop / 1 Kolom Mobile):**
        - Gelas Cup Sablon (`?category=CUP`)
        - Plastik Kemasan & Sablon (`?category=PLASTIK`)
        - Sablon DTF Baju (`?category=DTF_BAJU`)
        - Stiker Custom (`?category=STIKER`)
        - Setiap kartu menampilkan ringkasan spesifikasi yang dilayani (ukuran/bahan/potongan) dan tautan **"Pesan Layanan Ini"** yang mengarah ke `/order?category=...`.
     4. **Alur Pemesanan Singkat (4 Langkah):** Kirim Pesanan -> Preview & ACC Mockup -> Produksi -> Ambil / Kirim.
     5. **Info Workshop & Akses Internal:** Alamat & tombol Google Maps (dari `ShopSetting::current()`), info jam/kontak, serta tautan rapi **"Masuk Panel Admin / Owner"** menuju `/admin`.
3. `app/Livewire/Public/PublicOrderForm.php`:
   - Pada `mount()`, dukung query opsional `?category=CUP|PLASTIK|DTF_BAJU|STIKER` agar klik kartu layanan di Landing Page langsung memilih kategori tersebut secara otomatis di `/order`!
4. `resources/views/layouts/public.blade.php`:
   - Ubah tautan brand logo dari `url('/order')` menjadi `url('/')` (Beranda).
   - Rapikan topbar agar menampilkan navigasi ringkas & responsif HP: `Beranda` (`/`), `Pesan Baru` (`/order`), dan tautan halus `Admin` (`/admin`).
5. `routes/web.php`:
   - Ubah `Route::get('/')` dari `redirect('/admin')` menjadi `Route::get('/', LandingPage::class)->name('public.home');`.
6. **Perbarui & Tambah Feature Tests:**
   - Perbarui `test_root_route_redirects_to_admin_panel` di `tests/Feature/CoreBackendTest.php` menjadi pengujian Landing Page (`GET /` -> `200 OK`, memuat nama toko `Cindy Advertising`, tautan `/order`, dan tautan `/admin`).
   - Tambahkan `tests/Feature/PublicLandingAndLookupTest.php` untuk menguji:
     1. `GET /` merender 4 layanan, tautan `/order`, `/admin`, dan info dinamis `ShopSetting`.
     2. Lookup dengan `order_code` + 4 digit terakhir WA **benar** -> redirect ke `/track/{uuid}`.
     3. Lookup dengan `order_code` benar + 4 digit WA **salah** -> ditolak dengan error generik (anti-IDOR, tidak bocor UUID).
     4. Lookup dengan `order_code` tidak ada -> ditolak dengan pesan error generik yang sama.
     5. Lookup dengan UUID valid -> redirect ke `/track/{uuid}`.
     6. `GET /order?category=STIKER` langsung menginisialisasi item pertama ke `STIKER`.

**Verifikasi Fase C:**
- Jalankan `php vendor\bin\pint` dan `php artisan test`.
- Commit: `feat(public): add centralized landing page with anti-IDOR order lookup at root`.

---

### Fase D — Penutupan Gap Fungsional Filament (Peringatan Piutang & UX WA Cepat)
**Tujuan:** Menutup 2 celah kecil antara implementasi PR #5 dan spesifikasi `Document/system_blueprint.md` Bagian 3.1, 3.4, dan 4.3.

**File yang Diperbarui:**
1. `app/Filament/Resources/OrderResource/Pages/EditOrder.php` & `app/Filament/Resources/OrderResource.php` (`makeAdvanceStatusTableAction`):
   - **Peringatan Sisa Tagihan (`remaining_balance > 0`):**
     - Pada form modal `advanceStage` / `advanceStatus`: tampilkan `Placeholder` peringatan kuning mencolok apabila pesanan masih memiliki `remaining_balance > 0` (menyebutkan nominal `Kurang Rp...`).
     - Saat status berhasil dinaikkan ke `READY_FOR_PICKUP` sementara `remaining_balance > 0`, kirim notifikasi `warning` (bukan sekadar `success` polos) yang mengingatkan pengelola bahwa masih ada sisa tagihan sebesar `Rp...` sebelum barang diserahkan.
     - Saat mencoba menaikkan status ke `COMPLETED` sementara `remaining_balance > 0`, tampilkan peringatan tegas atau minta pelunasan terlebih dahulu (periksa aturan blueprint Bagian 3.4: `COMPLETED` = *"Barang telah diserahkan dan pembayaran telah lunas"* — blokir jika `remaining_balance > 0` dengan pesan jelas agar memakai tombol `+ Bayar -> Isi Sisa Tagihan` dulu!).
   - **Akses Cepat Generator WA pasca Buat Order / Naikkan Status:**
     - Pada `CreateOrder.php`: setelah `createFromAdmin()` berhasil, kirim `Notification::make()->success()` berisi tombol aksi **`Buka WhatsApp Pelanggan`** (`$waPayload['wa_url']`, open in new tab) dan **`Salin / Lihat Tracking`** agar admin langsung 1 klik mengirim pesan WA tanpa kehilangan alur.
     - Pada `EditOrder.php` dan `OrderResource.php` setelah status berhasil berubah: sertakan tombol aksi **`Kirim Info via WhatsApp`** langsung pada notifikasi Filament (mengarah ke `OrderUiHelper::buildWhatsAppPayload($updated)['wa_url']` di tab baru).
2. **Tambah Test Verifikasi:**
   - Tambahkan kasus test di `tests/Feature/Filament/AdminAndPublicUiTest.php` yang memastikan:
     1. Order yang belum lunas (`remaining_balance > 0`) menampilkan peringatan pada `READY_FOR_PICKUP` dan tertolak masuk `COMPLETED` sebelum dilunasi; setelah dilunasi via `payRemainingBalance`, berhasil masuk `COMPLETED`.
     2. Pembuatan order di `CreateOrder` dan perpindahan status tidak error serta menghasilkan payload WA valid.

**Verifikasi Fase D:**
- Jalankan `php vendor\bin\pint` dan `php artisan test`.
- Commit: `feat(orders): enforce payment checks on pickup/completion and add quick WA notification links`.

---

### Fase E — Quality Gate, Uji Manual HP/PC, & Pull Request ke `main`
**Tujuan:** Memastikan seluruh sistem stabil, bersih, dan ter-merge resmi ke `main` dengan CI GitHub Actions hijau.

**Langkah:**
1. Jalankan format & seluruh test suite:
   ```powershell
   $env:PATH = "C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64;" + $env:PATH
   php vendor\bin\pint --test
   php artisan test
   ```
2. Bersihkan artefak sementara sebelum cek Git:
   ```powershell
   Remove-Item -Force ".phpunit.result.cache" -ErrorAction SilentlyContinue
   Remove-Item -Recurse -Force "storage\framework\testing\disks" -ErrorAction SilentlyContinue
   git status --short
   ```
3. Uji manual lokal (`php artisan migrate:fresh --seed` -> `php artisan serve`) di browser PC & simulasi HP (`375px` DevTools):
   - Cek `/` (Landing Page, 4 layanan, kotak Lacak Pesanan anti-IDOR, link `/order` & `/admin`).
   - Cek `/order` (pesan Stiker & Cup tanpa login) dan `/track/{uuid}` (ACC/Revisi + `404` UUID acak).
   - Cek `/admin` sebagai `owner@cindyadv.local` (4 KPI, grafik 6 bulan terisi, stok menipis tampil, Arus Kas & Manajemen User terbuka) dan sebagai `admin@cindyadv.local` (Arus Kas & User tersembunyi + `403` saat akses URL langsung).
   - Cek 6 skenario kritis blueprint (idempotensi stok, payment ledger + `Isi Sisa Tagihan`, revisi terkunci di `PRODUCTION_QUEUE`, soft cancel + refund, RBAC, upload/UUID).
4. Push branch `feat/fauzan-landing-seeder-polish` ke `origin` dan buat PR ke `main` via `gh pr create`.
5. Pastikan CI `verify` pada PR **PASS**, lalu minta Farrel atau Naufal approve & merge ke `main`.

---

### Fase F — Koordinasi Naufal, Uji Coba Mitra Cindy Advertising (Kunjungan 2), & Finalisasi Minggu Ini
**Tujuan:** Menuntaskan seluruh 8 produk luaran pedoman `.docx` agar siap presentasi & penilaian.

1. **PR Kode Minor Naufal (Wajib untuk Rubrik Aspek 7):**
   - Arahkan Naufal menarik `main` terbaru, membuat branch `feat/naufal-wa-helper-docs`, dan membuat PR berisi:
     - `app/Helpers/WaTemplateHelper.php` (metode `public static function forOrder(Order $order, ?ShopSetting $shop = null): string` yang otomatis dipanggil `OrderUiHelper`).
     - Pembaruan `README.md` (menghapus catatan status Minggu 3 yang sudah selesai, menambahkan rute `/` Landing Page dan cara uji cepat).
     - Optimasi minor copywriting/pesan validasi Bahasa Indonesia bila diperlukan.
2. **Kunjungan Uji Coba Kedua ke Cindy Advertising (Ibu Diana, Bapak Hermanto, & Karyawan):**
   - Jalankan aplikasi lokal dengan data contoh dari Seeder di **HP dan PC**.
   - Ajak pemilik & karyawan mencoba langsung: Landing Page, pesan mandiri `/order`, input cepat admin, pembayaran cicilan + `Isi Sisa Tagihan`, pemotongan stok otomatis, dan rekap Laba Bersih Owner.
   - Catat minimal **3–4 umpan balik nyata**, ambil **foto dokumentasi uji coba**, dan minta **tanda tangan fisik/persetujuan Lampiran C**.
3. **Perbaikan Umpan Balik Mitra (Skor 4 Rubrik Aspek 4):**
   - Terapkan perbaikan nyata berdasarkan masukan Cindy Advertising dalam commit/PR tersendiri (`fix(feedback): ...`).
4. **Ambil Tangkapan Layar Aktual (untuk Bab V.5.3 Laporan):**
   - Screenshot Landing Page `/` (PC & HP), `/order`, `/track/{uuid}`, Dashboard Owner `/admin` (PC & HP dengan grafik 6 bulan terisi), Manajemen Pesanan + Quick Payment, Stok Bahan Baku, dan Arus Kas.
5. **Finalisasi Dokumen & Laporan Akhir (Maksimal 15 Halaman):**
   - Selaraskan [system_blueprint.md](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/Document/system_blueprint.md) dan [team_workflow.md](file:///d:/File%20Kuliah/Semester%205/Praktikum%20Pemrograman%20Web%20dan%20Aplikasi/projek/Document/team_workflow.md) dengan: Landing Page `/`, tema *sky-blue* & custom Dashboard, serta realokasi peran akhir.
   - Naufal (bersama Fauzan) memperbarui `Document/Laporan-Proyek-Akhir/build_laporan_proyek.py` untuk mengisi Bab V.5.3 (tangkapan layar aktual), Bab VI Tabel 6.2 (umpan balik nyata & perbaikan), Lampiran C bertanda tangan, lalu generate ulang `.docx` dan `.pdf` serta pastikan total halaman **<= 15 halaman**.
   - Siapkan **Slide Presentasi 10 menit**, **3 lembar Refleksi Individu** (1 halaman per mahasiswa: Farrel, Fauzan, Naufal), **Peer Assessment**, dan lakukan 1x gladi bersih demo 4,5 menit offline.

---

## 4. Kontrak Data & Struktur JSON `specs` (Referensi Cepat Saat Menulis Factory & Landing Page)

Selalu ikuti struktur kunci JSON berikut pada `order_items.specs`:
- `CUP`: `['size' => '16oz', 'cupType' => 'Oval', 'colorCount' => 1, 'lidType' => 'Flat']` (`cupType`: `Datar` | `Oval`)
- `PLASTIK`: `['size' => '20x35', 'plasticColor' => 'Putih Susu', 'colorCount' => 1, 'sides' => '1 Sisi']` (`sides`: `1 Sisi` | `2 Sisi`)
- `DTF_BAJU`: `['apparelType' => 'Kaos', 'bringOwnApparel' => false, 'printArea' => 'A3', 'sizeBreakdown' => 'M:10, L:15, XL:5']`
- `STIKER`: `['material' => 'Vinyl', 'size' => 'Bulat 5cm (A3+)', 'cutType' => 'Kiss-Cut', 'lamination' => 'Glossy']`
- `LAINNYA`: `['customNotes' => '...']`

---

## 5. Checklist Kepatuhan Rubrik Penilaian (Target Skor 4 Semua Aspek)

| Aspek (Bobot) | Kondisi Saat Ini | Yang Harus Dituntaskan Minggu Ini |
| :--- | :--- | :--- |
| 1. Penggalian Informasi (15%) | Wawancara 16 Nov 2026 & catatan lapangan sudah rapi. | Lengkapi tanda tangan/foto bukti izin Lampiran C dari Cindy Advertising. |
| 2. Analisis & Rancangan (15%) | ERD 8 tabel, mockup, 5 kebutuhan prioritas sudah siap. | Selaraskan deskripsi Landing Page & tema *sky-blue* di blueprint/laporan. |
| 3. Aplikasi (25%) | Backend + Filament + Publik sudah jalan & CI hijau. | **Fase B (Seeder/Factories 6 bulan)**, **Fase C (Landing Page + Lookup anti-IDOR)**, **Fase D (Peringatan piutang & WA cepat)**, update `README.md`. |
| 4. Uji Coba & Umpan Balik (10%) | Belum dilaksanakan. | Kunjungan 2 ke Cindy Advertising + commit perbaikan nyata (`fix(feedback): ...`) + foto bukti. |
| 5. Laporan Akhir (10%) | Draft 14 halaman sudah jadi. | Isi Bab V.5.3 (screenshot), Bab VI (uji coba), Lampiran C; jaga total <= 15 hal. |
| 6. Presentasi & Demo (10%) | Panduan skrip 10+5 menit sudah siap. | Buat slide presentasi & 1x gladi bersih demo offline dari `migrate:fresh --seed`. |
| 7. Kontribusi & Refleksi (15%) | Fauzan & Farrel sudah punya commit Laravel; Naufal belum. | Pastikan Naufal merge 1 PR kode minor (`WaTemplateHelper` + `README.md`) + 3 refleksi individu + *peer assessment*. |

---

## 6. Pelacak Progres & Log Checkpoint (Perbarui Setiap Selesai 1 Fase)

| Fase | Status | Branch / Commit / PR | Catatan Singkat |
| :--- | :---: | :--- | :--- |
| **Baseline** (`main` PR #4 + PR #5) | `[x]` | `main` @ `3a1b109` | Lokal sudah sinkron fast-forward ke `origin/main`; siap buat branch baru. |
| **Fase A** — Branch & Baseline Test | `[x]` | `feat/fauzan-landing-seeder-polish` | Branch dibuat dari `main` @ `3a1b109`; baseline `php artisan test` lulus **16 passed (224 assertions)**. |
| **Fase B** — Factories & Seeder 6 Bulan | `[x]` | `feat(seeder)` @ `74afb1c` | 6 Model Factories, 9 bahan baku (3 menipis), 35 order anonim 6 bulan, & arus kas lengkap teruji (18 passed). |
| **Fase C** — Landing Page `/` & Anti-IDOR Lookup | `[x]` | `feat(public)` @ `41239c2` | Background crossfade 4 foto kurasi, galeri hover zoom, kartu layanan `?category=`, lookup `order_code` + 4 digit WA (23 passed). |
| **Fase D** — Peringatan Piutang & WA Cepat | `[x]` | `feat(orders)` @ `614a88a` | Peringatan modal/notifikasi di `READY_FOR_PICKUP`, blokir `COMPLETED` belum lunas, & tombol WA/track cepat (24 passed). |
| **Fase E** — Pint, Test, Uji HP/PC, & PR ke `main` | `[x]` | `PR #6` (CI `verify` PASS) | Pint & 24 PHPUnit (323 assertions) lulus; PR #6 terbuka ke `main` (belum di-merge untuk uji manual localhost). |
| **Fase F** — PR Naufal, Uji Coba Mitra, & Finalisasi Laporan | `[ ]` | — | Kunjungan 2 Cindy Advertising, `fix(feedback)`, laporan final <= 15 hal, slide, refleksi. |
