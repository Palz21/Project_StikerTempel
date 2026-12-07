<?php

namespace Tests\Feature;

use App\Enums\CashFlowType;
use App\Enums\DesignStatus;
use App\Enums\OrderStatus;
use App\Enums\ServiceCategory;
use App\Enums\UserRole;
use App\Models\CashFlow;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Models\OrderRevision;
use App\Models\RawMaterial;
use App\Models\User;
use App\Services\FinanceAnalyticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_six_month_anonymized_dataset_and_is_idempotent(): void
    {
        $this->seed();
        $initialOrdersCount = Order::query()->count();
        $initialMaterialsCount = RawMaterial::query()->count();
        $initialCashFlowsCount = CashFlow::query()->count();

        // Running seeder a second time must remain idempotent
        $this->seed();

        $this->assertSame($initialOrdersCount, Order::query()->count());
        $this->assertSame($initialMaterialsCount, RawMaterial::query()->count());
        $this->assertSame($initialCashFlowsCount, CashFlow::query()->count());

        // Baseline accounts & roles
        $this->assertDatabaseHas('users', ['email' => 'owner@cindyadv.local', 'role' => UserRole::OWNER->value]);
        $this->assertDatabaseHas('users', ['email' => 'admin@cindyadv.local', 'role' => UserRole::ADMIN->value]);
        $this->assertDatabaseCount('users', 2);

        // Minimum 30+ orders covering all 4 services and every workflow status
        $this->assertGreaterThanOrEqual(30, $initialOrdersCount);
        foreach ([ServiceCategory::CUP, ServiceCategory::PLASTIK, ServiceCategory::DTF_BAJU, ServiceCategory::STIKER] as $cat) {
            $this->assertTrue(OrderItem::query()->where('category', $cat)->exists(), "Missing items for category {$cat->value}");
        }
        foreach (OrderStatus::cases() as $status) {
            $this->assertTrue(Order::query()->where('status', $status)->exists(), "Missing order for status {$status->value}");
        }
        $this->assertTrue(Order::query()->where('design_status', DesignStatus::REVISION_REQUESTED)->exists());

        // Raw materials include both low-stock and safe-stock entries
        $this->assertGreaterThanOrEqual(8, $initialMaterialsCount);
        $this->assertGreaterThanOrEqual(3, RawMaterial::query()->lowStock()->count());

        // Every OrderPayment has a synced INCOME CashFlow row
        $this->assertSame(
            OrderPayment::query()->count(),
            CashFlow::query()->where('type', CashFlowType::INCOME)->whereNotNull('order_payment_id')->count()
        );
        $this->assertTrue(CashFlow::query()->where('category', 'Refund Pembatalan')->exists());

        // 6-month trend has non-zero income and expense across all 6 months
        $trend = app(FinanceAnalyticsService::class)->monthlyTrend(6);
        $this->assertCount(6, $trend['labels']);
        foreach ($trend['income'] as $idx => $monthIncome) {
            $this->assertGreaterThan(0, $monthIncome, "Month index {$idx} should have positive income");
            $this->assertGreaterThan(0, $trend['expense'][$idx], "Month index {$idx} should have positive expense");
        }
    }

    public function test_all_six_model_factories_create_valid_records(): void
    {
        $material = RawMaterial::factory()->lowStock()->create();
        $this->assertTrue($material->is_low_stock);

        $order = Order::factory()->inStage(OrderStatus::PRODUCTION_QUEUE)->create(['total_price' => 250000]);
        $item = OrderItem::factory()->category(ServiceCategory::STIKER)->create([
            'order_id' => $order->id,
            'qty' => 25,
            'unit_price' => 10000,
        ]);
        $revision = OrderRevision::factory()->create(['order_id' => $order->id]);
        $payment = OrderPayment::factory()->create(['order_id' => $order->id, 'amount' => 150000]);
        $cashFlow = CashFlow::factory()->incomeForPayment($payment, $order->order_code, $order->customer_name)->create();
        $owner = User::factory()->owner()->create();

        $this->assertTrue($order->stock_deducted);
        $this->assertSame(250000, $item->subtotal);
        $this->assertArrayHasKey('cutType', $item->specs);
        $this->assertSame(1, $revision->version);
        $this->assertSame(CashFlowType::INCOME, $cashFlow->type);
        $this->assertTrue($owner->isOwner());
    }
}
