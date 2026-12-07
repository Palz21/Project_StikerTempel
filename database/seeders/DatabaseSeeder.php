<?php

namespace Database\Seeders;

use App\Enums\CashFlowType;
use App\Enums\DesignStatus;
use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PickupMethod;
use App\Enums\ServiceCategory;
use App\Enums\UserRole;
use App\Models\CashFlow;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\RawMaterial;
use App\Models\ShopSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed baseline accounts, shop settings, and 6 months of anonymized demo data
     * for Cindy Advertising (Sidoarjo) covering Cup, Plastik, DTF Baju, and Stiker.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'owner@cindyadv.local'],
            [
                'name' => 'Ibu Diana (Owner)',
                'password' => Hash::make('owner123'),
                'role' => UserRole::OWNER,
                'is_active' => true,
            ]
        );

        User::query()->firstOrCreate(
            ['email' => 'admin@cindyadv.local'],
            [
                'name' => 'Admin Operasional',
                'password' => Hash::make('admin123'),
                'role' => UserRole::ADMIN,
                'is_active' => true,
            ]
        );

        ShopSetting::current();

        // Guard idempotency so running db:seed multiple times does not duplicate demo rows.
        if (RawMaterial::query()->where('name', 'Cup PP 16oz Oval')->exists() && Order::query()->exists()) {
            return;
        }

        $this->ensureDemoImagesExist();

        DB::transaction(function (): void {
            $materials = $this->seedRawMaterials();
            $monthSeq = [];

            $nextCode = function (Carbon $date) use (&$monthSeq): string {
                $ym = $date->format('ym');
                $monthSeq[$ym] = ($monthSeq[$ym] ?? 0) + 1;

                return sprintf('ORD-%s-%03d', $ym, $monthSeq[$ym]);
            };

            // 1. Historical completed orders across the past 5 months (5 down to 1 months ago)
            $historicalBlueprints = [
                5 => [
                    ['Kedai Kopi Senja', '6281230011001', ServiceCategory::CUP, 'Sablon Cup 16oz Oval 1 Warna', 1000, 750, 'cup_16oz_oval'],
                    ['Snack Berkah Sidoarjo', '6281230011002', ServiceCategory::STIKER, 'Stiker Vinyl A3+ Kiss-Cut Glossy', 45, 15000, 'stiker_vinyl'],
                    ['Toko Roti Hangat', '6281230011003', ServiceCategory::PLASTIK, 'Plastik Kemasan 20x35 1 Sisi', 1000, 650, 'plastik_20x35'],
                ],
                4 => [
                    ['Es Teh Nusantara Cabang 2', '6281230012001', ServiceCategory::CUP, 'Sablon Cup 14oz Oval 2 Warna', 1500, 800, 'cup_14oz_oval'],
                    ['Komunitas Gowes Delta', '6281230012002', ServiceCategory::DTF_BAJU, 'Sablon DTF Kaos Komunitas', 35, 65000, 'kaos_combed'],
                    ['Sambal Rumahan Bu Rina', '6281230012003', ServiceCategory::STIKER, 'Stiker Chromo Label Toples A3+', 60, 12000, 'stiker_chromo'],
                    ['Martabak Malam Jaya', '6281230012004', ServiceCategory::PLASTIK, 'Plastik Takeaway 15x30 Bening', 1000, 550, 'plastik_15x30'],
                ],
                3 => [
                    ['Boba Corner Waru', '6281230013001', ServiceCategory::CUP, 'Sablon Cup 16oz Oval Full Logo', 2000, 750, 'cup_16oz_oval'],
                    ['Depot Ayam Kremes', '6281230013002', ServiceCategory::PLASTIK, 'Plastik Kresek 20x35 2 Sisi', 1500, 800, 'plastik_20x35'],
                    ['Kopi Susu Kawan', '6281230013003', ServiceCategory::STIKER, 'Stiker Transparan Botol 250ml', 50, 16000, 'stiker_transparan'],
                    ['Panitia Jalan Sehat RW', '6281230013004', ServiceCategory::DTF_BAJU, 'Sablon DTF Kaos Panitia A3', 40, 60000, 'kaos_combed'],
                ],
                2 => [
                    ['Cendol Dawet Segar', '6281230014001', ServiceCategory::CUP, 'Sablon Cup 12oz Datar 1 Warna', 1500, 650, 'cup_12oz_datar'],
                    ['Frozen Food Mbak Yuni', '6281230014002', ServiceCategory::STIKER, 'Stiker Vinyl Tahan Beku Die-Cut', 80, 16500, 'stiker_vinyl'],
                    ['Laundry Harum Rapi', '6281230014003', ServiceCategory::PLASTIK, 'Plastik Packing 25x40 Putih', 1000, 850, 'plastik_20x35'],
                ],
                1 => [
                    ['Matcha House Sidoarjo', '6281230015001', ServiceCategory::CUP, 'Sablon Cup 16oz Oval + Lid', 2000, 850, 'cup_16oz_oval'],
                    ['Konveksi Muda Berkarya', '6281230015002', ServiceCategory::DTF_BAJU, 'Cetak DTF Hoodie Bawa Sendiri', 30, 35000, null],
                    ['Keripik Renyah Mandiri', '6281230015003', ServiceCategory::STIKER, 'Stiker Chromo Kemasan Pouch', 90, 12500, 'stiker_chromo'],
                    ['Bakmi Jawa Pak Slamet', '6281230015004', ServiceCategory::PLASTIK, 'Plastik Takeaway 20x35 1 Sisi', 1200, 700, 'plastik_20x35'],
                ],
            ];

            foreach ($historicalBlueprints as $monthsAgo => $entries) {
                $baseDate = Carbon::now()->subMonths($monthsAgo)->startOfMonth()->addDays(4);

                foreach ($entries as $idx => [$customer, $wa, $category, $itemName, $qty, $unitPrice, $materialKey]) {
                    $orderDate = $baseDate->copy()->addDays($idx * 5)->setTime(10 + $idx, 15);
                    $total = $qty * $unitPrice;
                    $dpAmount = (int) (round(($total * 0.5) / 1000) * 1000);
                    $finalAmount = $total - $dpAmount;

                    $order = $this->createOrderWithTimestamp([
                        'uuid' => (string) Str::uuid(),
                        'order_code' => $nextCode($orderDate),
                        'source' => $idx % 2 === 0 ? OrderSource::ADMIN : OrderSource::CLIENT_LINK,
                        'customer_name' => $customer,
                        'customer_wa' => $wa,
                        'status' => OrderStatus::COMPLETED,
                        'design_status' => DesignStatus::APPROVED,
                        'revision_count' => $idx === 1 ? 1 : 0,
                        'pickup_method' => $idx === 2 ? PickupMethod::EXPEDITION : PickupMethod::SELF_PICKUP,
                        'tracking_number' => $idx === 2 ? 'JNE-SDJ-'.(7700 + $monthsAgo * 10 + $idx) : null,
                        'total_price' => $total,
                        'current_mockup_url' => '/files/demo-mockup-v1.png',
                        'notes' => 'Pesanan selesai tepat waktu.',
                        'stock_deducted' => true,
                    ], $orderDate);

                    $order->items()->create([
                        'category' => $category,
                        'raw_material_id' => $materialKey !== null ? $materials[$materialKey]->id : null,
                        'item_name' => $itemName,
                        'specs' => $this->specsFor($category, $materialKey === null),
                        'qty' => $qty,
                        'unit_price' => $unitPrice,
                        'subtotal' => $total,
                        'logo_url' => '/files/demo-logo.png',
                    ]);

                    $order->revisions()->create([
                        'version' => 1,
                        'mockup_url' => '/files/demo-mockup-v1.png',
                        'admin_note' => 'Mockup final disetujui untuk cetak.',
                        'created_at' => $orderDate,
                        'updated_at' => $orderDate,
                    ]);

                    $this->createPaymentWithCashFlow($order, $dpAmount, PaymentMethod::TRANSFER, 'DP awal 50%', $orderDate);
                    $this->createPaymentWithCashFlow($order, $finalAmount, PaymentMethod::QRIS, 'Pelunasan saat pengambilan', $orderDate->copy()->addDays(3));
                }

                // Monthly workshop operational expenses
                $this->seedMonthlyExpenses($baseDate, $monthsAgo);
            }

            // 2. Current month active pipeline orders (covers every tab & edge case)
            $now = Carbon::now();

            // 2a. 3x PENDING_REVIEW (from /order public form, unit_price = 0)
            $pendingSpecs = [
                ['Kopi Keliling Pagi', '6281555110001', ServiceCategory::CUP, 'Sablon Cup 16oz Oval Hitam', 500, 'cup_16oz_oval'],
                ['Snack Kiloan Bu Tini', '6281555110002', ServiceCategory::STIKER, 'Stiker Vinyl Bulat 5cm Glossy', 40, 'stiker_vinyl'],
                ['Dimsum Hangat Aloha', '6281555110003', ServiceCategory::PLASTIK, 'Plastik Kresek 15x30 1 Sisi', 800, 'plastik_15x30'],
            ];
            foreach ($pendingSpecs as $i => [$customer, $wa, $category, $itemName, $qty, $matKey]) {
                $dt = $now->copy()->subHours(18 - $i * 4);
                $order = $this->createOrderWithTimestamp([
                    'uuid' => (string) Str::uuid(),
                    'order_code' => $nextCode($dt),
                    'source' => OrderSource::CLIENT_LINK,
                    'customer_name' => $customer,
                    'customer_wa' => $wa,
                    'status' => OrderStatus::PENDING_REVIEW,
                    'design_status' => DesignStatus::PENDING,
                    'pickup_method' => PickupMethod::SELF_PICKUP,
                    'total_price' => 0,
                    'notes' => 'Order masuk dari tautan pelanggan, menunggu penetapan harga admin.',
                    'stock_deducted' => false,
                ], $dt);

                $order->items()->create([
                    'category' => $category,
                    'raw_material_id' => $materials[$matKey]->id,
                    'item_name' => $itemName,
                    'specs' => $this->specsFor($category, false),
                    'qty' => $qty,
                    'unit_price' => 0,
                    'subtotal' => 0,
                    'logo_url' => '/files/demo-logo.png',
                ]);
            }

            // 2b. 4x WAITING_ACC_PAYMENT (2 WAITING_ACC, 1 REVISION_REQUESTED, 1 APPROVED)
            $waitingAccConfigs = [
                ['Es Coklat Lumer Buduran', '6281555220001', ServiceCategory::CUP, 'Sablon Cup 16oz Oval 1 Warna', 1000, 800, 'cup_16oz_oval', DesignStatus::WAITING_ACC, 400000, null],
                ['Kue Kering Dapur Ayu', '6281555220002', ServiceCategory::STIKER, 'Stiker Chromo Toples Die-Cut', 50, 15000, 'stiker_chromo', DesignStatus::WAITING_ACC, 0, null],
                ['Komunitas Futsal Sidoarjo', '6281555220003', ServiceCategory::DTF_BAJU, 'Sablon DTF Jersey Tim A3', 24, 65000, 'kaos_combed', DesignStatus::REVISION_REQUESTED, 500000, 'Mohon nomor punggung diperbesar dan posisi logo geser sedikit ke kiri.'],
                ['Teh Tarik Bang Ali', '6281555220004', ServiceCategory::PLASTIK, 'Plastik Takeaway 20x35 Putih', 1000, 750, 'plastik_20x35', DesignStatus::APPROVED, 0, null],
            ];
            foreach ($waitingAccConfigs as $i => [$customer, $wa, $category, $itemName, $qty, $unitPrice, $matKey, $designStatus, $dp, $clientNote]) {
                $dt = $now->copy()->subDays(3 - min($i, 2));
                $total = $qty * $unitPrice;
                $order = $this->createOrderWithTimestamp([
                    'uuid' => (string) Str::uuid(),
                    'order_code' => $nextCode($dt),
                    'source' => OrderSource::ADMIN,
                    'customer_name' => $customer,
                    'customer_wa' => $wa,
                    'status' => OrderStatus::WAITING_ACC_PAYMENT,
                    'design_status' => $designStatus,
                    'revision_count' => $designStatus === DesignStatus::REVISION_REQUESTED ? 1 : 0,
                    'pickup_method' => PickupMethod::SELF_PICKUP,
                    'total_price' => $total,
                    'current_mockup_url' => '/files/demo-mockup-v1.png',
                    'stock_deducted' => false,
                ], $dt);

                $order->items()->create([
                    'category' => $category,
                    'raw_material_id' => $materials[$matKey]->id,
                    'item_name' => $itemName,
                    'specs' => $this->specsFor($category, false),
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $total,
                    'logo_url' => '/files/demo-logo.png',
                ]);

                $order->revisions()->create([
                    'version' => 1,
                    'mockup_url' => '/files/demo-mockup-v1.png',
                    'admin_note' => 'Draft v1 siap dicek oleh pelanggan.',
                    'client_note' => $clientNote,
                ]);

                if ($dp > 0) {
                    $this->createPaymentWithCashFlow($order, $dp, PaymentMethod::TRANSFER, 'DP awal', $dt);
                }
            }

            // 2c. 3x PRODUCTION_QUEUE (stock_deducted = true)
            $queueConfigs = [
                ['Juice Bar Sehat', '6281555330001', ServiceCategory::CUP, 'Sablon Cup 14oz Oval 1 Warna', 1000, 750, 'cup_14oz_oval', 400000, false],
                ['Kaos Event Karang Taruna', '6281555330002', ServiceCategory::DTF_BAJU, 'Sablon DTF Kaos Bawa Sendiri', 30, 35000, null, 1050000, true],
                ['Sambal Teri Kemasan', '6281555330003', ServiceCategory::STIKER, 'Stiker Vinyl Tahan Minyak', 60, 16000, 'stiker_vinyl', 500000, false],
            ];
            foreach ($queueConfigs as $i => [$customer, $wa, $category, $itemName, $qty, $unitPrice, $matKey, $paid, $ownApparel]) {
                $dt = $now->copy()->subDays(4 + $i);
                $total = $qty * $unitPrice;
                $order = $this->createOrderWithTimestamp([
                    'uuid' => (string) Str::uuid(),
                    'order_code' => $nextCode($dt),
                    'source' => OrderSource::ADMIN,
                    'customer_name' => $customer,
                    'customer_wa' => $wa,
                    'status' => OrderStatus::PRODUCTION_QUEUE,
                    'design_status' => DesignStatus::APPROVED,
                    'pickup_method' => PickupMethod::SELF_PICKUP,
                    'total_price' => $total,
                    'current_mockup_url' => '/files/demo-mockup-v2.png',
                    'stock_deducted' => true,
                ], $dt);

                $order->items()->create([
                    'category' => $category,
                    'raw_material_id' => $matKey !== null ? $materials[$matKey]->id : null,
                    'item_name' => $itemName,
                    'specs' => $this->specsFor($category, $ownApparel),
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $total,
                    'logo_url' => '/files/demo-logo.png',
                ]);

                $order->revisions()->create([
                    'version' => 1,
                    'mockup_url' => '/files/demo-mockup-v2.png',
                    'admin_note' => 'Desain final ACC masuk antrean cetak.',
                ]);

                $this->createPaymentWithCashFlow($order, $paid, PaymentMethod::TRANSFER, 'Pembayaran masuk antre produksi', $dt);
            }

            // 2d. 2x IN_PROGRESS (stock_deducted = true)
            $progressConfigs = [
                ['Catering Berkah Jaya', '6281555440001', ServiceCategory::PLASTIK, 'Plastik Kresek 20x35 2 Sisi', 1500, 800, 'plastik_20x35', 700000],
                ['Kopi Lokal Tanggulangin', '6281555440002', ServiceCategory::CUP, 'Sablon Cup 16oz Oval 2 Warna', 1000, 900, 'cup_16oz_oval', 900000],
            ];
            foreach ($progressConfigs as $i => [$customer, $wa, $category, $itemName, $qty, $unitPrice, $matKey, $paid]) {
                $dt = $now->copy()->subDays(5 + $i);
                $total = $qty * $unitPrice;
                $order = $this->createOrderWithTimestamp([
                    'uuid' => (string) Str::uuid(),
                    'order_code' => $nextCode($dt),
                    'source' => OrderSource::ADMIN,
                    'customer_name' => $customer,
                    'customer_wa' => $wa,
                    'status' => OrderStatus::IN_PROGRESS,
                    'design_status' => DesignStatus::APPROVED,
                    'pickup_method' => PickupMethod::INSTANT_COURIER,
                    'total_price' => $total,
                    'current_mockup_url' => '/files/demo-mockup-v1.png',
                    'stock_deducted' => true,
                ], $dt);

                $order->items()->create([
                    'category' => $category,
                    'raw_material_id' => $materials[$matKey]->id,
                    'item_name' => $itemName,
                    'specs' => $this->specsFor($category, false),
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $total,
                ]);

                $this->createPaymentWithCashFlow($order, $paid, PaymentMethod::QRIS, 'Pembayaran tahap produksi', $dt);
            }

            // 2e. 3x READY_FOR_PICKUP (2 Lunas, 1 Kurang Rp... to demo unpaid warning)
            $readyConfigs = [
                ['Minuman Cincau Segar', '6281555550001', ServiceCategory::CUP, 'Sablon Cup 12oz Datar 1 Warna', 1000, 650, 'cup_12oz_datar', 650000, PickupMethod::SELF_PICKUP, null],
                ['Kerupuk Udang Sidoarjo', '6281555550002', ServiceCategory::STIKER, 'Stiker Vinyl Transparan A3+', 50, 16000, 'stiker_transparan', 800000, PickupMethod::EXPEDITION, 'SICEPAT-00491822'],
                ['Toko Kue Basah Melati', '6281555550003', ServiceCategory::PLASTIK, 'Plastik Kemasan 20x35 Putih', 1000, 750, 'plastik_20x35', 400000, PickupMethod::SELF_PICKUP, null],
            ];
            foreach ($readyConfigs as $i => [$customer, $wa, $category, $itemName, $qty, $unitPrice, $matKey, $paid, $pickup, $resi]) {
                $dt = $now->copy()->subDays(6 + $i);
                $total = $qty * $unitPrice;
                $order = $this->createOrderWithTimestamp([
                    'uuid' => (string) Str::uuid(),
                    'order_code' => $nextCode($dt),
                    'source' => OrderSource::ADMIN,
                    'customer_name' => $customer,
                    'customer_wa' => $wa,
                    'status' => OrderStatus::READY_FOR_PICKUP,
                    'design_status' => DesignStatus::APPROVED,
                    'pickup_method' => $pickup,
                    'tracking_number' => $resi,
                    'total_price' => $total,
                    'current_mockup_url' => '/files/demo-mockup-v1.png',
                    'stock_deducted' => true,
                ], $dt);

                $order->items()->create([
                    'category' => $category,
                    'raw_material_id' => $materials[$matKey]->id,
                    'item_name' => $itemName,
                    'specs' => $this->specsFor($category, false),
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $total,
                ]);

                $this->createPaymentWithCashFlow($order, $paid, PaymentMethod::TRANSFER, $paid >= $total ? 'Lunas sebelum kirim' : 'DP awal 53%', $dt);
            }

            // 2f. 3x Current-month COMPLETED orders to make current month chart bar strong
            $currentCompleted = [
                ['Kopi Susu Gula Aren Delta', '6281555660001', ServiceCategory::CUP, 'Sablon Cup 16oz Oval 1 Warna', 2000, 750, 'cup_16oz_oval'],
                ['Komunitas Motor Sidoarjo', '6281555660002', ServiceCategory::DTF_BAJU, 'Sablon DTF Kaos Combed 30s', 35, 65000, 'kaos_combed'],
                ['Oleh-Oleh Bandeng Asap', '6281555660003', ServiceCategory::STIKER, 'Stiker Vinyl Label Kemasan A3+', 80, 15500, 'stiker_vinyl'],
            ];
            foreach ($currentCompleted as $i => [$customer, $wa, $category, $itemName, $qty, $unitPrice, $matKey]) {
                $dt = $now->copy()->subDays(10 + $i);
                $total = $qty * $unitPrice;
                $order = $this->createOrderWithTimestamp([
                    'uuid' => (string) Str::uuid(),
                    'order_code' => $nextCode($dt),
                    'source' => OrderSource::ADMIN,
                    'customer_name' => $customer,
                    'customer_wa' => $wa,
                    'status' => OrderStatus::COMPLETED,
                    'design_status' => DesignStatus::APPROVED,
                    'pickup_method' => PickupMethod::SELF_PICKUP,
                    'total_price' => $total,
                    'current_mockup_url' => '/files/demo-mockup-v1.png',
                    'stock_deducted' => true,
                ], $dt);

                $order->items()->create([
                    'category' => $category,
                    'raw_material_id' => $materials[$matKey]->id,
                    'item_name' => $itemName,
                    'specs' => $this->specsFor($category, false),
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $total,
                ]);

                $this->createPaymentWithCashFlow($order, $total, PaymentMethod::TRANSFER, 'Pelunasan penuh', $dt);
            }

            // 2g. 2x CANCELLED orders (1 unpaid, 1 paid Rp250.000 with Rp200.000 refund expense)
            $cancelDt1 = $now->copy()->subDays(8);
            $cancelledUnpaid = $this->createOrderWithTimestamp([
                'uuid' => (string) Str::uuid(),
                'order_code' => $nextCode($cancelDt1),
                'source' => OrderSource::CLIENT_LINK,
                'customer_name' => 'Booth Minuman Contoh (Batal)',
                'customer_wa' => '6281555770001',
                'status' => OrderStatus::CANCELLED,
                'design_status' => DesignStatus::PENDING,
                'total_price' => 450000,
                'stock_deducted' => false,
                'cancelled_at' => $cancelDt1->copy()->addHours(4),
                'cancel_reason' => 'Pelanggan menunda pembukaan cabang.',
                'refund_amount' => 0,
            ], $cancelDt1);

            $cancelledUnpaid->items()->create([
                'category' => ServiceCategory::CUP,
                'raw_material_id' => $materials['cup_16oz_oval']->id,
                'item_name' => 'Sablon Cup 16oz Oval',
                'specs' => $this->specsFor(ServiceCategory::CUP, false),
                'qty' => 500,
                'unit_price' => 900,
                'subtotal' => 450000,
            ]);

            $cancelDt2 = $now->copy()->subDays(7);
            $cancelledRefunded = $this->createOrderWithTimestamp([
                'uuid' => (string) Str::uuid(),
                'order_code' => $nextCode($cancelDt2),
                'source' => OrderSource::ADMIN,
                'customer_name' => 'Event Bazar Kampus (Batal)',
                'customer_wa' => '6281555770002',
                'status' => OrderStatus::CANCELLED,
                'design_status' => DesignStatus::WAITING_ACC,
                'total_price' => 600000,
                'stock_deducted' => false,
                'cancelled_at' => $cancelDt2->copy()->addDay(),
                'cancel_reason' => 'Acara dibatalkan, DP dikembalikan dipotong jasa desain Rp50.000.',
                'refund_amount' => 200000,
            ], $cancelDt2);

            $cancelledRefunded->items()->create([
                'category' => ServiceCategory::STIKER,
                'raw_material_id' => $materials['stiker_vinyl']->id,
                'item_name' => 'Stiker Vinyl Event Die-Cut',
                'specs' => $this->specsFor(ServiceCategory::STIKER, false),
                'qty' => 40,
                'unit_price' => 15000,
                'subtotal' => 600000,
            ]);

            $this->createPaymentWithCashFlow($cancelledRefunded, 250000, PaymentMethod::TRANSFER, 'DP awal sebelum pembatalan', $cancelDt2);
            CashFlow::create([
                'type' => CashFlowType::EXPENSE,
                'category' => 'Refund Pembatalan',
                'amount' => 200000,
                'order_id' => $cancelledRefunded->id,
                'description' => "Refund pembatalan {$cancelledRefunded->order_code} ({$cancelledRefunded->customer_name})",
                'date' => $cancelDt2->copy()->addDay(),
            ]);

            // Current month operational expenses
            $this->seedMonthlyExpenses($now->copy()->startOfMonth()->addDays(2), 0);
        });
    }

    /**
     * @return array<string, RawMaterial>
     */
    private function seedRawMaterials(): array
    {
        $catalog = [
            'cup_16oz_oval' => ['Cup PP 16oz Oval', ServiceCategory::CUP, 80, 150, 'pcs'], // Menipis
            'cup_12oz_datar' => ['Cup PP 12oz Datar', ServiceCategory::CUP, 1200, 200, 'pcs'],
            'cup_14oz_oval' => ['Cup PP 14oz Oval', ServiceCategory::CUP, 950, 200, 'pcs'],
            'plastik_20x35' => ['Plastik Kresek 20x35 Putih Susu', ServiceCategory::PLASTIK, 65, 100, 'pcs'], // Menipis
            'plastik_15x30' => ['Plastik Kemasan 15x30 Bening', ServiceCategory::PLASTIK, 850, 150, 'pcs'],
            'kaos_combed' => ['Kaos Polos Cotton Combed 30s', ServiceCategory::DTF_BAJU, 140, 40, 'pcs'],
            'stiker_vinyl' => ['Stiker Vinyl Putih A3+', ServiceCategory::STIKER, 18, 30, 'lembar'], // Menipis
            'stiker_chromo' => ['Stiker Chromo A3+', ServiceCategory::STIKER, 240, 50, 'lembar'],
            'stiker_transparan' => ['Stiker Vinyl Transparan A3+', ServiceCategory::STIKER, 110, 30, 'lembar'],
        ];

        $result = [];
        foreach ($catalog as $key => [$name, $category, $stock, $min, $unit]) {
            $result[$key] = RawMaterial::query()->firstOrCreate(
                ['name' => $name],
                [
                    'category' => $category,
                    'stock_qty' => $stock,
                    'min_stock' => $min,
                    'unit' => $unit,
                ]
            );
        }

        return $result;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createOrderWithTimestamp(array $attributes, Carbon $timestamp): Order
    {
        $order = new Order($attributes);
        $order->created_at = $timestamp;
        $order->updated_at = $timestamp;
        $order->save();

        return $order;
    }

    private function createPaymentWithCashFlow(
        Order $order,
        int $amount,
        PaymentMethod $method,
        string $note,
        Carbon $paidAt
    ): OrderPayment {
        $payment = $order->payments()->create([
            'amount' => $amount,
            'payment_method' => $method,
            'note' => $note,
            'paid_at' => $paidAt,
        ]);

        CashFlow::create([
            'type' => CashFlowType::INCOME,
            'category' => 'Pembayaran Order',
            'amount' => $amount,
            'order_payment_id' => $payment->id,
            'order_id' => $order->id,
            'description' => "Pembayaran {$order->order_code} ({$order->customer_name})",
            'date' => $paidAt,
        ]);

        return $payment;
    }

    private function seedMonthlyExpenses(Carbon $baseDate, int $monthsAgo): void
    {
        $expenses = [
            ['Kulakan Bahan', 950000 + ($monthsAgo * 50000), 'Kulakan gelas cup & plastik kemasan polosan'],
            ['Tinta Sablon & Obat Afdruk', 320000, 'Tinta plastisol, M3, dan emulsi screen'],
            ['Film & Powder DTF', 410000, 'PET film roll A3 dan lem powder DTF'],
            ['Listrik, Air & Operasional', 450000, 'Biaya listrik mesin press & operasional workshop'],
        ];

        foreach ($expenses as $idx => [$category, $amount, $desc]) {
            CashFlow::create([
                'type' => CashFlowType::EXPENSE,
                'category' => $category,
                'amount' => $amount,
                'description' => $desc,
                'date' => $baseDate->copy()->addDays($idx * 4 + 2),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function specsFor(ServiceCategory $category, bool $bringOwnApparel): array
    {
        return match ($category) {
            ServiceCategory::CUP => [
                'size' => '16oz',
                'cupType' => 'Oval',
                'colorCount' => 1,
                'lidType' => 'Flat',
            ],
            ServiceCategory::PLASTIK => [
                'size' => '20x35',
                'plasticColor' => 'Putih Susu',
                'colorCount' => 1,
                'sides' => '1 Sisi',
            ],
            ServiceCategory::DTF_BAJU => [
                'apparelType' => 'Kaos',
                'bringOwnApparel' => $bringOwnApparel,
                'printArea' => 'A3',
                'sizeBreakdown' => 'M:10, L:15, XL:5',
            ],
            ServiceCategory::STIKER => [
                'material' => 'Vinyl',
                'size' => 'Bulat 5cm (A3+)',
                'cutType' => 'Kiss-Cut',
                'lamination' => 'Glossy',
            ],
            ServiceCategory::LAINNYA => [
                'customNotes' => 'Pesanan cetak kemasan custom',
            ],
        };
    }

    /**
     * Generate tiny valid placeholder PNGs in local_uploads for realistic local previews.
     */
    private function ensureDemoImagesExist(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $disk = Storage::disk('local_uploads');
        // Minimal valid 1x1 sky-blue PNG fallback; replaced by GD graphic if GD is loaded.
        $fallbackPng = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        );

        $files = [
            'demo-mockup-v1.png' => 'Mockup Desain v1 - Cindy Advertising',
            'demo-mockup-v2.png' => 'Mockup Desain v2 (Revisi) - Cindy Advertising',
            'demo-logo.png' => 'Logo Pelanggan Contoh',
        ];

        foreach ($files as $filename => $label) {
            if ($disk->exists($filename)) {
                continue;
            }

            $binary = $fallbackPng;
            if (extension_loaded('gd')) {
                $im = imagecreatetruecolor(640, 360);
                if ($im !== false) {
                    $bg = imagecolorallocate($im, 224, 242, 254);
                    $border = imagecolorallocate($im, 2, 132, 199);
                    $text = imagecolorallocate($im, 15, 23, 42);
                    imagefilledrectangle($im, 0, 0, 639, 359, $bg);
                    imagerectangle($im, 12, 12, 627, 347, $border);
                    imagestring($im, 5, 110, 165, $label, $text);
                    ob_start();
                    imagepng($im);
                    $generated = ob_get_clean();
                    imagedestroy($im);
                    if (is_string($generated) && $generated !== '') {
                        $binary = $generated;
                    }
                }
            }

            $disk->put($filename, $binary);
        }
    }
}
