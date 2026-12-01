<?php

namespace App\Filament\Resources\RawMaterialResource\Pages;

use App\Filament\Resources\RawMaterialResource;
use App\Models\RawMaterial;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListRawMaterials extends ListRecords
{
    protected static string $resource = RawMaterialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Bahan Baku')
                ->icon('heroicon-o-plus'),
        ];
    }

    public function getTabs(): array
    {
        $lowCount = RawMaterial::query()->lowStock()->count();

        return [
            'all' => Tab::make('Semua Bahan'),
            'low_stock' => Tab::make('Stok Menipis')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->lowStock())
                ->badge($lowCount > 0 ? $lowCount : null)
                ->badgeColor('danger'),
            'safe_stock' => Tab::make('Stok Aman')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereColumn('stock_qty', '>', 'min_stock')),
        ];
    }
}
