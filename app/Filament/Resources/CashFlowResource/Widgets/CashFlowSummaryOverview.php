<?php

namespace App\Filament\Resources\CashFlowResource\Widgets;

use App\Enums\CashFlowType;
use App\Filament\Resources\CashFlowResource\Pages\ListCashFlows;
use App\Services\FinanceAnalyticsService;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CashFlowSummaryOverview extends BaseWidget
{
    use InteractsWithPageTable;

    protected static ?string $pollingInterval = null;

    protected function getTablePage(): string
    {
        return ListCashFlows::class;
    }

    protected function getStats(): array
    {
        $baseQuery = $this->getPageTableQuery();

        $totalIncome = (int) (clone $baseQuery)
            ->reorder()
            ->where('type', CashFlowType::INCOME)
            ->sum('amount');

        $totalExpense = (int) (clone $baseQuery)
            ->reorder()
            ->where('type', CashFlowType::EXPENSE)
            ->sum('amount');

        $netProfit = $totalIncome - $totalExpense;
        $snapshots = app(FinanceAnalyticsService::class)->cashPeriodSnapshots();
        $todayInc = number_format($snapshots['today']['income'], 0, ',', '.');
        $yesterdayInc = number_format($snapshots['yesterday']['income'], 0, ',', '.');
        $thisWeekNet = ($snapshots['this_week']['net'] < 0 ? '-Rp' : 'Rp').number_format(abs($snapshots['this_week']['net']), 0, ',', '.');
        $lastWeekNet = ($snapshots['last_week']['net'] < 0 ? '-Rp' : 'Rp').number_format(abs($snapshots['last_week']['net']), 0, ',', '.');

        return [
            Stat::make('Total Pemasukan', 'Rp'.number_format($totalIncome, 0, ',', '.'))
                ->description("Hari ini Rp{$todayInc} | Kemarin Rp{$yesterdayInc}")
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Total Pengeluaran', 'Rp'.number_format($totalExpense, 0, ',', '.'))
                ->description('Kulakan bahan, operasional, & refund')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),

            Stat::make(
                'Laba Bersih Periode Ini',
                ($netProfit < 0 ? '-Rp' : 'Rp').number_format(abs($netProfit), 0, ',', '.')
            )
                ->description("Minggu ini {$thisWeekNet} | Minggu lalu {$lastWeekNet}")
                ->descriptionIcon('heroicon-m-scale')
                ->color($netProfit >= 0 ? 'primary' : 'warning'),
        ];
    }
}
