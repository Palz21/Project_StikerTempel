<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use App\Enums\ServiceCategory;
use App\Filament\Resources\OrderResource\Support\OrderUiHelper;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RawMaterial;
use App\Services\OrderService;
use DomainException;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Item Layanan & Spesifikasi';

    protected static ?string $modelLabel = 'Item Layanan';

    public function form(Form $form): Form
    {
        return $form->schema(OrderUiHelper::itemFormSchema(requireUnitPrice: true));
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('item_name')
                    ->label('Item Layanan')
                    ->weight('semibold')
                    ->description(fn (OrderItem $record): string => OrderUiHelper::formatSpecs($record->category, $record->specs)),

                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (ServiceCategory $state): string => $state->label()),

                Tables\Columns\TextColumn::make('rawMaterial.name')
                    ->label('Bahan Baku')
                    ->placeholder('Bawa sendiri / Non-stok')
                    ->visibleFrom('md'),

                Tables\Columns\TextColumn::make('qty')
                    ->label('Qty')
                    ->numeric(decimalPlaces: 0, decimalSeparator: ',', thousandsSeparator: '.')
                    ->alignEnd(),

                Tables\Columns\TextColumn::make('unit_price')
                    ->label('Harga Satuan')
                    ->formatStateUsing(fn (int $state): string => 'Rp'.number_format($state, 0, ',', '.'))
                    ->alignEnd(),

                Tables\Columns\TextColumn::make('subtotal')
                    ->label('Subtotal')
                    ->formatStateUsing(fn (int $state): string => 'Rp'.number_format($state, 0, ',', '.'))
                    ->weight('bold')
                    ->alignEnd(),

                Tables\Columns\TextColumn::make('logo_url')
                    ->label('File Logo')
                    ->formatStateUsing(fn (?string $state): string => filled($state) ? 'Lihat Logo' : '-')
                    ->url(fn (OrderItem $record): ?string => OrderUiHelper::resolveFileUrl($record->logo_url), shouldOpenInNewTab: true)
                    ->color('info'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('+ Tambah Item')
                    ->visible(fn (): bool => ! $this->getOwnerOrder()->status->isItemEditLocked())
                    ->using(function (array $data): OrderItem {
                        $order = $this->getOwnerOrder();

                        return DB::transaction(function () use ($order, $data): OrderItem {
                            $qty = (int) $data['qty'];
                            $unitPrice = (int) ($data['unit_price'] ?? 0);
                            $rawMaterialId = ! empty($data['raw_material_id']) ? (int) $data['raw_material_id'] : null;

                            if ($order->stock_deducted && $rawMaterialId !== null) {
                                $mat = RawMaterial::query()->lockForUpdate()->find($rawMaterialId);
                                $mat?->decrement('stock_qty', $qty);
                            }

                            /** @var OrderItem $item */
                            $item = $order->items()->create([
                                'category' => $data['category'],
                                'raw_material_id' => $rawMaterialId,
                                'item_name' => $data['item_name'],
                                'specs' => $data['specs'] ?? [],
                                'qty' => $qty,
                                'unit_price' => $unitPrice,
                                'subtotal' => $qty * $unitPrice,
                                'logo_url' => OrderUiHelper::normalizeStoredUpload($data['logo_file'] ?? null),
                            ]);

                            $order->update(['total_price' => (int) $order->items()->sum('subtotal')]);

                            return $item;
                        });
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Ubah / Isi Harga')
                    ->visible(fn (): bool => ! $this->getOwnerOrder()->status->isItemEditLocked())
                    ->mutateRecordDataUsing(function (array $data): array {
                        if (! empty($data['logo_url'])) {
                            $data['logo_file'] = basename((string) $data['logo_url']);
                        }

                        return $data;
                    })
                    ->using(function (OrderItem $record, array $data, OrderService $orderService): OrderItem {
                        try {
                            $record->update([
                                'category' => $data['category'],
                                'raw_material_id' => ! empty($data['raw_material_id']) ? (int) $data['raw_material_id'] : null,
                                'item_name' => $data['item_name'],
                                'specs' => $data['specs'] ?? [],
                                'logo_url' => ! empty($data['logo_file'])
                                    ? OrderUiHelper::normalizeStoredUpload((string) $data['logo_file'])
                                    : $record->logo_url,
                            ]);

                            $orderService->updateItemQuantity(
                                item: $record->fresh(),
                                newQty: (int) $data['qty'],
                                newUnitPrice: (int) ($data['unit_price'] ?? 0),
                            );

                            return $record->fresh();
                        } catch (DomainException $e) {
                            Notification::make()
                                ->danger()
                                ->title('Gagal memperbarui item')
                                ->body($e->getMessage())
                                ->send();

                            return $record;
                        }
                    }),

                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->visible(fn (): bool => ! $this->getOwnerOrder()->status->isItemEditLocked()
                        && $this->getOwnerOrder()->items()->count() > 1)
                    ->using(function (OrderItem $record): void {
                        $order = $this->getOwnerOrder();

                        DB::transaction(function () use ($order, $record): void {
                            if ($order->stock_deducted && $record->raw_material_id !== null) {
                                $mat = RawMaterial::query()->lockForUpdate()->find($record->raw_material_id);
                                $mat?->increment('stock_qty', $record->qty);
                            }

                            $record->delete();
                            $order->update(['total_price' => (int) $order->items()->sum('subtotal')]);
                        });
                    }),
            ])
            ->bulkActions([]);
    }

    private function getOwnerOrder(): Order
    {
        /** @var Order $owner */
        $owner = $this->getOwnerRecord();

        return $owner;
    }
}
