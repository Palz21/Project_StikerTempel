<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Enums\OrderStatus;
use App\Filament\Resources\OrderResource;
use App\Filament\Resources\OrderResource\Support\OrderUiHelper;
use App\Models\Order;
use App\Services\OrderService;
use DomainException;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('advanceStage')
                ->label('Ubah Status Produksi')
                ->icon('heroicon-o-arrow-right-circle')
                ->color('primary')
                ->visible(fn (): bool => ! in_array($this->getRecord()->status, [
                    OrderStatus::COMPLETED,
                    OrderStatus::CANCELLED,
                ], true))
                ->fillForm(function (): array {
                    /** @var Order $record */
                    $record = $this->getRecord();

                    return [
                        'target_status' => (OrderUiHelper::nextSuggestedStatus($record->status) ?? $record->status)->value,
                    ];
                })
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
                        ->native(false),
                ])
                ->action(function (array $data, OrderService $orderService): void {
                    /** @var Order $record */
                    $record = $this->getRecord();

                    if ($record->status === OrderStatus::PENDING_REVIEW && $record->fresh()->total_price <= 0) {
                        Notification::make()
                            ->warning()
                            ->title('Harga pesanan masih Rp0')
                            ->body('Silakan isi harga satuan pada tab "Item Layanan" di bawah sebelum mengonfirmasi pesanan.')
                            ->send();

                        return;
                    }

                    try {
                        $updated = $orderService->transitionStatus($record, OrderStatus::from((string) $data['target_status']));
                        $this->refreshFormData(['status', 'stock_deducted']);

                        Notification::make()
                            ->success()
                            ->title("Status pesanan kini: {$updated->status->label()}")
                            ->send();
                    } catch (DomainException $e) {
                        Notification::make()
                            ->danger()
                            ->title('Gagal memperbarui status')
                            ->body($e->getMessage())
                            ->send();
                    }
                }),

            Actions\Action::make('waMessage')
                ->label('Generator WA')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->color('success')
                ->fillForm(function (): array {
                    /** @var Order $record */
                    $record = $this->getRecord()->fresh(['payments']);

                    return OrderUiHelper::buildWhatsAppPayload($record);
                })
                ->form([
                    Forms\Components\TextInput::make('tracking_url')
                        ->label('Tautan Pelacakan Publik (/track/{uuid})')
                        ->readOnly(),

                    Forms\Components\Textarea::make('message')
                        ->label('Pesan WhatsApp Siap Kirim')
                        ->rows(10)
                        ->readOnly(),
                ])
                ->modalSubmitActionLabel('Buka WhatsApp')
                ->action(function (): void {
                    /** @var Order $record */
                    $record = $this->getRecord()->fresh(['payments']);
                    $payload = OrderUiHelper::buildWhatsAppPayload($record);
                    $this->redirect($payload['wa_url']);
                }),

            Actions\Action::make('openTrackingPage')
                ->label('Lihat /track')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn (): string => url('/track/'.$this->getRecord()->uuid), shouldOpenInNewTab: true),

            Actions\Action::make('softCancel')
                ->label('Batalkan')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn (): bool => $this->getRecord()->status !== OrderStatus::CANCELLED)
                ->fillForm(function (): array {
                    /** @var Order $record */
                    $record = $this->getRecord();

                    return [
                        'refund_amount' => 0,
                        'restore_stock' => $record->stock_deducted && $record->status === OrderStatus::PRODUCTION_QUEUE,
                    ];
                })
                ->form([
                    Forms\Components\Textarea::make('cancel_reason')
                        ->label('Alasan Pembatalan')
                        ->required()
                        ->rows(2)
                        ->maxLength(500),

                    Forms\Components\Toggle::make('restore_stock')
                        ->label('Kembalikan stok bahan baku polosan ke gudang?')
                        ->visible(fn (): bool => (bool) $this->getRecord()->stock_deducted),

                    Forms\Components\TextInput::make('refund_amount')
                        ->label('Nominal Refund (Rp)')
                        ->prefix('Rp')
                        ->numeric()
                        ->default(0)
                        ->minValue(0)
                        ->maxValue(fn (): int => $this->getRecord()->fresh()->total_paid)
                        ->visible(fn (): bool => $this->getRecord()->fresh()->total_paid > 0),
                ])
                ->action(function (array $data, OrderService $orderService): void {
                    /** @var Order $record */
                    $record = $this->getRecord();

                    try {
                        $orderService->cancelOrder(
                            order: $record,
                            reason: (string) $data['cancel_reason'],
                            refundAmount: (int) ($data['refund_amount'] ?? 0),
                            restoreStock: (bool) ($data['restore_stock'] ?? false),
                        );

                        $this->refreshFormData(['status', 'cancelled_at', 'cancel_reason', 'refund_amount', 'stock_deducted']);

                        Notification::make()
                            ->success()
                            ->title('Pesanan dibatalkan (Soft Cancel)')
                            ->send();
                    } catch (DomainException $e) {
                        Notification::make()
                            ->danger()
                            ->title('Gagal membatalkan pesanan')
                            ->body($e->getMessage())
                            ->send();
                    }
                }),
        ];
    }
}
