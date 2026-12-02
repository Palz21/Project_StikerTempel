<?php

namespace App\Livewire\Public;

use App\Enums\ServiceCategory;
use App\Models\Order;
use App\Models\ShopSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class LandingPage extends Component
{
    public string $order_code = '';

    public string $phone_last4 = '';

    public ?string $lookupError = null;

    public function trackOrder(): void
    {
        $this->lookupError = null;
        $this->resetValidation();

        $rawInput = trim($this->order_code);
        $last4 = preg_replace('/\D+/', '', trim($this->phone_last4)) ?? '';

        if ($rawInput === '') {
            $this->addError('order_code', 'Masukkan kode pesanan atau token UUID pelacakan.');

            return;
        }

        // Allow pasting full tracking URL or raw UUID v4 directly
        if (str_contains($rawInput, '/track/')) {
            $rawInput = trim((string) Str::afterLast($rawInput, '/track/'), " \t\n\r\0\x0B/");
        }

        if (Str::isUuid($rawInput)) {
            $order = Order::query()->where('uuid', $rawInput)->first();

            if ($order === null) {
                $this->lookupError = 'Pesanan tidak ditemukan atau 4 digit terakhir nomor WhatsApp tidak cocok.';

                return;
            }

            $this->redirectRoute('public.track', ['uuid' => $order->uuid], navigate: true);

            return;
        }

        if (strlen($last4) !== 4) {
            $this->addError('phone_last4', 'Masukkan tepat 4 digit terakhir nomor WhatsApp pemesan.');

            return;
        }

        $normalizedCode = strtoupper($rawInput);
        $order = Order::query()
            ->whereRaw('UPPER(order_code) = ?', [$normalizedCode])
            ->first();

        if ($order === null) {
            $this->lookupError = 'Pesanan tidak ditemukan atau 4 digit terakhir nomor WhatsApp tidak cocok.';

            return;
        }

        $normalizedWa = Order::normalizeWhatsApp((string) $order->customer_wa);
        $expectedLast4 = strlen($normalizedWa) >= 4 ? substr($normalizedWa, -4) : $normalizedWa;

        if ($expectedLast4 === '' || ! hash_equals($expectedLast4, $last4)) {
            $this->lookupError = 'Pesanan tidak ditemukan atau 4 digit terakhir nomor WhatsApp tidak cocok.';

            return;
        }

        $this->redirectRoute('public.track', ['uuid' => $order->uuid], navigate: true);
    }

    public function render(): View
    {
        $shop = ShopSetting::current();
        $shopWa = Order::normalizeWhatsApp($shop->whatsapp_number);
        $consultText = "Halo Tim {$shop->shop_name}, saya ingin konsultasi pemesanan kemasan custom atau sablon.";
        $waConsultUrl = "https://wa.me/{$shopWa}?text=".rawurlencode($consultText);

        $services = [
            [
                'code' => ServiceCategory::CUP->value,
                'title' => 'Gelas Cup Sablon',
                'subtitle' => 'Sablon gelas minuman datar maupun oval dengan tinta pekat yang tajam untuk brand kopi dan minuman kekinian.',
                'specs' => ['12oz hingga 22oz', 'Datar dan Oval', 'Tutup Flat atau Dome'],
                'tag' => 'Terlaris',
                'featured' => true,
            ],
            [
                'code' => ServiceCategory::PLASTIK->value,
                'title' => 'Plastik Kemasan',
                'subtitle' => 'Cetak logo toko pada plastik takeaway, kresek usaha, dan kemasan makanan agar lebih berkesan di tangan pembeli.',
                'specs' => ['15x30 hingga 25x40', '1 atau 2 Sisi', 'Tinta Tahan Gesek'],
                'tag' => 'Hemat Grosir',
                'featured' => false,
            ],
            [
                'code' => ServiceCategory::DTF_BAJU->value,
                'title' => 'Sablon DTF Baju',
                'subtitle' => 'Sablon kaos komunitas, seragam staf, hoodie, atau totebag dengan warna solid. Bisa pesan kaos dari kami atau bawa bahan sendiri.',
                'specs' => ['Logo Dada / A4 / A3', 'Bisa Bawa Baju', 'Warna Tajam'],
                'tag' => 'Full Color',
                'featured' => false,
            ],
            [
                'code' => ServiceCategory::STIKER->value,
                'title' => 'Stiker Custom A3+',
                'subtitle' => 'Label kemasan botol, toples makanan, dan segel kotak dengan potongan kiss-cut atau die-cut yang presisi.',
                'specs' => ['Chromo atau Vinyl', 'Kiss-Cut & Die-Cut', 'Glossy atau Doff'],
                'tag' => 'Siap Tempel',
                'featured' => false,
            ],
        ];

        $advantages = [
            [
                'icon' => 'shield',
                'title' => 'Langsung Pesan Tanpa Bikin Akun',
                'desc' => 'Cukup isi formulir pemesanan dan nomor WhatsApp aktif Anda – cepat, praktis, tanpa proses registrasi yang berbelit.',
            ],
            [
                'icon' => 'sparkles',
                'title' => 'Cek & Revisi Mockup Sebelum Cetak',
                'desc' => 'Kami kirimkan simulasi desain terlebih dahulu supaya posisi logo, ukuran, dan warna benar-benar sesuai keinginan Anda.',
            ],
            [
                'icon' => 'receipt',
                'title' => 'Rincian Harga & Pembayaran Jelas',
                'desc' => 'Total biaya, nominal DP yang sudah masuk, dan sisa tagihan tersaji rapi pada halaman nota pesanan Anda.',
            ],
            [
                'icon' => 'device',
                'title' => 'Konsultasi Bahan & Ukuran',
                'desc' => 'Masih ragu memilih ketebalan plastik, ukuran oz cup, atau jenis stiker? Tim kami siap memberi rekomendasi sesuai anggaran Anda.',
            ],
        ];

        $galleryItems = [
            [
                'image' => asset('images/landing/gallery-1.webp'),
                'title' => 'Sablon Cup Oval 16oz',
                'caption' => 'Tinta pekat dan tahan embun untuk minuman dingin.',
                'badge' => 'Cup Oval',
                'rating' => '4.9',
            ],
            [
                'image' => asset('images/landing/gallery-2.webp'),
                'title' => 'Paper Cup & Dome Lid',
                'caption' => 'Sablon dua warna rapi untuk gerai kopi dan teh.',
                'badge' => 'Paper Cup',
                'rating' => '5.0',
            ],
            [
                'image' => asset('images/landing/gallery-3.webp'),
                'title' => 'Sablon Cup Dua Warna',
                'caption' => 'Kontras warna solid dan tajam di gelas bening.',
                'badge' => '2 Warna',
                'rating' => '4.9',
            ],
            [
                'image' => asset('images/landing/gallery-4.webp'),
                'title' => 'Cup Karakter Full Print',
                'caption' => 'Detail garis halus menjaga karakter brand minuman Anda.',
                'badge' => 'Custom',
                'rating' => '4.9',
            ],
        ];

        return view('livewire.public.landing-page', [
            'shop' => $shop,
            'shopWa' => $shopWa,
            'waConsultUrl' => $waConsultUrl,
            'services' => $services,
            'advantages' => $advantages,
            'galleryItems' => $galleryItems,
        ])->title("{$shop->shop_name} – Percetakan Kemasan Custom & Sablon DTF");
    }
}
