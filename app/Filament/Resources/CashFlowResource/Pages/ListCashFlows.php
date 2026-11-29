<?php

namespace App\Filament\Resources\CashFlowResource\Pages;

use App\Enums\CashFlowType;
use App\Filament\Resources\CashFlowResource;
use App\Filament\Resources\CashFlowResource\Widgets\CashFlowSummaryOverview;
use Filament\Actions;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListCashFlows extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = CashFlowResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('+ Catat Pengeluaran')
                ->icon('heroicon-o-plus'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            CashFlowSummaryOverview::class,
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua Jurnal'),
            'income' => Tab::make('Pemasukan')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('type', CashFlowType::INCOME)),
            'expense' => Tab::make('Pengeluaran')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('type', CashFlowType::EXPENSE)),
        ];
    }
}
