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

            $this->redirectRoute('public.track', ['uuid' => $order->uuid]);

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

        $this->redirectRoute('public.track', ['uuid' => $order->uuid]);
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
                'subtitle' => 'Sablon gelas minuman datar maupun oval dengan hasil tajam untuk brand minuman.',
                'specs' => ['12oz hingga 22oz', 'Datar dan Oval', 'Tutup Flat atau Dome'],
                'tag' => 'Terlaris',
                'featured' => true,
            ],
            [
                'code' => ServiceCategory::PLASTIK->value,
                'title' => 'Plastik Kemasan',
                'subtitle' => 'Cetak logo rapi pada plastik takeaway, kresek toko, serta kemasan usaha.',
                'specs' => ['15x30 hingga 25x40', '1 atau 2 Sisi', 'Tinta Tahan Gesek'],
                'tag' => 'Partai Besar',
                'featured' => false,
            ],
            [
                'code' => ServiceCategory::DTF_BAJU->value,
                'title' => 'Sablon DTF Baju',
                'subtitle' => 'Cetak full-color solid untuk kaos komunitas, hoodie, polo, atau bawa bahan sendiri.',
                'specs' => ['Logo Dada / A4 / A3', 'Bisa Bawa Baju', 'Warna Tajam'],
                'tag' => 'Fleksibel',
                'featured' => false,
            ],
            [
                'code' => ServiceCategory::STIKER->value,
                'title' => 'Stiker Custom A3+',
                'subtitle' => 'Label produk makanan, botol, dan segel kemasan dengan potongan presisi.',
                'specs' => ['Chromo atau Vinyl', 'Kiss-Cut & Die-Cut', 'Glossy atau Doff'],
                'tag' => 'Siap Tempel',
                'featured' => false,
            ],
        ];

        $advantages = [
            [
                'icon' => 'shield',
                'title' => 'Pesan Tanpa Login',
                'desc' => 'Pelanggan langsung mengisi spesifikasi atau memantau status memakai kode nota dan 4 digit WA.',
            ],
            [
                'icon' => 'sparkles',
                'title' => 'ACC & Revisi Desain',
                'desc' => 'Pratinjau mockup diperiksa bersama sebelum naik cetak agar tidak terjadi kesalahan produksi.',
            ],
            [
                'icon' => 'receipt',
                'title' => 'Nota Digital Terukur',
                'desc' => 'Riwayat DP, cicilan, serta sisa tagihan tercatat akurat menggantikan nota kertas manual.',
            ],
            [
                'icon' => 'device',
                'title' => 'Responsif di Semua Layar',
                'desc' => 'Nyaman diakses dari ponsel pintar, tablet, maupun komputer dengan tata letak yang lega.',
            ],
        ];

        $galleryItems = [
            [
                'image' => asset('images/landing/gallery-1.jpg'),
                'title' => 'Sablon Cup Oval 16oz',
                'caption' => 'Tinta pekat dan tahan embun minuman dingin.',
                'badge' => 'Cup Oval',
                'rating' => '4.9',
            ],
            [
                'image' => asset('images/landing/gallery-2.jpg'),
                'title' => 'Paper Cup dan Dome Lid',
                'caption' => 'Sablon dua warna rapi untuk gerai kopi.',
                'badge' => 'Paper Cup',
                'rating' => '5.0',
            ],
            [
                'image' => asset('images/landing/gallery-3.jpg'),
                'title' => 'Sablon Cup Dua Warna',
                'caption' => 'Kontras merah putih tajam di gelas bening.',
                'badge' => '2 Warna',
                'rating' => '4.9',
            ],
            [
                'image' => asset('images/landing/gallery-4.jpg'),
                'title' => 'Cup Karakter Full Print',
                'caption' => 'Detail garis halus untuk brand minuman.',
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
        ])->title("{$shop->shop_name} — Percetakan Kemasan Custom & Sablon DTF");
    }
}
