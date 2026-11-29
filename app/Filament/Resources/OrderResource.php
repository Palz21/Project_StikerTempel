<?php

namespace App\Filament\Resources;

use App\Enums\DesignStatus;
use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PickupMethod;
use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers\ItemsRelationManager;
use App\Filament\Resources\OrderResource\RelationManagers\PaymentsRelationManager;
use App\Filament\Resources\OrderResource\RelationManagers\RevisionsRelationManager;
use App\Filament\Resources\OrderResource\Support\OrderUiHelper;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\PaymentService;
use DomainException;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Manajemen Pesanan';

    protected static ?string $modelLabel = 'Pesanan';

    protected static ?string $pluralModelLabel = 'Manajemen Pesanan';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()
            ->where('status', '!=', OrderStatus::CANCELLED)
            ->where(function (Builder $q): void {
                $q->where('status', OrderStatus::PENDING_REVIEW)
                    ->orWhere('design_status', DesignStatus::REVISION_REQUESTED);
            })
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Pesanan masuk baru atau menunggu revisi desain';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['payments', 'items']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identitas Pelanggan & Metode Pengambilan')
                    ->columns(['default' => 1, 'sm' => 2])
                    ->schema([
                        Forms\Components\TextInput::make('customer_name')
                            ->label('Nama Pelanggan / Usaha')
                            ->placeholder('Contoh: Kopi Senja Sidoarjo')
                            ->required()
                            ->maxLength(120),

                        Forms\Components\TextInput::make('customer_wa')
                            ->label('Nomor WhatsApp Pelanggan')
                            ->placeholder('Contoh: 081234567890')
                            ->tel()
                            ->required()
                            ->maxLength(25)
                            ->helperText('Otomatis dinormalisasi ke format 628... untuk tautan WhatsApp.'),

                        Forms\Components\Select::make('pickup_method')
                            ->label('Metode Pengambilan')
                            ->options(self::pickupMethodOptions())
                            ->default(PickupMethod::SELF_PICKUP->value)
                            ->required()
                            ->native(false)
                            ->live(),

                        Forms\Components\TextInput::make('tracking_number')
                            ->label('Nomor Resi Pengiriman / Kurir')
                            ->placeholder('Isi nomor resi jika dikirim via ekspedisi')
                            ->maxLength(100)
                            ->visible(fn (Forms\Get $get): bool => (string) ($get('pickup_method') instanceof PickupMethod
                                ? $get('pickup_method')->value
                                : $get('pickup_method')) !== PickupMethod::SELF_PICKUP->value),

                        Forms\Components\Select::make('status')
                            ->label('Tahap Awal Pesanan')
                            ->options([
                                OrderStatus::WAITING_ACC_PAYMENT->value => 'Menunggu ACC & Bayar (Default)',
                                OrderStatus::PRODUCTION_QUEUE->value => 'Langsung Antre Produksi (Desain Sudah ACC — Otomatis Potong Stok)',
                            ])
                            ->default(OrderStatus::WAITING_ACC_PAYMENT->value)
                            ->required()
                            ->native(false)
                            ->visibleOn('create'),

                        Forms\Components\Select::make('design_status')
                            ->label('Status Desain Awal')
                            ->options([
                                DesignStatus::PENDING->value => DesignStatus::PENDING->label(),
                                DesignStatus::APPROVED->value => DesignStatus::APPROVED->label(),
                            ])
                            ->default(DesignStatus::PENDING->value)
                            ->required()
                            ->native(false)
                            ->visibleOn('create'),

                        Forms\Components\Textarea::make('notes')
                            ->label('Catatan Internal / Instruksi Khusus')
                            ->placeholder('Contoh: Warna tinta emas agak tua, deadline Jumat sore')
                            ->rows(2)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ]),

                // Scenario A: Fast Input Items Repeater (only on Create; on Edit managed via ItemsRelationManager)
                Forms\Components\Section::make('Rincian Layanan & Spesifikasi Pesanan')
                    ->description('Tambahkan satu atau beberapa layanan dalam satu nota pesanan.')
                    ->visibleOn('create')
                    ->schema([
                        Forms\Components\Repeater::make('items_input')
                            ->label('Daftar Item Layanan')
                            ->defaultItems(1)
                            ->minItems(1)
                            ->addActionLabel('+ Tambah Layanan Lain')
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['item_name'] ?? 'Item Layanan Baru')
                            ->schema(OrderUiHelper::itemFormSchema(requireUnitPrice: true)),
                    ]),

                // Scenario A: Initial DP / Full Payment on Create
                Forms\Components\Section::make('Pembayaran Awal / DP (Opsional)')
                    ->description('Isi nominal Rp0 jika pelanggan belum melakukan pembayaran saat pesanan dicatat.')
                    ->columns(['default' => 1, 'sm' => 2])
                    ->visibleOn('create')
                    ->schema([
                        Forms\Components\TextInput::make('initial_payment')
                            ->label('Nominal Pembayaran Awal (Rp)')
                            ->prefix('Rp')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->required()
                            ->live(),

                        Forms\Components\Select::make('initial_payment_method')
                            ->label('Metode Pembayaran')
                            ->options(self::paymentMethodOptions())
                            ->default(PaymentMethod::TRANSFER->value)
                            ->required()
                            ->native(false),
                    ]),

                // Summary card shown on Edit page
                Forms\Components\Section::make('Ringkasan Status & Tagihan')
                    ->columns(['default' => 2, 'sm' => 4])
                    ->visibleOn('edit')
                    ->schema([
                        Forms\Components\Placeholder::make('order_code_info')
                            ->label('Kode Pesanan')
                            ->content(fn (Order $record): string => "{$record->order_code} ({$record->source->label()})"),

                        Forms\Components\Placeholder::make('workflow_status_info')
                            ->label('Tahap Pengerjaan')
                            ->content(fn (Order $record): string => $record->status->label()
                                .($record->stock_deducted ? ' • Stok Terpotong' : '')),

                        Forms\Components\Placeholder::make('design_status_info')
                            ->label('Status Desain')
                            ->content(fn (Order $record): string => "{$record->design_status->label()} (Revisi: {$record->revision_count}x)"),

                        Forms\Components\Placeholder::make('payment_summary_info')
                            ->label('Status Pembayaran')
                            ->content(fn (Order $record): string => 'Total Rp'.number_format($record->total_price, 0, ',', '.')
                                .' • '.$record->payment_status_label),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('order_code')
                    ->label('Kode Nota')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold')
                    ->description(fn (Order $record): string => $record->created_at?->format('d M Y, H:i') ?? ''),

                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->description(fn (Order $record): string => $record->customer_wa),

                Tables\Columns\TextColumn::make('customer_wa')
                    ->label('No. WA')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('source')
                    ->label('Sumber')
                    ->badge()
                    ->formatStateUsing(fn (OrderSource $state): string => $state === OrderSource::CLIENT_LINK ? 'Link Publik' : 'Input Admin')
                    ->color(fn (OrderSource $state): string => $state === OrderSource::CLIENT_LINK ? 'info' : 'gray')
                    ->visibleFrom('lg')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status Produksi')
                    ->badge()
                    ->formatStateUsing(fn (OrderStatus $state): string => $state->label())
                    ->color(fn (OrderStatus $state): string => $state->color()),

                Tables\Columns\TextColumn::make('design_status')
                    ->label('Desain')
                    ->badge()
                    ->formatStateUsing(fn (DesignStatus $state): string => $state->label())
                    ->color(fn (DesignStatus $state): string => $state->color())
                    ->visibleFrom('md')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total Harga')
                    ->formatStateUsing(fn (int $state): string => 'Rp'.number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->alignEnd()
                    ->visibleFrom('sm'),

                Tables\Columns\TextColumn::make('payment_status_label')
                    ->label('Pembayaran')
                    ->badge()
                    ->color(fn (Order $record): string => $record->payment_status_color),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Tahap Pengerjaan')
                    ->options(self::orderStatusOptions()),

                Tables\Filters\SelectFilter::make('design_status')
                    ->label('Status Desain')
                    ->options([
                        DesignStatus::PENDING->value => DesignStatus::PENDING->label(),
                        DesignStatus::WAITING_ACC->value => DesignStatus::WAITING_ACC->label(),
                        DesignStatus::REVISION_REQUESTED->value => DesignStatus::REVISION_REQUESTED->label(),
                        DesignStatus::APPROVED->value => DesignStatus::APPROVED->label(),
                    ]),
            ])
            ->actions([
                self::makeQuickPayTableAction(),
                self::makeAdvanceStatusTableAction(),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->label('Kelola Detail & Item'),

                    self::makeWaGeneratorTableAction(),

                    Tables\Actions\Action::make('openTracking')
                        ->label('Buka Link Tracking Pelanggan')
                        ->icon('heroicon-o-arrow-top-right-on-square')
                        ->color('gray')
                        ->url(fn (Order $record): string => url('/track/'.$record->uuid), shouldOpenInNewTab: true),

                    self::makeCancelOrderTableAction(),
                ])
                    ->label('Lainnya')
                    ->icon('heroicon-m-ellipsis-vertical'),
            ])
            ->bulkActions([])
            ->emptyStateHeading('Belum ada pesanan tercatat')
            ->emptyStateDescription('Klik "+ Order Baru" untuk mencatat pesanan WhatsApp/langsung, atau bagikan tautan /order kepada pelanggan.')
            ->emptyStateIcon('heroicon-o-clipboard-document-list');
    }

    public static function getRelations(): array
    {
        return [
            ItemsRelationManager::class,
            RevisionsRelationManager::class,
            PaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }

    private static function makeQuickPayTableAction(): Tables\Actions\Action
    {
        return Tables\Actions\Action::make('quickPay')
            ->label('+ Bayar')
            ->icon('heroicon-o-banknotes')
            ->color('success')
            ->visible(fn (Order $record): bool => $record->status !== OrderStatus::CANCELLED
                && $record->total_price > 0
                && ! $record->is_fully_paid)
            ->modalHeading(fn (Order $record): string => "Catat Pembayaran — {$record->order_code}")
            ->modalDescription(fn (Order $record): string => "Pelanggan: {$record->customer_name} • Sisa Tagihan: Rp"
                .number_format($record->remaining_balance, 0, ',', '.'))
            ->modalSubmitActionLabel('Simpan Pembayaran')
            ->form([
                Forms\Components\TextInput::make('amount')
                    ->label('Nominal Dibayar (Rp)')
                    ->prefix('Rp')
                    ->numeric()
                    ->minValue(1)
                    ->required()
                    ->suffixAction(
                        Forms\Components\Actions\Action::make('fillRemaining')
                            ->label('Isi Sisa Tagihan')
                            ->icon('heroicon-m-bolt')
                            ->action(function (Forms\Set $set, Order $record): void {
                                $set('amount', $record->fresh()->remaining_balance);
                            })
                    ),

                Forms\Components\Select::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options(self::paymentMethodOptions())
                    ->default(PaymentMethod::TRANSFER->value)
                    ->required()
                    ->native(false),

                Forms\Components\FileUpload::make('proof_file')
                    ->label('Bukti Pembayaran (Opsional — JPG/PNG/WEBP maks 2 MB)')
                    ->disk('local_uploads')
                    ->visibility('private')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(2048),

                Forms\Components\TextInput::make('note')
                    ->label('Catatan Pembayaran (Opsional)')
                    ->placeholder('Contoh: DP 50% via BCA / Pelunasan tunai di kasir')
                    ->maxLength(250),
            ])
            ->action(function (Order $record, array $data, PaymentService $paymentService): void {
                try {
                    $paymentService->recordPayment(
                        order: $record,
                        amount: (int) $data['amount'],
                        method: PaymentMethod::from((string) $data['payment_method']),
                        note: $data['note'] ?? null,
                        proofUrl: OrderUiHelper::normalizeStoredUpload($data['proof_file'] ?? null),
                    );

                    $fresh = $record->fresh();
                    Notification::make()
                        ->success()
                        ->title('Pembayaran tercatat & masuk Arus Kas')
                        ->body("Status pembayaran {$fresh->order_code}: {$fresh->payment_status_label}")
                        ->send();
                } catch (DomainException $e) {
                    Notification::make()
                        ->danger()
                        ->title('Gagal mencatat pembayaran')
                        ->body($e->getMessage())
                        ->send();
                }
            });
    }

    private static function makeAdvanceStatusTableAction(): Tables\Actions\Action
    {
        return Tables\Actions\Action::make('advanceStatus')
            ->label('Status')
            ->icon('heroicon-o-arrow-right-circle')
            ->color('primary')
            ->visible(fn (Order $record): bool => ! in_array($record->status, [
                OrderStatus::COMPLETED,
                OrderStatus::CANCELLED,
            ], true))
            ->modalHeading(fn (Order $record): string => "Perbarui Status — {$record->order_code}")
            ->modalDescription(function (Order $record): string {
                $desc = "Status saat ini: {$record->status->label()}";
                if ($record->remaining_balance > 0) {
                    $desc .= ' • Sisa Tagihan: Rp'.number_format($record->remaining_balance, 0, ',', '.');
                }

                return $desc;
            })
            ->fillForm(fn (Order $record): array => [
                'target_status' => (OrderUiHelper::nextSuggestedStatus($record->status) ?? $record->status)->value,
                'tracking_number' => $record->tracking_number,
            ])
            ->form([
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

                Forms\Components\TextInput::make('tracking_number')
                    ->label('Nomor Resi Ekspedisi (Opsional)')
                    ->maxLength(100)
                    ->visible(fn (Forms\Get $get, Order $record): bool => $record->pickup_method === PickupMethod::EXPEDITION
                        || (string) $get('target_status') === OrderStatus::READY_FOR_PICKUP->value),
            ])
            ->action(function (Order $record, array $data, OrderService $orderService): void {
                try {
                    if ($record->status === OrderStatus::PENDING_REVIEW && $record->total_price <= 0) {
                        Notification::make()
                            ->warning()
                            ->title('Harga pesanan masih Rp0')
                            ->body('Buka "Kelola Detail & Item" untuk mengisi harga satuan item terlebih dahulu sebelum mengonfirmasi pesanan.')
                            ->send();

                        return;
                    }

                    if (array_key_exists('tracking_number', $data) && filled($data['tracking_number'])) {
                        $record->update(['tracking_number' => $data['tracking_number']]);
                    }

                    $target = OrderStatus::from((string) $data['target_status']);
                    $updated = $orderService->transitionStatus($record, $target);

                    Notification::make()
                        ->success()
                        ->title("Status naik ke {$updated->status->label()}")
                        ->body($updated->remaining_balance > 0 && $target === OrderStatus::READY_FOR_PICKUP
                            ? 'Perhatian: Pesanan masih memiliki sisa tagihan Rp'.number_format($updated->remaining_balance, 0, ',', '.').'.'
                            : null)
                        ->send();
                } catch (DomainException $e) {
                    Notification::make()
                        ->danger()
                        ->title('Gagal mengubah status')
                        ->body($e->getMessage())
                        ->send();
                }
            });
    }

    private static function makeWaGeneratorTableAction(): Tables\Actions\Action
    {
        return Tables\Actions\Action::make('waGenerator')
            ->label('Generator Teks WhatsApp')
            ->icon('heroicon-o-chat-bubble-left-ellipsis')
            ->color('success')
            ->modalHeading(fn (Order $record): string => "Pesan WhatsApp — {$record->order_code}")
            ->modalDescription('Salin teks di bawah atau klik "Buka WhatsApp" untuk mengirim langsung ke pelanggan.')
            ->fillForm(fn (Order $record): array => OrderUiHelper::buildWhatsAppPayload($record))
            ->form([
                Forms\Components\TextInput::make('tracking_url')
                    ->label('Tautan Pelacakan Publik Pelanggan')
                    ->readOnly(),

                Forms\Components\Textarea::make('message')
                    ->label('Pratinjau Pesan WhatsApp')
                    ->rows(10)
                    ->readOnly(),
            ])
            ->modalSubmitActionLabel('Buka WhatsApp')
            ->action(function (Order $record, $livewire): void {
                $payload = OrderUiHelper::buildWhatsAppPayload($record);
                $livewire->redirect($payload['wa_url']);
            });
    }

    private static function makeCancelOrderTableAction(): Tables\Actions\Action
    {
        return Tables\Actions\Action::make('cancelOrder')
            ->label('Batalkan Pesanan (Soft Cancel)')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->visible(fn (Order $record): bool => $record->status !== OrderStatus::CANCELLED)
            ->modalHeading(fn (Order $record): string => "Batalkan Pesanan {$record->order_code}")
            ->modalDescription('Pesanan tidak dihapus permanen demi keutuhan audit arus kas. Jika ada refund, sistem otomatis mencatat pengeluaran Refund Pembatalan.')
            ->modalSubmitActionLabel('Konfirmasi Pembatalan')
            ->fillForm(fn (Order $record): array => [
                'refund_amount' => 0,
                'restore_stock' => $record->stock_deducted && $record->status === OrderStatus::PRODUCTION_QUEUE,
            ])
            ->form([
                Forms\Components\Textarea::make('cancel_reason')
                    ->label('Alasan Pembatalan')
                    ->placeholder('Contoh: Pelanggan membatalkan acara sebelum naik cetak')
                    ->required()
                    ->rows(2)
                    ->maxLength(500),

                Forms\Components\Toggle::make('restore_stock')
                    ->label('Kembalikan stok bahan baku polosan ke gudang?')
                    ->helperText('Aktifkan jika bahan polosan belum tersentuh tinta/cetak. Matikan jika bahan sudah telanjur rusak/tercetak.')
                    ->visible(fn (Order $record): bool => (bool) $record->stock_deducted),

                Forms\Components\TextInput::make('refund_amount')
                    ->label('Nominal Refund ke Pelanggan (Rp)')
                    ->prefix('Rp')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->maxValue(fn (Order $record): int => $record->total_paid)
                    ->visible(fn (Order $record): bool => $record->total_paid > 0)
                    ->helperText(fn (Order $record): string => 'Maksimal sebesar pembayaran masuk: Rp'
                        .number_format($record->total_paid, 0, ',', '.')),
            ])
            ->action(function (Order $record, array $data, OrderService $orderService): void {
                try {
                    $orderService->cancelOrder(
                        order: $record,
                        reason: (string) $data['cancel_reason'],
                        refundAmount: (int) ($data['refund_amount'] ?? 0),
                        restoreStock: (bool) ($data['restore_stock'] ?? false),
                    );

                    Notification::make()
                        ->success()
                        ->title('Pesanan telah dibatalkan (Soft Cancel)')
                        ->send();
                } catch (DomainException $e) {
                    Notification::make()
                        ->danger()
                        ->title('Gagal membatalkan pesanan')
                        ->body($e->getMessage())
                        ->send();
                }
            });
    }

    /**
     * @return array<string, string>
     */
    private static function pickupMethodOptions(): array
    {
        $options = [];
        foreach (PickupMethod::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    /**
     * @return array<string, string>
     */
    private static function paymentMethodOptions(): array
    {
        $options = [];
        foreach (PaymentMethod::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    /**
     * @return array<string, string>
     */
    private static function orderStatusOptions(): array
    {
        $options = [];
        foreach (OrderStatus::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
