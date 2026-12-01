<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Enums\DesignStatus;
use App\Enums\OrderStatus;
use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('+ Order Baru')
                ->icon('heroicon-o-plus'),
        ];
    }

    public function getTabs(): array
    {
        $pendingCount = Order::query()->where('status', OrderStatus::PENDING_REVIEW)->count();
        $revisionCount = Order::query()
            ->where('status', '!=', OrderStatus::CANCELLED)
            ->where('design_status', DesignStatus::REVISION_REQUESTED)
            ->count();
        $readyCount = Order::query()->where('status', OrderStatus::READY_FOR_PICKUP)->count();

        return [
            'all' => Tab::make('Semua'),

            'pending_review' => Tab::make('Perlu Review')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', OrderStatus::PENDING_REVIEW))
                ->badge($pendingCount > 0 ? $pendingCount : null)
                ->badgeColor('warning'),

            'revision' => Tab::make('Revisi Desain')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query
                    ->where('status', '!=', OrderStatus::CANCELLED)
                    ->where('design_status', DesignStatus::REVISION_REQUESTED))
                ->badge($revisionCount > 0 ? $revisionCount : null)
                ->badgeColor('warning'),

            'production' => Tab::make('Antre & Proses')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereIn('status', [
                    OrderStatus::PRODUCTION_QUEUE,
                    OrderStatus::IN_PROGRESS,
                ])),

            'ready' => Tab::make('Siap Diambil')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', OrderStatus::READY_FOR_PICKUP))
                ->badge($readyCount > 0 ? $readyCount : null)
                ->badgeColor('success'),

            'unpaid' => Tab::make('Belum Lunas')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query
                    ->whereNotIn('status', [OrderStatus::PENDING_REVIEW, OrderStatus::CANCELLED])
                    ->whereRaw('total_price > COALESCE((SELECT SUM(amount) FROM order_payments WHERE order_payments.order_id = orders.id), 0)')),

            'completed' => Tab::make('Selesai')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', OrderStatus::COMPLETED)),

            'cancelled' => Tab::make('Dibatalkan')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', OrderStatus::CANCELLED)),
        ];
    }
}
