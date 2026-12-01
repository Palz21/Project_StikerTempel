<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Filament\Resources\OrderResource\Support\OrderUiHelper;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Services\PaymentService;
use DomainException;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected static ?string $title = 'Riwayat Pembayaran (Payment Ledger)';

    protected static ?string $modelLabel = 'Pembayaran';

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('paid_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('paid_at')
                    ->label('Waktu Bayar')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Metode')
                    ->badge()
                    ->formatStateUsing(fn (PaymentMethod $state): string => $state->label())
                    ->color('info'),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Nominal Masuk')
                    ->formatStateUsing(fn (int $state): string => 'Rp'.number_format($state, 0, ',', '.'))
                    ->weight('bold')
                    ->color('success')
                    ->alignEnd(),

                Tables\Columns\TextColumn::make('note')
                    ->label('Catatan')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('proof_url')
                    ->label('Bukti Transfer')
                    ->formatStateUsing(fn (?string $state): string => filled($state) ? 'Lihat Bukti' : '-')
                    ->url(fn (OrderPayment $record): ?string => OrderUiHelper::resolveFileUrl($record->proof_url), shouldOpenInNewTab: true)
                    ->color('primary'),
            ])
            ->headerActions([
                Tables\Actions\Action::make('recordPayment')
                    ->label('+ Catat Pembayaran')
                    ->icon('heroicon-o-plus-circle')
                    ->color('success')
                    ->visible(fn (): bool => $this->getOwnerOrder()->status !== OrderStatus::CANCELLED
                        && $this->getOwnerOrder()->total_price > 0
                        && ! $this->getOwnerOrder()->fresh()->is_fully_paid)
                    ->modalHeading('Catat Pembayaran Pelanggan')
                    ->modalDescription(fn (): string => 'Sisa Tagihan Saat Ini: Rp'
                        .number_format($this->getOwnerOrder()->fresh()->remaining_balance, 0, ',', '.'))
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
                                    ->action(function (Forms\Set $set): void {
                                        $set('amount', $this->getOwnerOrder()->fresh()->remaining_balance);
                                    })
                            ),

                        Forms\Components\Select::make('payment_method')
                            ->label('Metode Pembayaran')
                            ->options([
                                PaymentMethod::TRANSFER->value => PaymentMethod::TRANSFER->label(),
                                PaymentMethod::TUNAI->value => PaymentMethod::TUNAI->label(),
                                PaymentMethod::QRIS->value => PaymentMethod::QRIS->label(),
                            ])
                            ->default(PaymentMethod::TRANSFER->value)
                            ->required()
                            ->native(false),

                        Forms\Components\FileUpload::make('proof_file')
                            ->label('Unggah Bukti Transfer (Opsional — JPG/PNG/WEBP maks 2 MB)')
                            ->disk('local_uploads')
                            ->visibility('private')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(2048),

                        Forms\Components\TextInput::make('note')
                            ->label('Catatan (Opsional)')
                            ->placeholder('Contoh: Cicilan ke-1 / Pelunasan')
                            ->maxLength(250),
                    ])
                    ->action(function (array $data, PaymentService $paymentService): void {
                        try {
                            $paymentService->recordPayment(
                                order: $this->getOwnerOrder(),
                                amount: (int) $data['amount'],
                                method: PaymentMethod::from((string) $data['payment_method']),
                                note: $data['note'] ?? null,
                                proofUrl: OrderUiHelper::normalizeStoredUpload($data['proof_file'] ?? null),
                            );

                            Notification::make()
                                ->success()
                                ->title('Pembayaran dicatat & otomatis masuk ke Arus Kas')
                                ->send();
                        } catch (DomainException $e) {
                            Notification::make()
                                ->danger()
                                ->title('Gagal mencatat pembayaran')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),

                Tables\Actions\Action::make('payRemaining')
                    ->label('Isi & Lunasi Sisa Tagihan')
                    ->icon('heroicon-o-bolt')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->modalHeading('Lunasi Seluruh Sisa Tagihan?')
                    ->modalDescription(fn (): string => 'Sistem akan mencatat pelunasan sebesar Rp'
                        .number_format($this->getOwnerOrder()->fresh()->remaining_balance, 0, ',', '.')
                        .' dan menyinkronkannya ke Arus Kas.')
                    ->visible(fn (): bool => $this->getOwnerOrder()->status !== OrderStatus::CANCELLED
                        && $this->getOwnerOrder()->fresh()->remaining_balance > 0)
                    ->form([
                        Forms\Components\Select::make('payment_method')
                            ->label('Metode Pelunasan')
                            ->options([
                                PaymentMethod::TRANSFER->value => PaymentMethod::TRANSFER->label(),
                                PaymentMethod::TUNAI->value => PaymentMethod::TUNAI->label(),
                                PaymentMethod::QRIS->value => PaymentMethod::QRIS->label(),
                            ])
                            ->default(PaymentMethod::TRANSFER->value)
                            ->required()
                            ->native(false),
                    ])
                    ->action(function (array $data, PaymentService $paymentService): void {
                        try {
                            $paymentService->payRemainingBalance(
                                order: $this->getOwnerOrder(),
                                method: PaymentMethod::from((string) $data['payment_method']),
                            );

                            Notification::make()
                                ->success()
                                ->title('Pembayaran telah lunas')
                                ->send();
                        } catch (DomainException $e) {
                            Notification::make()
                                ->danger()
                                ->title('Gagal melunasi sisa tagihan')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),
            ])
            ->actions([])
            ->bulkActions([])
            ->emptyStateHeading('Belum ada pembayaran masuk')
            ->emptyStateDescription('Catat DP, cicilan, atau pelunasan. Setiap transaksi otomatis tercatat sebagai Pemasukan di Arus Kas.')
            ->emptyStateIcon('heroicon-o-banknotes');
    }

    private function getOwnerOrder(): Order
    {
        /** @var Order $owner */
        $owner = $this->getOwnerRecord();

        return $owner;
    }
}
