<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Enums\PaymentMethod;
use App\Filament\Resources\OrderResource;
use App\Filament\Resources\OrderResource\Support\OrderUiHelper;
use App\Models\Order;
use App\Services\OrderService;
use Filament\Notifications\Actions\Action as NotificationAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    protected static ?string $title = 'Input Cepat Pesanan Baru (Skenario A)';

    /**
     * Delegate creation to Fauzan's transactional OrderService::createFromAdmin()
     * so stock deduction, payment ledger, and cash_flows sync stay atomic.
     *
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        $rawItems = $data['items_input'] ?? [];
        $items = [];

        foreach ($rawItems as $row) {
            $items[] = [
                'category' => $row['category'],
                'raw_material_id' => ! empty($row['raw_material_id']) ? (int) $row['raw_material_id'] : null,
                'item_name' => $row['item_name'],
                'specs' => $row['specs'] ?? [],
                'qty' => (int) $row['qty'],
                'unit_price' => (int) ($row['unit_price'] ?? 0),
                'logo_url' => OrderUiHelper::normalizeStoredUpload($row['logo_file'] ?? null),
            ];
        }

        $initialPayment = (int) ($data['initial_payment'] ?? 0);
        $paymentMethod = PaymentMethod::from((string) ($data['initial_payment_method'] ?? PaymentMethod::TRANSFER->value));

        return app(OrderService::class)->createFromAdmin(
            data: $data,
            items: $items,
            initialPayment: $initialPayment,
            paymentMethod: $paymentMethod,
        );
    }

    protected function getCreatedNotification(): ?Notification
    {
        /** @var Order $order */
        $order = $this->getRecord()->fresh(['payments']);
        $waPayload = OrderUiHelper::buildWhatsAppPayload($order);

        return Notification::make()
            ->success()
            ->title("Pesanan {$order->order_code} berhasil dibuat")
            ->body("Tahap: {$order->status->label()} • {$order->payment_status_label}")
            ->actions([
                NotificationAction::make('sendWa')
                    ->label('Buka WhatsApp Pelanggan')
                    ->url($waPayload['wa_url'], shouldOpenInNewTab: true)
                    ->button()
                    ->color('success'),
                NotificationAction::make('openTrack')
                    ->label('Lihat /track')
                    ->url($waPayload['tracking_url'], shouldOpenInNewTab: true),
            ])
            ->persistent();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }
}
