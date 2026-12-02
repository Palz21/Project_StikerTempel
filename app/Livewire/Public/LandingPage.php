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
        $consultText = "Halo Admin {$shop->shop_name}, saya ingin konsultasi pemesanan kemasan custom / sablon.";
        $waConsultUrl = "https://wa.me/{$shopWa}?text=".rawurlencode($consultText);

        $services = [
            [
                'code' => ServiceCategory::CUP->value,
                'title' => 'Gelas Cup Sablon',
                'subtitle' => 'Sablon gelas minuman datar & oval presisi untuk kedai kopi, teh, dan boba.',
                'specs' => ['12oz – 22oz', 'Datar & Oval', 'Flat / Dome Lid'],
                'tag' => 'Terlaris',
                'featured' => true,
            ],
            [
                'code' => ServiceCategory::PLASTIK->value,
                'title' => 'Plastik Kemasan',
                'subtitle' => 'Cetak logo tajam pada plastik takeaway, kresek toko, dan kemasan usaha.',
                'specs' => ['15x30 – 25x40', '1 atau 2 Sisi', 'Tinta Kuat'],
                'tag' => 'Partai Besar',
                'featured' => false,
            ],
            [
                'code' => ServiceCategory::DTF_BAJU->value,
                'title' => 'Sablon DTF Baju',
                'subtitle' => 'Cetak full-color untuk kaos komunitas, hoodie, polo, atau bawa bahan sendiri.',
                'specs' => ['Dada / A4 / A3', 'Bawa Baju Sendiri', 'Full Color'],
                'tag' => 'Fleksibel',
                'featured' => false,
            ],
            [
                'code' => ServiceCategory::STIKER->value,
                'title' => 'Stiker Custom A3+',
                'subtitle' => 'Label produk makanan, botol, dan segel kemasan dengan cutting kiss/die-cut.',
                'specs' => ['Chromo / Vinyl', 'Kiss & Die-Cut', 'Glossy / Doff'],
                'tag' => 'Siap Tempel',
                'featured' => false,
            ],
        ];

        $advantages = [
            [
                'icon' => 'shield',
                'title' => 'Tanpa Login Pelanggan',
                'desc' => 'Cukup isi formulir pemesanan atau tempel kode nota & 4 digit WA untuk lacak status.',
            ],
            [
                'icon' => 'sparkles',
                'title' => 'ACC & Revisi Mockup',
                'desc' => 'Cek desain v1/v2 langsung sebelum masuk mesin cetak agar hasil tidak meleset.',
            ],
            [
                'icon' => 'receipt',
                'title' => 'Riwayat Bayar Jelas',
                'desc' => 'DP, cicilan, dan sisa tagihan tercatat rapi menggantikan nota kertas manual.',
            ],
            [
                'icon' => 'device',
                'title' => 'Nyaman di HP & PC',
                'desc' => 'Dirancang responsif untuk akses cepat pelanggan maupun tim workshop di lapangan.',
            ],
        ];

        $galleryItems = [
            [
                'image' => asset('images/landing/gallery-1.jpg'),
                'title' => 'Sablon Cup Oval 16oz',
                'caption' => 'Tinta hitam pekat, tahan embun dingin.',
                'badge' => 'Cup Oval',
                'rating' => '4.9',
            ],
            [
                'image' => asset('images/landing/gallery-2.jpg'),
                'title' => 'Paper Cup + Dome Lid',
                'caption' => 'Sablon 2 warna rapi untuk kedai kopi.',
                'badge' => 'Paper Cup',
                'rating' => '5.0',
            ],
            [
                'image' => asset('images/landing/gallery-3.jpg'),
                'title' => 'Sablon Cup 2 Warna',
                'caption' => 'Kontras merah & putih tajam di gelas bening.',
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
