<?php

namespace App\Services;

use App\Enums\CashFlowType;
use App\Enums\DesignStatus;
use App\Enums\OrderStatus;
use App\Enums\ServiceCategory;
use App\Models\CashFlow;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class FinanceAnalyticsService
{
    public const CACHE_TTL_SECONDS = 600;

    public static function forgetAnalyticsCache(): void
    {
        Cache::forget('analytics:monthly_trend:6');
        Cache::forget('analytics:service_proportion');
    }

    /**
     * Summary KPIs for Dashboard Overview & Finance page.
     *
     * @return array{income: int, expense: int, net_profit: int, active_receivables: int, needs_action_count: int}
     */
    public function summary(?CarbonInterface $from = null, ?CarbonInterface $to = null): array
    {
        $cashQuery = CashFlow::query();
        if ($from !== null) {
            $cashQuery->where('date', '>=', $from);
        }
        if ($to !== null) {
            $cashQuery->where('date', '<=', $to);
        }

        $income = (int) (clone $cashQuery)->where('type', CashFlowType::INCOME)->sum('amount');
        $expense = (int) (clone $cashQuery)->where('type', CashFlowType::EXPENSE)->sum('amount');

        $activeOrders = Order::query()
            ->withSum('payments', 'amount')
            ->whereNotIn('status', [OrderStatus::PENDING_REVIEW, OrderStatus::CANCELLED])
            ->get();

        $activeReceivables = (int) $activeOrders->sum(function (Order $order): int {
            $paid = (int) ($order->payments_sum_amount ?? 0);

            return max(0, $order->total_price - $paid);
        });

        $needsActionCount = Order::query()
            ->where(function ($q): void {
                $q->where('status', OrderStatus::PENDING_REVIEW)
                    ->orWhere('design_status', DesignStatus::REVISION_REQUESTED);
            })
            ->where('status', '!=', OrderStatus::CANCELLED)
            ->count();

        return [
            'income' => $income,
            'expense' => $expense,
            'net_profit' => $income - $expense,
            'active_receivables' => $activeReceivables,
            'needs_action_count' => $needsActionCount,
        ];
    }

    /**
     * 6-month trend series for Filament ChartWidget (Omset vs Pengeluaran vs Laba Bersih).
     *
     * @return array{labels: array<int, string>, income: array<int, int>, expense: array<int, int>, net_profit: array<int, int>}
     */
    public function monthlyTrend(int $months = 6): array
    {
        return Cache::remember("analytics:monthly_trend:{$months}", self::CACHE_TTL_SECONDS, function () use ($months): array {
            $labels = [];
            $incomes = [];
            $expenses = [];
            $netProfits = [];

            $startMonth = Carbon::now()->startOfMonth()->subMonths($months - 1);

            for ($i = 0; $i < $months; $i++) {
                $monthStart = $startMonth->copy()->addMonths($i)->startOfMonth();
                $monthEnd = $monthStart->copy()->endOfMonth();

                $income = (int) CashFlow::query()
                    ->where('type', CashFlowType::INCOME)
                    ->whereBetween('date', [$monthStart, $monthEnd])
                    ->sum('amount');

                $expense = (int) CashFlow::query()
                    ->where('type', CashFlowType::EXPENSE)
                    ->whereBetween('date', [$monthStart, $monthEnd])
                    ->sum('amount');

                $labels[] = $monthStart->translatedFormat('M Y');
                $incomes[] = $income;
                $expenses[] = $expense;
                $netProfits[] = $income - $expense;
            }

            return [
                'labels' => $labels,
                'income' => $incomes,
                'expense' => $expenses,
                'net_profit' => $netProfits,
            ];
        });
    }

    /**
     * Order item proportion across Cindy Advertising's service categories.
     *
     * @return array<string, array{label: string, item_count: int, total_revenue: int}>
     */
    public function serviceProportion(): array
    {
        return Cache::remember('analytics:service_proportion', self::CACHE_TTL_SECONDS, function (): array {
            $rows = OrderItem::query()
                ->whereHas('order', fn ($q) => $q->whereNotIn('status', [OrderStatus::PENDING_REVIEW, OrderStatus::CANCELLED]))
                ->selectRaw('category, COUNT(*) as item_count, COALESCE(SUM(subtotal), 0) as total_revenue')
                ->groupBy('category')
                ->get()
                ->keyBy(fn ($row) => $row->category instanceof ServiceCategory ? $row->category->value : (string) $row->category);

            $result = [];
            foreach (ServiceCategory::cases() as $category) {
                $row = $rows->get($category->value);
                $result[$category->value] = [
                    'label' => $category->label(),
                    'item_count' => $row ? (int) $row->item_count : 0,
                    'total_revenue' => $row ? (int) $row->total_revenue : 0,
                ];
            }

            return $result;
        });
    }

    /**
     * Detailed monthly order & cash-flow history for interactive popout modal across the past N months.
     *
     * @return array<int, array{
     *     label: string,
     *     full_label: string,
     *     orders_count: int,
     *     cash_count: int,
     *     orders: array<int, array{id: int, code: string, customer: string, items_summary: string, total_price: int, status_label: string, payment_label: string, payment_color: string, created_at: string}>,
     *     cash_flows: array<int, array{date: string, type: string, category: string, description: string, amount: int, order_code: ?string}>
     * }>
     */
    public function monthlyHistoryDetails(int $months = 6): array
    {
        $startMonth = Carbon::now()->startOfMonth()->subMonths($months - 1);
        $endRange = $startMonth->copy()->addMonths($months - 1)->endOfMonth();

        $allOrders = Order::query()
            ->with(['items', 'payments'])
            ->whereBetween('created_at', [$startMonth, $endRange])
            ->latest('created_at')
            ->get();

        $allCashFlows = CashFlow::query()
            ->with('order')
            ->whereBetween('date', [$startMonth, $endRange])
            ->latest('date')
            ->latest('id')
            ->get();

        $details = [];
        for ($i = 0; $i < $months; $i++) {
            $mStart = $startMonth->copy()->addMonths($i)->startOfMonth();
            $mEnd = $mStart->copy()->endOfMonth();

            $monthOrders = $allOrders->filter(
                fn (Order $o): bool => $o->created_at !== null && $o->created_at->betweenIncluded($mStart, $mEnd)
            )->values();

            $monthCash = $allCashFlows->filter(
                fn (CashFlow $cf): bool => $cf->date !== null && $cf->date->betweenIncluded($mStart, $mEnd)
            )->values();

            $details[] = [
                'label' => $mStart->translatedFormat('M Y'),
                'full_label' => $mStart->translatedFormat('F Y'),
                'orders_count' => $monthOrders->count(),
                'cash_count' => $monthCash->count(),
                'orders' => $monthOrders->take(15)->map(static function (Order $o): array {
                    $firstItem = $o->items->first()?->item_name;
                    $extraItems = max(0, $o->items->count() - 1);
                    $summary = $firstItem
                        ? ($extraItems > 0 ? "{$firstItem} (+{$extraItems} item lain)" : $firstItem)
                        : 'Tanpa item';

                    return [
                        'id' => $o->id,
                        'code' => $o->order_code,
                        'customer' => $o->customer_name,
                        'items_summary' => $summary,
                        'total_price' => (int) $o->total_price,
                        'status_label' => $o->status->label(),
                        'payment_label' => $o->payment_status_label,
                        'payment_color' => $o->payment_status_color,
                        'created_at' => $o->created_at?->format('d M, H:i') ?? '-',
                    ];
                })->all(),
                'cash_flows' => $monthCash->take(20)->map(static fn (CashFlow $cf): array => [
                    'date' => $cf->date?->format('d M Y') ?? '-',
                    'type' => $cf->type->value,
                    'category' => (string) ($cf->category ?? ($cf->type === CashFlowType::INCOME ? 'Pemasukan Order' : 'Pengeluaran')),
                    'description' => (string) ($cf->description ?? '-'),
                    'amount' => (int) $cf->amount,
                    'order_code' => $cf->order?->order_code,
                ])->all(),
            ];
        }

        return $details;
    }

    /**
     * Multi-period cash flow snapshots (today, yesterday, this week, last week, this month, total balance).
     *
     * @return array<string, array{label: string, income: int, expense: int, net: int}>
     */
    public function cashPeriodSnapshots(): array
    {
        $now = Carbon::now();

        $totalIncome = (int) CashFlow::query()->where('type', CashFlowType::INCOME)->sum('amount');
        $totalExpense = (int) CashFlow::query()->where('type', CashFlowType::EXPENSE)->sum('amount');

        return [
            'today' => ['label' => 'Hari ini', ...$this->cashWindow($now->copy()->startOfDay(), $now->copy()->endOfDay())],
            'yesterday' => ['label' => 'Kemarin', ...$this->cashWindow($now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay())],
            'this_week' => ['label' => 'Minggu ini', ...$this->cashWindow($now->copy()->startOfWeek(), $now->copy()->endOfWeek())],
            'last_week' => ['label' => 'Minggu lalu', ...$this->cashWindow($now->copy()->subWeek()->startOfWeek(), $now->copy()->subWeek()->endOfWeek())],
            'this_month' => ['label' => 'Bulan ini', ...$this->cashWindow($now->copy()->startOfMonth(), $now->copy()->endOfMonth())],
            'all_time' => [
                'label' => 'Saldo kumulatif',
                'income' => $totalIncome,
                'expense' => $totalExpense,
                'net' => $totalIncome - $totalExpense,
            ],
        ];
    }

    /**
     * Operational order entry volume across recent periods (safe for Admin & Owner).
     *
     * @return array<string, array{label: string, count: int, value: int}>
     */
    public function orderActivitySnapshots(): array
    {
        $now = Carbon::now();

        return [
            'today' => ['label' => 'Hari ini', ...$this->orderWindow($now->copy()->startOfDay(), $now->copy()->endOfDay())],
            'yesterday' => ['label' => 'Kemarin', ...$this->orderWindow($now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay())],
            'this_week' => ['label' => 'Minggu ini', ...$this->orderWindow($now->copy()->startOfWeek(), $now->copy()->endOfWeek())],
            'last_week' => ['label' => 'Minggu lalu', ...$this->orderWindow($now->copy()->subWeek()->startOfWeek(), $now->copy()->subWeek()->endOfWeek())],
        ];
    }

    /**
     * @return array{income: int, expense: int, net: int}
     */
    private function cashWindow(CarbonInterface $from, CarbonInterface $to): array
    {
        $income = (int) CashFlow::query()
            ->where('type', CashFlowType::INCOME)
            ->whereBetween('date', [$from, $to])
            ->sum('amount');

        $expense = (int) CashFlow::query()
            ->where('type', CashFlowType::EXPENSE)
            ->whereBetween('date', [$from, $to])
            ->sum('amount');

        return [
            'income' => $income,
            'expense' => $expense,
            'net' => $income - $expense,
        ];
    }

    /**
     * @return array{count: int, value: int}
     */
    private function orderWindow(CarbonInterface $from, CarbonInterface $to): array
    {
        $base = Order::query()
            ->where('status', '!=', OrderStatus::CANCELLED)
            ->whereBetween('created_at', [$from, $to]);

        return [
            'count' => (int) (clone $base)->count(),
            'value' => (int) (clone $base)->sum('total_price'),
        ];
    }
}
