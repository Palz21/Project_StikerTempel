<?php

namespace App\Filament\Pages;

use App\Enums\OrderStatus;
use App\Filament\Resources\OrderResource;
use App\Models\Order;
use App\Models\RawMaterial;
use App\Models\User;
use App\Services\FinanceAnalyticsService;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationLabel = 'Ringkasan';

    protected static ?string $title = '';

    protected static string $view = 'filament.pages.dashboard';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        /** @var User|null $user */
        $user = auth()->user();
        $isOwner = $user?->isOwner() ?? false;

        $analytics = app(FinanceAnalyticsService::class);
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $summary = $analytics->summary($monthStart, $monthEnd);
        $monthlyTrend = $isOwner ? $analytics->monthlyTrend(6) : null;
        $monthlyHistory = $isOwner ? $analytics->monthlyHistoryDetails(6) : null;
        if ($monthlyHistory !== null) {
            foreach ($monthlyHistory as &$monthEntry) {
                foreach ($monthEntry['orders'] as &$ord) {
                    $ord['edit_url'] = OrderResource::getUrl('edit', ['record' => $ord['id']]);
                }
            }
            unset($monthEntry, $ord);
        }
        $cashSnapshots = $isOwner ? $analytics->cashPeriodSnapshots() : null;
        $orderSnapshots = $analytics->orderActivitySnapshots();
        $serviceProportion = $analytics->serviceProportion();

        $activeOrdersCount = Order::query()
            ->whereNotIn('status', [OrderStatus::COMPLETED, OrderStatus::CANCELLED])
            ->count();

        $lowStockMaterials = RawMaterial::query()
            ->lowStock()
            ->orderBy('stock_qty')
            ->limit(5)
            ->get();

        $recentOrders = Order::query()
            ->with(['payments', 'items'])
            ->latest()
            ->limit(6)
            ->get();

        $stageCounts = [
            OrderStatus::PENDING_REVIEW->value => Order::query()->where('status', OrderStatus::PENDING_REVIEW)->count(),
            OrderStatus::WAITING_ACC_PAYMENT->value => Order::query()->where('status', OrderStatus::WAITING_ACC_PAYMENT)->count(),
            OrderStatus::PRODUCTION_QUEUE->value => Order::query()->where('status', OrderStatus::PRODUCTION_QUEUE)->count(),
            OrderStatus::IN_PROGRESS->value => Order::query()->where('status', OrderStatus::IN_PROGRESS)->count(),
            OrderStatus::READY_FOR_PICKUP->value => Order::query()->where('status', OrderStatus::READY_FOR_PICKUP)->count(),
        ];

        $maxTrendValue = 1;
        $chartMaxScale = 300000;
        $periodTotals = [
            'income' => 0,
            'expense' => 0,
            'net_profit' => 0,
        ];

        if ($monthlyTrend !== null) {
            $allVals = array_merge($monthlyTrend['income'], $monthlyTrend['expense'], [1]);
            $maxTrendValue = max($allVals);
            $periodTotals = [
                'income' => array_sum($monthlyTrend['income']),
                'expense' => array_sum($monthlyTrend['expense']),
                'net_profit' => array_sum($monthlyTrend['net_profit']),
            ];

            if ($maxTrendValue > 0) {
                $step = match (true) {
                    $maxTrendValue >= 30_000_000 => 10_000_000,
                    $maxTrendValue >= 15_000_000 => 5_000_000,
                    $maxTrendValue >= 3_000_000 => 1_000_000,
                    $maxTrendValue >= 1_500_000 => 500_000,
                    $maxTrendValue >= 300_000 => 100_000,
                    default => 50_000,
                };
                $chartMaxScale = (int) (ceil($maxTrendValue / $step) * $step);
                if ($chartMaxScale % 3 !== 0) {
                    $chartMaxScale += (3 - ($chartMaxScale % 3)) * $step;
                }
            }
        }

        $totalServiceRevenue = max(1, array_sum(array_column($serviceProportion, 'total_revenue')));

        return [
            'isOwner' => $isOwner,
            'userName' => $user?->name ?? 'Admin',
            'userRoleLabel' => $user?->role?->label() ?? 'Admin',
            'periodLabel' => now()->translatedFormat('F Y'),
            'summary' => $summary,
            'activeOrdersCount' => $activeOrdersCount,
            'monthlyTrend' => $monthlyTrend,
            'monthlyHistory' => $monthlyHistory,
            'cashSnapshots' => $cashSnapshots,
            'orderSnapshots' => $orderSnapshots,
            'maxTrendValue' => $maxTrendValue,
            'chartMaxScale' => max(1, $chartMaxScale),
            'periodTotals' => $periodTotals,
            'serviceProportion' => $serviceProportion,
            'totalServiceRevenue' => $totalServiceRevenue,
            'lowStockMaterials' => $lowStockMaterials,
            'recentOrders' => $recentOrders,
            'stageCounts' => $stageCounts,
        ];
    }
}
