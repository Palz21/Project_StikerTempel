<?php

namespace Tests\Feature;

use App\Enums\ServiceCategory;
use App\Enums\UserRole;
use App\Livewire\Public\LandingPage;
use App\Models\ShopSetting;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PublicLandingAndLookupTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_four_services_dynamic_shop_info_and_entry_links(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Jalan Wadung Asri No.141, Sidoarjo, Jawa Timur, Indonesia')
            ->assertSee('Senin–Sabtu, 08.00–17.00 WIB');

        ShopSetting::current()->update([
            'shop_name' => 'Cindy Advertising Sidoarjo',
            'address' => 'Jl. Majapahit No. 88, Sidoarjo',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Cindy Advertising Sidoarjo')
            ->assertSee('Jl. Majapahit No. 88, Sidoarjo')
            ->assertSee('Gelas Cup Sablon')
            ->assertSee('Plastik Kemasan')
            ->assertSee('Sablon DTF Baju')
            ->assertSee('Stiker Custom A3+')
            ->assertSee('hero-3d-packaging.webp')
            ->assertSee('public-layout.css')
            ->assertSee('landing.css')
            ->assertSee('vendor/lenis/lenis.min.js')
            ->assertSee('vendor/gsap/gsap.min.js')
            ->assertSee('wire:navigate')
            ->assertSee('ca-nav-progress')
            ->assertSee('ca-section-arrive')
            ->assertSee('ca-arrival-beam')
            ->assertSee('favicon-32x32.png')
            ->assertSee('data-ca-weather')
            ->assertSee('bg-halftone-flanks')
            ->assertSee('ca-bg-flank-tl')
            ->assertSee('ca-bg-rail-left')
            ->assertSee('Cek Status Pesanan')
            ->assertSee('ca-spec-chip')
            ->assertSee('ca-j-step')
            ->assertSee('/order?category=STIKER')
            ->assertSee('/admin')
            ->assertSee('Portal Staf / Admin')
            ->assertDontSee('•')
            ->assertDontSee('·')
            ->assertDontSee('—')
            ->assertDontSee('&mdash;')
            ->assertDontSee('Lokasi Percetakan')
            ->assertDontSee('ca-3d-float-dot')
            ->assertDontSee('ca-3d-float-badge')
            ->assertDontSee('Cup, Plastik, DTF')
            ->assertDontSee('ca-kicker')
            ->assertDontSee('ca-cobalt-pill')
            ->assertDontSee('Pantau Produksi dan Pembayaran Tanpa Login')
            ->assertDontSee('Mitra Kemasan Bisnis Anda')
            ->assertDontSee('Masuk Panel Admin / Owner')
            ->assertDontSee('Workshop')
            ->assertDontSee('workshop');
    }

    public function test_order_lookup_succeeds_with_matching_order_code_and_last4_whatsapp(): void
    {
        $order = app(OrderService::class)->createFromAdmin(
            ['customer_name' => 'Pelanggan Lookup', 'customer_wa' => '081234567890'],
            [['category' => ServiceCategory::CUP->value, 'item_name' => 'Cup 16oz', 'qty' => 100, 'unit_price' => 1000]]
        );

        Livewire::test(LandingPage::class)
            ->set('order_code', strtolower($order->order_code))
            ->set('phone_last4', '7890')
            ->call('trackOrder')
            ->assertHasNoErrors()
            ->assertRedirect(route('public.track', ['uuid' => $order->uuid]));
    }

    public function test_order_lookup_rejects_wrong_last4_or_unknown_code_with_same_generic_error(): void
    {
        $order = app(OrderService::class)->createFromAdmin(
            ['customer_name' => 'Pelanggan Rahasia', 'customer_wa' => '081299994321'],
            [['category' => ServiceCategory::STIKER->value, 'item_name' => 'Stiker Vinyl', 'qty' => 20, 'unit_price' => 15000]]
        );

        $wrongWa = Livewire::test(LandingPage::class)
            ->set('order_code', $order->order_code)
            ->set('phone_last4', '0000')
            ->call('trackOrder')
            ->assertNoRedirect()
            ->get('lookupError');

        $unknownCode = Livewire::test(LandingPage::class)
            ->set('order_code', 'ORD-9999-999')
            ->set('phone_last4', '4321')
            ->call('trackOrder')
            ->assertNoRedirect()
            ->get('lookupError');

        $this->assertNotNull($wrongWa);
        $this->assertSame($wrongWa, $unknownCode);
    }

    public function test_order_lookup_accepts_direct_uuid_and_rejects_unknown_uuid(): void
    {
        $order = app(OrderService::class)->createFromClientLink(
            ['customer_name' => 'Klien UUID', 'customer_wa' => '085611112222'],
            [['category' => ServiceCategory::PLASTIK->value, 'item_name' => 'Plastik 20x35', 'qty' => 500]]
        );

        Livewire::test(LandingPage::class)
            ->set('order_code', $order->uuid)
            ->call('trackOrder')
            ->assertHasNoErrors()
            ->assertRedirect(route('public.track', ['uuid' => $order->uuid]));

        Livewire::test(LandingPage::class)
            ->set('order_code', '00000000-0000-0000-0000-000000000000')
            ->call('trackOrder')
            ->assertNoRedirect()
            ->assertSet('lookupError', 'Pesanan tidak ditemukan atau 4 digit terakhir nomor WhatsApp tidak cocok.');
    }

    public function test_public_order_form_preselects_category_from_query_parameter(): void
    {
        $this->get('/order?category=DTF_BAJU')
            ->assertOk()
            ->assertSee('ca-toggle-track')
            ->assertSee('ca-toggle-thumb');

        $this->get('/order?category=STIKER')
            ->assertOk()
            ->assertSee('Bahan stiker')
            ->assertSee('Jenis cutting')
            ->assertSee('Ambil Sendiri di Toko')
            ->assertSee('ca-sweep-card')
            ->assertSee('cat-tile-icon')
            ->assertSee('pickup-info-box')
            ->assertSee('summary-item-list')
            ->assertSee('ca-morph-burger')
            ->assertSee('ca-mobile-drawer')
            ->assertSee('Kembali ke Beranda')
            ->assertDontSee('•')
            ->assertDontSee('·')
            ->assertDontSee('—')
            ->assertDontSee('&mdash;')
            ->assertDontSee('Workshop')
            ->assertDontSee('workshop');
    }

    public function test_order_tracker_and_owner_dashboard_render_optimized_components(): void
    {
        $order = app(OrderService::class)->createFromAdmin(
            ['customer_name' => 'Pelanggan Tracking', 'customer_wa' => '081234560001'],
            [['category' => ServiceCategory::CUP->value, 'item_name' => 'Cup 16oz', 'qty' => 250, 'unit_price' => 1000]]
        );

        $this->get(route('public.track', ['uuid' => $order->uuid]))
            ->assertOk()
            ->assertSee('stage-guide')
            ->assertSee('Salin Tautan Nota')
            ->assertSee('Salin info')
            ->assertSee('ca-morph-icon')
            ->assertDontSee('•')
            ->assertDontSee('·')
            ->assertDontSee('—')
            ->assertDontSee('Workshop')
            ->assertDontSee('workshop');

        $owner = User::factory()->create([
            'role' => UserRole::OWNER,
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->get('/admin')
            ->assertOk()
            ->assertSee('ca-chart-inspector')
            ->assertSee('ca-chart-stage')
            ->assertSee('ca-stage-strip')
            ->assertSee('ca-period-grid')
            ->assertSee('ca-popout-dialog')
            ->assertSee('ca-bg-flank-tl')
            ->assertSee('ca-bg-rail-left')
            ->assertSee('Pesanan Bulan Ini')
            ->assertSee('Rincian Arus Kas')
            ->assertSee('Rekap total kas periodik')
            ->assertSee('data-ca-weather')
            ->assertSee('favicon-32x32.png')
            ->assertSee('ca-nav-progress')
            ->assertDontSee('ca-brand-icon')
            ->assertDontSee('•')
            ->assertDontSee('·')
            ->assertDontSee('—')
            ->assertDontSee('Workshop')
            ->assertDontSee('workshop');

        $admin = User::factory()->create([
            'role' => UserRole::ADMIN,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Antrean tahap produksi')
            ->assertSee('Pesanan terbaru')
            ->assertSee('ca-card-fill')
            ->assertDontSee('ca-brand-icon')
            ->assertDontSee('Workshop')
            ->assertDontSee('workshop');
    }
}
