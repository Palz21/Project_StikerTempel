<?php

namespace Tests\Feature;

use App\Enums\CashFlowType;
use App\Enums\ServiceCategory;
use App\Models\CashFlow;
use App\Models\RawMaterial;
use App\Services\FinanceAnalyticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SelectiveCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_analytics_trend_is_cached_with_ttl_and_auto_expires(): void
    {
        Cache::flush();

        CashFlow::create([
            'type' => CashFlowType::INCOME,
            'category' => 'Pembayaran Order',
            'amount' => 500_000,
            'description' => 'Order awal',
            'date' => now(),
        ]);

        $analytics = app(FinanceAnalyticsService::class);
        $first = $analytics->monthlyTrend(6);
        $this->assertTrue(Cache::has('analytics:monthly_trend:6'));
        $this->assertSame(500_000, end($first['income']));

        // Direct DB insert bypasses model hook to verify cache hit while within TTL
        DB::table('cash_flows')->insert([
            'type' => CashFlowType::INCOME->value,
            'category' => 'Pembayaran Order',
            'amount' => 250_000,
            'description' => 'Insert langsung',
            'date' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $cached = $analytics->monthlyTrend(6);
        $this->assertSame(500_000, end($cached['income']));

        // After 11 minutes (> 600s TTL), cache expires automatically and fresh total is loaded
        $this->travel(11)->minutes();
        $refreshed = $analytics->monthlyTrend(6);
        $this->assertSame(750_000, end($refreshed['income']));
    }

    public function test_cash_flow_model_change_invalidates_analytics_cache_and_stock_is_never_cached(): void
    {
        Cache::flush();

        $analytics = app(FinanceAnalyticsService::class);
        $analytics->monthlyTrend(6);
        $this->assertTrue(Cache::has('analytics:monthly_trend:6'));

        CashFlow::create([
            'type' => CashFlowType::EXPENSE,
            'category' => 'Kulakan Bahan',
            'amount' => 100_000,
            'description' => 'Beli tinta',
            'date' => now(),
        ]);

        $this->assertFalse(Cache::has('analytics:monthly_trend:6'));

        // Transactional stock reads are never cached
        $material = RawMaterial::create([
            'name' => 'Stiker Vinyl A3+',
            'category' => ServiceCategory::STIKER,
            'stock_qty' => 50,
            'min_stock' => 20,
            'unit' => 'lembar',
        ]);
        $material->decrement('stock_qty', 15);
        $this->assertSame(35, RawMaterial::findOrFail($material->id)->stock_qty);
    }
}
