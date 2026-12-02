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
                'subtitle' => 'Sablon gelas minuman datar maupun oval untuk kedai kopi, teh, dan boba.',
                'specs' => ['12oz – 22oz', 'Datar & Oval', 'Flat / Dome / Sealer'],
                'tag' => 'Terlaris UMKM Minuman',
            ],
            [
                'code' => ServiceCategory::PLASTIK->value,
                'title' => 'Plastik Kemasan & Kresek',
                'subtitle' => 'Cetak logo rapi pada plastik takeaway, kresek toko, hingga kemasan pouch.',
                'specs' => ['15x30 – 25x40 cm', '1 atau 2 Sisi', 'Tinta Tahan Gesek'],
                'tag' => 'Partai Kecil & Besar',
            ],
            [
                'code' => ServiceCategory::DTF_BAJU->value,
                'title' => 'Sablon DTF Baju',
                'subtitle' => 'Cetak full-color tajam untuk kaos komunitas, hoodie, polo, atau bawa bahan sendiri.',
                'specs' => ['Logo Dada / A4 / A3', 'Bisa Bawa Baju', 'Warna Solid'],
                'tag' => 'Tanpa Minimal Ribet',
            ],
            [
                'code' => ServiceCategory::STIKER->value,
                'title' => 'Stiker Custom A3+',
                'subtitle' => 'Label kemasan makanan, botol minuman, dan segel produk dengan cutting presisi.',
                'specs' => ['Chromo / Vinyl / Transparan', 'Kiss-Cut & Die-Cut', 'Glossy / Doff'],
                'tag' => 'Siap Tempel',
            ],
        ];

        $galleryItems = [
            [
                'image' => asset('images/landing/gallery-1.jpg'),
                'title' => 'Sablon Cup Oval 16oz',
                'caption' => 'Tinta hitam pekat, tahan embun minuman dingin.',
                'badge' => 'Cup Oval',
            ],
            [
                'image' => asset('images/landing/gallery-2.jpg'),
                'title' => 'Paper Cup + Lid Custom',
                'caption' => 'Sablon dua warna presisi untuk kedai kopi.',
                'badge' => 'Paper Cup',
            ],
            [
                'image' => asset('images/landing/gallery-3.jpg'),
                'title' => 'Sablon Cup 2 Warna Vertikal',
                'caption' => 'Kontras merah & putih tajam di gelas bening.',
                'badge' => '2 Warna',
            ],
            [
                'image' => asset('images/landing/gallery-4.jpg'),
                'title' => 'Sablon Cup Karakter Full',
                'caption' => 'Detail garis halus untuk brand minuman kekinian.',
                'badge' => 'Custom Logo',
            ],
        ];

        return view('livewire.public.landing-page', [
            'shop' => $shop,
            'shopWa' => $shopWa,
            'waConsultUrl' => $waConsultUrl,
            'services' => $services,
            'galleryItems' => $galleryItems,
        ])->title("{$shop->shop_name} — Percetakan Kemasan Custom & Sablon DTF");
    }
}
