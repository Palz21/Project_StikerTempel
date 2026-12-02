<?php

namespace Tests\Feature\Filament;

use App\Enums\CashFlowType;
use App\Enums\DesignStatus;
use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PickupMethod;
use App\Enums\ServiceCategory;
use App\Enums\UserRole;
use App\Filament\Pages\ManageShopSettings;
use App\Filament\Resources\CashFlowResource\Pages\CreateCashFlow;
use App\Filament\Resources\CashFlowResource\Pages\EditCashFlow;
use App\Filament\Resources\CashFlowResource\Pages\ListCashFlows;
use App\Filament\Resources\OrderResource\Pages\CreateOrder;
use App\Filament\Resources\OrderResource\Pages\EditOrder;
use App\Filament\Resources\OrderResource\Pages\ListOrders;
use App\Filament\Resources\OrderResource\RelationManagers\ItemsRelationManager;
use App\Filament\Resources\OrderResource\RelationManagers\PaymentsRelationManager;
use App\Filament\Resources\OrderResource\RelationManagers\RevisionsRelationManager;
use App\Filament\Resources\RawMaterialResource\Pages\EditRawMaterial;
use App\Filament\Resources\RawMaterialResource\Pages\ListRawMaterials;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Livewire\Public\OrderTracker;
use App\Livewire\Public\PublicOrderForm;
use App\Models\CashFlow;
use App\Models\Order;
use App\Models\RawMaterial;
use App\Models\ShopSetting;
use App\Models\User;
use App\Services\OrderService;
use App\Services\RevisionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAndPublicUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_rbac_blocks_admin_from_finance_and_users_but_allows_owner(): void
    {
        $owner = User::factory()->create(['role' => UserRole::OWNER, 'is_active' => true]);
        $admin = User::factory()->create(['role' => UserRole::ADMIN, 'is_active' => true]);

        $this->actingAs($admin);
        $this->get('/admin/orders')->assertOk();
        $this->get('/admin/raw-materials')->assertOk();
        $this->get('/admin/manage-shop-settings')->assertOk();
        $this->get('/admin/cash-flows')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();

        $this->actingAs($owner);
        $this->get('/admin/cash-flows')->assertOk();
        $this->get('/admin/users')->assertOk();
    }

    public function test_manage_shop_settings_and_user_creation(): void
    {
        $owner = User::factory()->create(['role' => UserRole::OWNER, 'is_active' => true]);
        $this->actingAs($owner);

        Livewire::test(ManageShopSettings::class)
            ->fillForm([
                'shop_name' => 'Cindy Advertising Sidoarjo',
                'whatsapp_number' => '081298765432',
                'address' => 'Jl. Raya Sidoarjo No. 12',
                'maps_url' => 'https://maps.google.com/?q=Cindy+Advertising',
                'bank_info' => 'BCA 888999000 a.n. Cindy Advertising',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $setting = ShopSetting::current()->fresh();
        $this->assertSame('6281298765432', $setting->whatsapp_number);
        $this->assertSame('Cindy Advertising Sidoarjo', $setting->shop_name);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Karyawan Kasir',
                'email' => 'kasir@cindyadv.local',
                'role' => UserRole::ADMIN->value,
                'password' => 'rahasia123',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('users', [
            'email' => 'kasir@cindyadv.local',
            'role' => UserRole::ADMIN->value,
        ]);
    }

    public function test_order_resource_create_payment_idempotent_stock_and_soft_cancel(): void
    {
        $owner = User::factory()->create(['role' => UserRole::OWNER, 'is_active' => true]);
        $material = RawMaterial::create([
            'name' => 'Cup PP 16oz Oval',
            'category' => ServiceCategory::CUP,
            'unit' => 'pcs',
            'stock_qty' => 1000,
            'min_stock' => 200,
        ]);

        $this->actingAs($owner);

        Livewire::test(CreateOrder::class)
            ->fillForm([
                'customer_name' => 'Es Teh Nusantara',
                'customer_wa' => '081355556666',
                'pickup_method' => PickupMethod::SELF_PICKUP->value,
                'status' => OrderStatus::WAITING_ACC_PAYMENT->value,
                'design_status' => DesignStatus::PENDING->value,
                'items_input' => [
                    [
                        'category' => ServiceCategory::CUP->value,
                        'raw_material_id' => $material->id,
                        'item_name' => 'Sablon Cup 16oz 1 Warna',
                        'specs' => [
                            'size' => '16oz',
                            'cupType' => 'Oval',
                            'colorCount' => 1,
                            'lidType' => 'Tanpa Tutup',
                        ],
                        'qty' => 200,
                        'unit_price' => 2500,
                    ],
                ],
                'initial_payment' => 150000,
                'initial_payment_method' => PaymentMethod::TRANSFER->value,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $order = Order::query()->firstOrFail();
        $this->assertSame(500000, $order->total_price);
        $this->assertSame(350000, $order->remaining_balance);
        $this->assertSame('Kurang Rp350.000', $order->payment_status_label);
        $this->assertSame(1000, $material->fresh()->stock_qty);

        // Advance to PRODUCTION_QUEUE -> deducts 200 pcs once; IN_PROGRESS -> does not deduct again
        Livewire::test(ListOrders::class)
            ->callTableAction('advanceStatus', $order, data: [
                'target_status' => OrderStatus::PRODUCTION_QUEUE->value,
            ])
            ->assertHasNoTableActionErrors();

        $this->assertSame(800, $material->fresh()->stock_qty);

        Livewire::test(ListOrders::class)
            ->callTableAction('advanceStatus', $order->fresh(), data: [
                'target_status' => OrderStatus::IN_PROGRESS->value,
            ])
            ->assertHasNoTableActionErrors();

        $this->assertSame(800, $material->fresh()->stock_qty);

        // Quick payment for remaining Rp350.000 -> Lunas + 2 auto-locked INCOME rows in cash_flows
        Livewire::test(ListOrders::class)
            ->callTableAction('quickPay', $order->fresh(), data: [
                'amount' => 350000,
                'payment_method' => PaymentMethod::QRIS->value,
                'note' => 'Pelunasan via QRIS',
            ])
            ->assertHasNoTableActionErrors();

        $this->assertSame('Lunas', $order->fresh()->payment_status_label);
        $this->assertSame(2, CashFlow::query()->where('type', CashFlowType::INCOME)->count());

        // Verify auto-generated CashFlow row hides edit & delete actions in CashFlowResource
        $autoCashFlow = CashFlow::query()->whereNotNull('order_payment_id')->firstOrFail();
        Livewire::test(CreateCashFlow::class)
            ->fillForm([
                'type' => CashFlowType::EXPENSE->value,
                'date' => now()->toDateTimeString(),
                'category' => 'Tinta Sablon & Obat Afdruk',
                'amount' => 75000,
                'description' => 'Tinta hitam 1 kaleng',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $manualCashFlow = CashFlow::query()->whereNull('order_payment_id')->whereNull('order_id')->firstOrFail();

        Livewire::test(ListCashFlows::class)
            ->assertTableActionHidden('edit', $autoCashFlow)
            ->assertTableActionHidden('delete', $autoCashFlow)
            ->assertTableActionVisible('edit', $manualCashFlow)
            ->assertTableActionVisible('delete', $manualCashFlow);

        // Soft cancel with Rp100.000 partial refund (stock not restored because already IN_PROGRESS)
        Livewire::test(ListOrders::class)
            ->callTableAction('cancelOrder', $order->fresh(), data: [
                'cancel_reason' => 'Perubahan mendadak dari pelanggan',
                'restore_stock' => false,
                'refund_amount' => 100000,
            ])
            ->assertHasNoTableActionErrors();

        $this->assertSame(OrderStatus::CANCELLED, $order->fresh()->status);
        $this->assertSame(800, $material->fresh()->stock_qty);
        $this->assertDatabaseHas('cash_flows', [
            'category' => 'Refund Pembatalan',
            'amount' => 100000,
        ]);
    }

    public function test_public_order_form_and_tracker_acc_revision_and_uuid_404(): void
    {
        Storage::fake('local_uploads');

        $this->get('/order')->assertOk();
        $this->get('/track/invalid-uuid')->assertNotFound();
        $this->get('/track/00000000-0000-0000-0000-000000000000')->assertNotFound();

        $logo = UploadedFile::fake()->image('brand-logo.png', 300, 300);

        Livewire::test(PublicOrderForm::class)
            ->set('customer_name', 'Bakso Boedjangan Cabang')
            ->set('customer_wa', '082233445566')
            ->set('pickup_method', PickupMethod::EXPEDITION->value)
            ->set('items.0.category', ServiceCategory::STIKER->value)
            ->set('items.0.item_name', 'Stiker Label Kemasan Frozen')
            ->set('items.0.qty', 300)
            ->set('items.0.specs', [
                'material' => 'Vinyl',
                'size' => 'Bulat 6cm',
                'cutType' => 'Kiss-Cut',
                'lamination' => 'Glossy',
            ])
            ->set('logoFiles.0', $logo)
            ->call('submitOrder')
            ->assertHasNoErrors();

        $order = Order::query()->firstOrFail();
        $this->assertSame(OrderSource::CLIENT_LINK, $order->source);
        $this->assertSame(OrderStatus::PENDING_REVIEW, $order->status);
        $this->assertNotNull($order->items->first()->logo_url);

        $this->get('/track/'.$order->uuid)->assertOk()->assertSee($order->order_code);

        // Admin uploads v1 mockup -> Client requests revision -> Admin uploads v2 -> Client approves (ACC)
        $revisionService = app(RevisionService::class);
        $revisionService->uploadMockup($order, '/files/sample-v1.png', 'Draft v1 siap dicek');

        Livewire::test(OrderTracker::class, ['uuid' => $order->uuid])
            ->set('showRevisionBox', true)
            ->set('clientNote', 'Tolong tambahkan ikon halal di pojok kanan bawah')
            ->call('submitRevisionRequest')
            ->assertHasNoErrors();

        $this->assertSame(DesignStatus::REVISION_REQUESTED, $order->fresh()->design_status);

        $revisionService->uploadMockup($order->fresh(), '/files/sample-v2.png', 'Ikon sudah ditambahkan');

        Livewire::test(OrderTracker::class, ['uuid' => $order->uuid])
            ->call('approveMockup')
            ->assertHasNoErrors();

        $this->assertSame(DesignStatus::APPROVED, $order->fresh()->design_status);
    }

    public function test_all_tabs_edit_pages_modals_and_relation_managers_render_without_error_on_populated_data(): void
    {
        $owner = User::factory()->create(['role' => UserRole::OWNER, 'is_active' => true]);
        $admin = User::factory()->create(['role' => UserRole::ADMIN, 'is_active' => true]);

        $mat = RawMaterial::create([
            'name' => 'Cup PP 16oz',
            'category' => ServiceCategory::CUP,
            'unit' => 'pcs',
            'stock_qty' => 75,
            'min_stock' => 100,
        ]);

        $orderService = app(OrderService::class);

        $pendingOrder = $orderService->createFromClientLink(
            ['customer_name' => 'Klien Baru', 'customer_wa' => '081200001111'],
            [['category' => ServiceCategory::PLASTIK->value, 'item_name' => 'Plastik', 'qty' => 100, 'specs' => ['size' => '20x30', 'plasticColor' => 'Putih', 'colorCount' => 1, 'sides' => '1 Sisi']]]
        );

        $activeOrder = $orderService->createFromAdmin(
            ['customer_name' => 'Kopi Jaya', 'customer_wa' => '081200002222', 'status' => OrderStatus::WAITING_ACC_PAYMENT],
            [['category' => ServiceCategory::CUP->value, 'raw_material_id' => $mat->id, 'item_name' => 'Sablon Cup', 'qty' => 100, 'unit_price' => 3000, 'specs' => ['size' => '16oz', 'cupType' => 'Oval', 'colorCount' => 1, 'lidType' => 'Flat']]],
            initialPayment: 100000
        );

        $manualExpense = CashFlow::create([
            'type' => CashFlowType::EXPENSE,
            'category' => 'Listrik & Operasional',
            'amount' => 50000,
            'description' => 'Token listrik',
            'date' => now(),
        ]);

        $this->actingAs($owner);

        // 1. Test every single activeTab on /admin/orders via HTTP & Livewire
        foreach (['all', 'pending_review', 'revision', 'production', 'ready', 'unpaid', 'completed', 'cancelled'] as $tab) {
            $this->get("/admin/orders?activeTab={$tab}")->assertOk();
            Livewire::test(ListOrders::class)->set('activeTab', $tab)->assertOk();
        }

        // 2. Test every activeTab on /admin/raw-materials and /admin/cash-flows
        foreach (['all', 'low_stock', 'safe_stock'] as $tab) {
            $this->get("/admin/raw-materials?activeTab={$tab}")->assertOk();
            Livewire::test(ListRawMaterials::class)->set('activeTab', $tab)->assertOk();
        }

        foreach (['all', 'income', 'expense'] as $tab) {
            $this->get("/admin/cash-flows?activeTab={$tab}")->assertOk();
            Livewire::test(ListCashFlows::class)->set('activeTab', $tab)->assertOk();
        }

        // 3. Test Create & Edit pages via HTTP & Livewire
        $this->get('/admin/orders/create')->assertOk();
        $this->get("/admin/orders/{$activeOrder->id}/edit")->assertOk();
        $this->get("/admin/orders/{$pendingOrder->id}/edit")->assertOk();
        $this->get('/admin/raw-materials/create')->assertOk();
        $this->get("/admin/raw-materials/{$mat->id}/edit")->assertOk();
        $this->get('/admin/cash-flows/create')->assertOk();
        $this->get("/admin/cash-flows/{$manualExpense->id}/edit")->assertOk();
        $this->get('/admin/users')->assertOk();
        $this->get('/admin/users/create')->assertOk();
        $this->get("/admin/users/{$admin->id}/edit")->assertOk();
        $this->get('/admin/manage-shop-settings')->assertOk();

        Livewire::test(EditOrder::class, ['record' => $activeOrder->getRouteKey()])
            ->mountAction('waMessage')
            ->assertOk();

        Livewire::test(EditRawMaterial::class, ['record' => $mat->getRouteKey()])->assertOk();
        Livewire::test(EditCashFlow::class, ['record' => $manualExpense->getRouteKey()])->assertOk();
        Livewire::test(EditUser::class, ['record' => $admin->getRouteKey()])->assertOk();
        Livewire::test(ListUsers::class)->assertOk();

        // 4. Test all 3 RelationManagers on EditOrder
        Livewire::test(ItemsRelationManager::class, [
            'ownerRecord' => $pendingOrder,
            'pageClass' => EditOrder::class,
        ])->assertOk();

        Livewire::test(RevisionsRelationManager::class, [
            'ownerRecord' => $activeOrder,
            'pageClass' => EditOrder::class,
        ])->assertOk();

        Livewire::test(PaymentsRelationManager::class, [
            'ownerRecord' => $activeOrder,
            'pageClass' => EditOrder::class,
        ])->assertOk();

        // 5. Test mounting table modals on ListOrders
        Livewire::test(ListOrders::class)
            ->mountTableAction('waGenerator', $activeOrder)
            ->assertOk();
    }

    public function test_unpaid_order_warns_on_ready_for_pickup_and_blocks_completed_until_paid(): void
    {
        $owner = User::factory()->create(['role' => UserRole::OWNER, 'is_active' => true]);
        $this->actingAs($owner);

        $order = app(OrderService::class)->createFromAdmin(
            [
                'customer_name' => 'Pelanggan Piutang',
                'customer_wa' => '081277778888',
                'status' => OrderStatus::IN_PROGRESS,
            ],
            [
                [
                    'category' => ServiceCategory::STIKER->value,
                    'item_name' => 'Stiker Label Botol',
                    'specs' => [
                        'material' => 'Vinyl',
                        'size' => 'A3+',
                        'cutType' => 'Kiss-Cut',
                        'lamination' => 'Glossy',
                    ],
                    'qty' => 20,
                    'unit_price' => 15000,
                ],
            ],
            initialPayment: 100000
        );

        // Unpaid order CAN move to READY_FOR_PICKUP with a warning notification
        Livewire::test(ListOrders::class)
            ->callTableAction('advanceStatus', $order, data: [
                'target_status' => OrderStatus::READY_FOR_PICKUP->value,
            ])
            ->assertNotified();

        $this->assertSame(OrderStatus::READY_FOR_PICKUP, $order->fresh()->status);

        // Unpaid order MUST be blocked from transitioning to COMPLETED
        Livewire::test(EditOrder::class, ['record' => $order->getRouteKey()])
            ->callAction('advanceStage', data: [
                'target_status' => OrderStatus::COMPLETED->value,
            ])
            ->assertNotified();

        $this->assertSame(OrderStatus::READY_FOR_PICKUP, $order->fresh()->status);

        // After settling remaining balance, transition to COMPLETED succeeds
        Livewire::test(ListOrders::class)
            ->callTableAction('quickPay', $order->fresh(), data: [
                'amount' => 200000,
                'payment_method' => PaymentMethod::TRANSFER->value,
                'note' => 'Pelunasan',
            ]);

        $this->assertTrue($order->fresh()->is_fully_paid);

        Livewire::test(EditOrder::class, ['record' => $order->getRouteKey()])
            ->callAction('advanceStage', data: [
                'target_status' => OrderStatus::COMPLETED->value,
            ])
            ->assertNotified();

        $this->assertSame(OrderStatus::COMPLETED, $order->fresh()->status);
    }
}
