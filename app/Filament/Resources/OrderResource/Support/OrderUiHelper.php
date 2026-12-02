<?php

namespace App\Filament\Resources\OrderResource\Support;

use App\Enums\OrderStatus;
use App\Enums\PickupMethod;
use App\Enums\ServiceCategory;
use App\Helpers\WaTemplateHelper;
use App\Models\Order;
use App\Models\RawMaterial;
use App\Models\ShopSetting;
use App\Services\OrderService;
use DomainException;
use Filament\Forms;
use Filament\Notifications\Actions\Action as NotificationAction;
use Filament\Notifications\Notification;
use Illuminate\Support\HtmlString;

class OrderUiHelper
{
    /**
     * Resolve stored filename or relative path to a safe `/files/{filename}` URL.
     */
    public static function resolveFileUrl(?string $storedPath): ?string
    {
        if ($storedPath === null || trim($storedPath) === '') {
            return null;
        }

        if (str_starts_with($storedPath, '/files/') || str_starts_with($storedPath, 'http://') || str_starts_with($storedPath, 'https://')) {
            return $storedPath;
        }

        return route('files.show', ['filename' => basename($storedPath)], false);
    }

    /**
     * Normalize an uploaded filename into `/files/{filename}` before persisting to DB.
     */
    public static function normalizeStoredUpload(?string $uploadedFile): ?string
    {
        if ($uploadedFile === null || trim($uploadedFile) === '') {
            return null;
        }

        if (str_starts_with($uploadedFile, '/files/')) {
            return $uploadedFile;
        }

        return '/files/'.basename($uploadedFile);
    }

    /**
     * Format JSON `specs` into a concise Indonesian summary for tables and tracking cards.
     *
     * @param  array<string, mixed>|null  $specs
     */
    public static function formatSpecs(ServiceCategory|string $category, ?array $specs): string
    {
        if (empty($specs)) {
            return '-';
        }

        $cat = $category instanceof ServiceCategory ? $category : ServiceCategory::tryFrom((string) $category);

        return match ($cat) {
            ServiceCategory::CUP => implode(' • ', array_filter([
                ! empty($specs['size']) ? "Ukuran {$specs['size']}" : null,
                ! empty($specs['cupType']) ? "Model {$specs['cupType']}" : null,
                ! empty($specs['colorCount']) ? "{$specs['colorCount']} Warna" : null,
                ! empty($specs['lidType']) ? "Tutup: {$specs['lidType']}" : null,
            ])),
            ServiceCategory::PLASTIK => implode(' • ', array_filter([
                ! empty($specs['size']) ? "Ukuran {$specs['size']}" : null,
                ! empty($specs['plasticColor']) ? "Warna {$specs['plasticColor']}" : null,
                ! empty($specs['colorCount']) ? "{$specs['colorCount']} Warna" : null,
                ! empty($specs['sides']) ? (string) $specs['sides'] : null,
            ])),
            ServiceCategory::DTF_BAJU => implode(' • ', array_filter([
                ! empty($specs['apparelType']) ? (string) $specs['apparelType'] : null,
                ! empty($specs['bringOwnApparel']) ? 'Bawa Pakaian Sendiri' : 'Termasuk Pakaian Workshop',
                ! empty($specs['printArea']) ? "Area {$specs['printArea']}" : null,
                ! empty($specs['sizeBreakdown']) ? "Rincian: {$specs['sizeBreakdown']}" : null,
            ])),
            ServiceCategory::STIKER => implode(' • ', array_filter([
                ! empty($specs['material']) ? "Bahan {$specs['material']}" : null,
                ! empty($specs['size']) ? "Ukuran {$specs['size']}" : null,
                ! empty($specs['cutType']) ? "Potong {$specs['cutType']}" : null,
                ! empty($specs['lamination']) ? "Laminasi: {$specs['lamination']}" : null,
            ])),
            default => (string) ($specs['customNotes'] ?? json_encode($specs)),
        } ?: '-';
    }

    /**
     * Reusable Filament schema for an OrderItem (used in CreateOrder Repeater and ItemsRelationManager).
     *
     * @return array<int, Forms\Components\Component>
     */
    public static function itemFormSchema(bool $requireUnitPrice = true): array
    {
        return [
            Forms\Components\Grid::make(['default' => 1, 'sm' => 2])
                ->schema([
                    Forms\Components\Select::make('category')
                        ->label('Kategori Layanan')
                        ->options(self::serviceCategoryOptions())
                        ->default(ServiceCategory::CUP->value)
                        ->required()
                        ->native(false)
                        ->live()
                        ->afterStateUpdated(fn (Forms\Set $set) => $set('raw_material_id', null)),

                    Forms\Components\Select::make('raw_material_id')
                        ->label('Tautkan Stok Bahan Baku (Opsional)')
                        ->options(function (Forms\Get $get): array {
                            $cat = $get('category');
                            $query = RawMaterial::query()->orderBy('name');
                            if (! empty($cat)) {
                                $catValue = $cat instanceof ServiceCategory ? $cat->value : (string) $cat;
                                $query->where('category', $catValue);
                            }

                            return $query->get()
                                ->mapWithKeys(fn (RawMaterial $m): array => [
                                    $m->id => "{$m->name} (Sisa: {$m->stock_qty} {$m->unit})",
                                ])
                                ->all();
                        })
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->placeholder('Tidak ditautkan / Bawa bahan sendiri')
                        ->hidden(fn (Forms\Get $get): bool => self::isCategory($get('category'), ServiceCategory::DTF_BAJU)
                            && (bool) $get('specs.bringOwnApparel'))
                        ->helperText('Stok bahan yang tertaut otomatis terpotong 1x saat masuk Antre Produksi.'),

                    Forms\Components\TextInput::make('item_name')
                        ->label('Nama Item Pesanan')
                        ->placeholder('Contoh: Sablon Cup 16oz Kopi Kenangan / Stiker Label Kemasan')
                        ->required()
                        ->maxLength(150)
                        ->columnSpanFull(),
                ]),

            // Dynamic Specs: CUP
            Forms\Components\Fieldset::make('Spesifikasi Gelas Cup')
                ->columns(['default' => 1, 'sm' => 2])
                ->visible(fn (Forms\Get $get): bool => self::isCategory($get('category'), ServiceCategory::CUP))
                ->schema([
                    Forms\Components\Select::make('specs.size')
                        ->label('Ukuran Cup')
                        ->options([
                            '12oz' => '12 oz',
                            '14oz' => '14 oz',
                            '16oz' => '16 oz',
                            '18oz' => '18 oz',
                            '22oz' => '22 oz',
                        ])
                        ->default('16oz')
                        ->required(),
                    Forms\Components\Select::make('specs.cupType')
                        ->label('Bentuk Cup')
                        ->options([
                            'Datar' => 'Datar (Flat Bottom)',
                            'Oval' => 'Oval (U-Cup)',
                        ])
                        ->default('Oval')
                        ->required(),
                    Forms\Components\TextInput::make('specs.colorCount')
                        ->label('Jumlah Warna Sablon')
                        ->numeric()
                        ->default(1)
                        ->minValue(1)
                        ->maxValue(6)
                        ->required(),
                    Forms\Components\Select::make('specs.lidType')
                        ->label('Opsi Tutup (Lid)')
                        ->options([
                            'Tanpa Tutup' => 'Tanpa Tutup',
                            'Flat' => 'Tutup Datar (Flat Lid)',
                            'Dome' => 'Tutup Cembung (Dome Lid)',
                            'Sealer' => 'Lid Sealer Roll',
                        ])
                        ->default('Tanpa Tutup')
                        ->required(),
                ]),

            // Dynamic Specs: PLASTIK
            Forms\Components\Fieldset::make('Spesifikasi Plastik Kemasan / Kresek')
                ->columns(['default' => 1, 'sm' => 2])
                ->visible(fn (Forms\Get $get): bool => self::isCategory($get('category'), ServiceCategory::PLASTIK))
                ->schema([
                    Forms\Components\TextInput::make('specs.size')
                        ->label('Ukuran Plastik (cm)')
                        ->placeholder('Contoh: 20x30 atau 25x35')
                        ->default('20x30')
                        ->required(),
                    Forms\Components\TextInput::make('specs.plasticColor')
                        ->label('Warna Dasar Plastik')
                        ->placeholder('Contoh: Putih Susu, Hitam, Bening')
                        ->default('Putih Susu')
                        ->required(),
                    Forms\Components\TextInput::make('specs.colorCount')
                        ->label('Jumlah Warna Tinta')
                        ->numeric()
                        ->default(1)
                        ->minValue(1)
                        ->maxValue(6)
                        ->required(),
                    Forms\Components\Select::make('specs.sides')
                        ->label('Sisi Cetak')
                        ->options([
                            '1 Sisi' => '1 Sisi (Depan Saja)',
                            '2 Sisi' => '2 Sisi (Depan & Belakang)',
                        ])
                        ->default('1 Sisi')
                        ->required(),
                ]),

            // Dynamic Specs: DTF_BAJU
            Forms\Components\Fieldset::make('Spesifikasi Sablon DTF Pakaian')
                ->columns(['default' => 1, 'sm' => 2])
                ->visible(fn (Forms\Get $get): bool => self::isCategory($get('category'), ServiceCategory::DTF_BAJU))
                ->schema([
                    Forms\Components\Select::make('specs.apparelType')
                        ->label('Jenis Pakaian')
                        ->options([
                            'Kaos' => 'Kaos Cotton Combed',
                            'Polo' => 'Kaos Kerah / Polo',
                            'Hoodie' => 'Jaket / Hoodie',
                            'Flanel' => 'Kemeja / Flanel',
                            'Totebag' => 'Totebag / Souvenir Kain',
                        ])
                        ->default('Kaos')
                        ->required(),
                    Forms\Components\Select::make('specs.printArea')
                        ->label('Ukuran Area Cetak')
                        ->options([
                            'Logo Dada' => 'Logo Kecil / Dada (10x10 cm)',
                            'A4' => 'Ukuran A4 (21x29 cm)',
                            'A3' => 'Ukuran A3 (29x42 cm)',
                            'Depan + Belakang' => 'Kombinasi Depan & Belakang',
                        ])
                        ->default('A3')
                        ->required(),
                    Forms\Components\Toggle::make('specs.bringOwnApparel')
                        ->label('Pelanggan membawa pakaian/kaos polosan sendiri')
                        ->default(false)
                        ->live()
                        ->afterStateUpdated(function (bool $state, Forms\Set $set): void {
                            if ($state) {
                                $set('raw_material_id', null);
                            }
                        })
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('specs.sizeBreakdown')
                        ->label('Rincian Ukuran (S/M/L/XL/XXL)')
                        ->placeholder('Contoh: M=10, L=15, XL=5')
                        ->required()
                        ->columnSpanFull(),
                ]),

            // Dynamic Specs: STIKER
            Forms\Components\Fieldset::make('Spesifikasi Cetak Stiker')
                ->columns(['default' => 1, 'sm' => 2])
                ->visible(fn (Forms\Get $get): bool => self::isCategory($get('category'), ServiceCategory::STIKER))
                ->schema([
                    Forms\Components\Select::make('specs.material')
                        ->label('Bahan Stiker')
                        ->options([
                            'Chromo' => 'Stiker Chromo (Kertas)',
                            'Vinyl' => 'Stiker Vinyl Putih (Tahan Air)',
                            'Transparan' => 'Stiker Vinyl Transparan',
                            'Hologram' => 'Stiker Hologram',
                        ])
                        ->default('Vinyl')
                        ->required(),
                    Forms\Components\TextInput::make('specs.size')
                        ->label('Ukuran Cetak / Diameter')
                        ->placeholder('Contoh: Bulat 5cm (per lembar A3+)')
                        ->required(),
                    Forms\Components\Select::make('specs.cutType')
                        ->label('Jenis Potongan (Cutting)')
                        ->options([
                            'Kiss-Cut' => 'Kiss-Cut (Setengah Putus / Lembaran)',
                            'Die-Cut' => 'Die-Cut (Putus Satuan)',
                            'Potong Persegi' => 'Potong Lurus / Persegi',
                        ])
                        ->default('Kiss-Cut')
                        ->required(),
                    Forms\Components\Select::make('specs.lamination')
                        ->label('Laminasi Pelindung')
                        ->options([
                            'Tanpa Laminasi' => 'Tanpa Laminasi',
                            'Glossy' => 'Laminasi Glossy (Mengkilap)',
                            'Doff' => 'Laminasi Doff (Matte)',
                        ])
                        ->default('Tanpa Laminasi')
                        ->required(),
                ]),

            // Dynamic Specs: LAINNYA
            Forms\Components\Fieldset::make('Spesifikasi Khusus')
                ->visible(fn (Forms\Get $get): bool => self::isCategory($get('category'), ServiceCategory::LAINNYA))
                ->schema([
                    Forms\Components\Textarea::make('specs.customNotes')
                        ->label('Rincian Spesifikasi Pekerjaan')
                        ->rows(2)
                        ->required()
                        ->columnSpanFull(),
                ]),

            Forms\Components\Grid::make(['default' => 1, 'sm' => 3])
                ->schema([
                    Forms\Components\TextInput::make('qty')
                        ->label('Jumlah (Qty)')
                        ->numeric()
                        ->default(100)
                        ->minValue(1)
                        ->required()
                        ->live(onBlur: true),

                    Forms\Components\TextInput::make('unit_price')
                        ->label('Harga Satuan (Rp)')
                        ->prefix('Rp')
                        ->numeric()
                        ->default(0)
                        ->minValue($requireUnitPrice ? 0 : 0)
                        ->required()
                        ->live(onBlur: true),

                    Forms\Components\Placeholder::make('subtotal_preview')
                        ->label('Subtotal Item')
                        ->content(function (Forms\Get $get): string {
                            $subtotal = ((int) $get('qty')) * ((int) $get('unit_price'));

                            return 'Rp'.number_format(max(0, $subtotal), 0, ',', '.');
                        }),
                ]),

            Forms\Components\FileUpload::make('logo_file')
                ->label('File Logo / Desain Mentah (Opsional — JPG/PNG/WEBP maks 2 MB)')
                ->disk('local_uploads')
                ->visibility('private')
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(2048)
                ->downloadable()
                ->openable(),
        ];
    }

    /**
     * Suggest logical next OrderStatus for quick progression.
     */
    public static function nextSuggestedStatus(OrderStatus $current): ?OrderStatus
    {
        return match ($current) {
            OrderStatus::PENDING_REVIEW => OrderStatus::WAITING_ACC_PAYMENT,
            OrderStatus::WAITING_ACC_PAYMENT => OrderStatus::PRODUCTION_QUEUE,
            OrderStatus::PRODUCTION_QUEUE => OrderStatus::IN_PROGRESS,
            OrderStatus::IN_PROGRESS => OrderStatus::READY_FOR_PICKUP,
            OrderStatus::READY_FOR_PICKUP => OrderStatus::COMPLETED,
            default => null,
        };
    }

    /**
     * Shared status transition modal schema for both ListOrders and EditOrder.
     *
     * @return array<int, Forms\Components\Component>
     */
    public static function statusTransitionFormSchema(): array
    {
        return [
            Forms\Components\Select::make('target_status')
                ->label('Pindahkan ke Tahap')
                ->options([
                    OrderStatus::WAITING_ACC_PAYMENT->value => OrderStatus::WAITING_ACC_PAYMENT->label(),
                    OrderStatus::PRODUCTION_QUEUE->value => OrderStatus::PRODUCTION_QUEUE->label().' (Potong Stok Otomatis 1x)',
                    OrderStatus::IN_PROGRESS->value => OrderStatus::IN_PROGRESS->label(),
                    OrderStatus::READY_FOR_PICKUP->value => OrderStatus::READY_FOR_PICKUP->label(),
                    OrderStatus::COMPLETED->value => OrderStatus::COMPLETED->label(),
                ])
                ->required()
                ->native(false)
                ->live(),

            Forms\Components\Placeholder::make('unpaid_warning')
                ->label('Peringatan Pembayaran')
                ->visible(function (Forms\Get $get, ?Order $record): bool {
                    if ($record === null || $record->fresh()->remaining_balance <= 0) {
                        return false;
                    }

                    return in_array((string) $get('target_status'), [
                        OrderStatus::READY_FOR_PICKUP->value,
                        OrderStatus::COMPLETED->value,
                    ], true);
                })
                ->content(function (Forms\Get $get, ?Order $record): HtmlString {
                    $remaining = number_format($record?->fresh()->remaining_balance ?? 0, 0, ',', '.');
                    $isCompletedTarget = (string) $get('target_status') === OrderStatus::COMPLETED->value;

                    $message = $isCompletedTarget
                        ? "Pesanan masih memiliki sisa tagihan <strong>Rp{$remaining}</strong>. Lunasi terlebih dahulu lewat tombol <em>+ Bayar &rarr; Isi Sisa Tagihan</em> sebelum menandai Selesai."
                        : "Perhatian: Pesanan masih memiliki sisa tagihan <strong>Rp{$remaining}</strong>. Pastikan pelunasan diterima saat serah terima barang.";

                    return new HtmlString(
                        '<div style="padding:10px 12px;border-radius:8px;background:#fffbeb;border:1px solid rgba(180,83,9,0.25);color:#b45309;font-size:13px;">'
                        .$message
                        .'</div>'
                    );
                }),

            Forms\Components\TextInput::make('tracking_number')
                ->label('Nomor Resi Ekspedisi (Opsional)')
                ->maxLength(100)
                ->visible(fn (Forms\Get $get, ?Order $record): bool => $record?->pickup_method === PickupMethod::EXPEDITION
                    || (string) $get('target_status') === OrderStatus::READY_FOR_PICKUP->value),
        ];
    }

    /**
     * Execute status transition with unpaid guards and quick WhatsApp notification actions.
     *
     * @param  array<string, mixed>  $data
     */
    public static function executeStatusTransition(Order $record, array $data, OrderService $orderService): ?Order
    {
        $fresh = $record->fresh(['payments']);
        if ($fresh === null) {
            return null;
        }

        if ($fresh->status === OrderStatus::PENDING_REVIEW && $fresh->total_price <= 0) {
            Notification::make()
                ->warning()
                ->title('Harga pesanan masih Rp0')
                ->body('Silakan isi harga satuan pada tab "Item Layanan" terlebih dahulu sebelum mengonfirmasi pesanan.')
                ->send();

            return null;
        }

        $target = OrderStatus::from((string) $data['target_status']);

        if ($target === OrderStatus::COMPLETED && $fresh->remaining_balance > 0) {
            $remaining = number_format($fresh->remaining_balance, 0, ',', '.');

            Notification::make()
                ->danger()
                ->title("Belum bisa ditandai Selesai (Kurang Rp{$remaining})")
                ->body('Pesanan harus berstatus Lunas sebelum selesai. Gunakan aksi "+ Bayar" lalu klik "Isi Sisa Tagihan" terlebih dahulu.')
                ->persistent()
                ->send();

            return null;
        }

        try {
            if (array_key_exists('tracking_number', $data) && filled($data['tracking_number'])) {
                $fresh->update(['tracking_number' => $data['tracking_number']]);
            }

            $updated = $orderService->transitionStatus($fresh, $target);
            $waPayload = self::buildWhatsAppPayload($updated);

            $notification = Notification::make()
                ->actions([
                    NotificationAction::make('sendWa')
                        ->label('Kirim Info via WhatsApp')
                        ->url($waPayload['wa_url'], shouldOpenInNewTab: true)
                        ->button()
                        ->color('success'),
                    NotificationAction::make('openTrack')
                        ->label('Lihat /track')
                        ->url($waPayload['tracking_url'], shouldOpenInNewTab: true),
                ]);

            if ($target === OrderStatus::READY_FOR_PICKUP && $updated->remaining_balance > 0) {
                $remaining = number_format($updated->remaining_balance, 0, ',', '.');
                $notification
                    ->warning()
                    ->title("Status naik ke {$updated->status->label()} (Belum Lunas)")
                    ->body("Perhatian: Masih terdapat sisa tagihan Rp{$remaining}. Klik tombol WhatsApp untuk mengabari pelanggan.")
                    ->persistent();
            } else {
                $notification
                    ->success()
                    ->title("Status pesanan kini: {$updated->status->label()}")
                    ->body('Gunakan tombol di bawah untuk langsung mengirim pembaruan status ke WhatsApp pelanggan.');
            }

            $notification->send();

            return $updated;
        } catch (DomainException $e) {
            Notification::make()
                ->danger()
                ->title('Gagal memperbarui status')
                ->body($e->getMessage())
                ->send();

            return null;
        }
    }

    /**
     * Generate polite Indonesian WhatsApp message & wa.me deep link for an order.
     *
     * @return array{message: string, wa_url: string, tracking_url: string}
     */
    public static function buildWhatsAppPayload(Order $order, ?ShopSetting $shop = null): array
    {
        $shop ??= ShopSetting::current();
        $trackingUrl = url('/track/'.$order->uuid);

        // Delegate to Naufal's WaTemplateHelper if/when merged, otherwise use built-in template
        if (class_exists('\\App\\Helpers\\WaTemplateHelper') && method_exists('\\App\\Helpers\\WaTemplateHelper', 'forOrder')) {
            /** @var string $message */
            $message = WaTemplateHelper::forOrder($order, $shop);
        } else {
            $totalFormatted = 'Rp'.number_format($order->total_price, 0, ',', '.');
            $paidFormatted = 'Rp'.number_format($order->total_paid, 0, ',', '.');
            $remainingFormatted = 'Rp'.number_format($order->remaining_balance, 0, ',', '.');

            $statusIntro = match ($order->status) {
                OrderStatus::PENDING_REVIEW => 'Pesanan Anda telah kami terima dan sedang kami tinjau spesifikasi serta estimasi biayanya.',
                OrderStatus::WAITING_ACC_PAYMENT => 'Pesanan Anda sudah terkonfirmasi. Silakan cek pratinjau desain (ACC/revisi) dan rincian pembayaran pada tautan pelacakan di bawah.',
                OrderStatus::PRODUCTION_QUEUE => 'Desain telah disetujui dan pesanan Anda sudah masuk *Antrean Produksi*.',
                OrderStatus::IN_PROGRESS => 'Pesanan Anda saat ini sedang dalam *Proses Pengerjaan* di workshop kami.',
                OrderStatus::READY_FOR_PICKUP => 'Kabar gembira! Pesanan Anda telah selesai dikerjakan dan *Siap Diambil / Dikirim*.',
                OrderStatus::COMPLETED => 'Terima kasih! Pesanan Anda telah selesai dan diserahkan. Kami tunggu kerja sama berikutnya.',
                OrderStatus::CANCELLED => "Pesanan Anda telah dibatalkan. Alasan: {$order->cancel_reason}",
            };

            $lines = [
                "Halo Kak *{$order->customer_name}*,",
                "Berikut informasi terbaru dari *{$shop->shop_name}*:",
                '',
                "Kode Pesanan: *{$order->order_code}*",
                "Status Saat Ini: *{$order->status->label()}*",
                $statusIntro,
                '',
                "Total Tagihan: {$totalFormatted}",
                "Sudah Dibayar: {$paidFormatted}",
                "Sisa Tagihan: *{$remainingFormatted}* ({$order->payment_status_label})",
            ];

            if ($order->remaining_balance > 0 && $order->status !== OrderStatus::CANCELLED) {
                $lines[] = '';
                $lines[] = "Info Pembayaran:\n{$shop->bank_info}";
            }

            if ($order->status === OrderStatus::READY_FOR_PICKUP && ! empty($order->tracking_number)) {
                $lines[] = '';
                $lines[] = "Nomor Resi Pengiriman: *{$order->tracking_number}*";
            }

            $lines[] = '';
            $lines[] = "Pantau progres & desain pesanan Anda di sini:\n{$trackingUrl}";

            $message = implode("\n", $lines);
        }

        $normalizedCustomerWa = Order::normalizeWhatsApp($order->customer_wa);
        $waUrl = "https://wa.me/{$normalizedCustomerWa}?text=".rawurlencode($message);

        return [
            'message' => $message,
            'wa_url' => $waUrl,
            'tracking_url' => $trackingUrl,
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function serviceCategoryOptions(): array
    {
        $options = [];
        foreach (ServiceCategory::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    private static function isCategory(mixed $value, ServiceCategory $expected): bool
    {
        if ($value instanceof ServiceCategory) {
            return $value === $expected;
        }

        return (string) $value === $expected->value;
    }
}
