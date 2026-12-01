@php
    use App\Enums\OrderStatus;
    use App\Filament\Resources\CashFlowResource;
    use App\Filament\Resources\OrderResource;
    use App\Filament\Resources\RawMaterialResource;
@endphp

<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Bespoke Studio Context Header --}}
        <div
            class="rounded-2xl border p-6"
            style="background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%); border-color: rgba(2, 132, 199, 0.16);"
        >
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                        <span>Ringkasan operasional</span>
                        <span>·</span>
                        <span style="font-family: 'IBM Plex Mono', monospace;">{{ $periodLabel }}</span>
                        <span>·</span>
                        <span
                            class="rounded-md px-2 py-0.5 text-xs font-medium"
                            style="background: #e0f2fe; color: #0369a1;"
                        >
                            {{ $userRoleLabel }}
                        </span>
                    </div>
                    <h1 class="text-2xl font-medium tracking-tight text-slate-900">
                        Meja Kerja Cindy Advertising
                    </h1>
                    <p class="text-sm text-slate-600">
                        Pantau antrean sablon, sisa tagihan pelanggan, dan ketersediaan bahan baku dari satu layar.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a
                        href="{{ OrderResource::getUrl('create') }}"
                        class="inline-flex h-10 items-center gap-2 rounded-lg px-4 text-sm font-medium text-white transition-colors"
                        style="background: #0284c7;"
                    >
                        <x-heroicon-m-plus class="h-4 w-4" />
                        <span>Order baru</span>
                    </a>

                    <a
                        href="{{ url('/order') }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex h-10 items-center gap-2 rounded-lg border bg-white px-4 text-sm font-medium text-slate-700 transition-colors hover:bg-sky-50"
                        style="border-color: rgba(15, 23, 42, 0.14);"
                    >
                        <x-heroicon-o-arrow-top-right-on-square class="h-4 w-4 text-sky-600" />
                        <span>Form publik /order</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- 4 Compact Tabular Stat Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border bg-white p-5" style="border-color: rgba(15, 23, 42, 0.08);">
                <div class="text-xs font-medium text-slate-500">Omset bulan ini</div>
                <div
                    class="mt-2 text-2xl font-medium text-slate-900"
                    style="font-family: 'IBM Plex Mono', monospace; font-variant-numeric: tabular-nums;"
                >
                    Rp{{ number_format($summary['income'], 0, ',', '.') }}
                </div>
                <div class="mt-2 text-xs text-slate-500">Total kas masuk {{ $periodLabel }}</div>
            </div>

            @if ($isOwner)
                <a
                    href="{{ CashFlowResource::getUrl('index') }}"
                    class="block rounded-2xl border bg-white p-5 transition-colors hover:bg-sky-50/40"
                    style="border-color: rgba(2, 132, 199, 0.22);"
                >
                    <div class="flex items-center justify-between text-xs font-medium text-sky-700">
                        <span>Laba bersih</span>
                        <span>Khusus Owner</span>
                    </div>
                    <div
                        class="mt-2 text-2xl font-medium"
                        style="font-family: 'IBM Plex Mono', monospace; font-variant-numeric: tabular-nums; color: {{ $summary['net_profit'] >= 0 ? '#0369a1' : '#b91c1c' }};"
                    >
                        {{ $summary['net_profit'] < 0 ? '-Rp' : 'Rp' }}{{ number_format(abs($summary['net_profit']), 0, ',', '.') }}
                    </div>
                    <div class="mt-2 text-xs text-slate-500">
                        Pengeluaran Rp{{ number_format($summary['expense'], 0, ',', '.') }}
                    </div>
                </a>
            @else
                <a
                    href="{{ OrderResource::getUrl('index') }}"
                    class="block rounded-2xl border bg-white p-5 transition-colors hover:bg-sky-50/40"
                    style="border-color: rgba(2, 132, 199, 0.22);"
                >
                    <div class="text-xs font-medium text-sky-700">Pesanan aktif berjalan</div>
                    <div
                        class="mt-2 text-2xl font-medium text-sky-700"
                        style="font-family: 'IBM Plex Mono', monospace; font-variant-numeric: tabular-nums;"
                    >
                        {{ $activeOrdersCount }}
                    </div>
                    <div class="mt-2 text-xs text-slate-500">Belum selesai dan belum batal</div>
                </a>
            @endif

            <a
                href="{{ OrderResource::getUrl('index', ['activeTab' => 'unpaid']) }}"
                class="block rounded-2xl border bg-white p-5 transition-colors hover:bg-sky-50/40"
                style="border-color: rgba(15, 23, 42, 0.08);"
            >
                <div class="text-xs font-medium text-slate-500">Total piutang aktif</div>
                <div
                    class="mt-2 text-2xl font-medium text-slate-900"
                    style="font-family: 'IBM Plex Mono', monospace; font-variant-numeric: tabular-nums;"
                >
                    Rp{{ number_format($summary['active_receivables'], 0, ',', '.') }}
                </div>
                <div class="mt-2 text-xs text-slate-500">Sisa tagihan pelanggan belum lunas</div>
            </a>

            <a
                href="{{ OrderResource::getUrl('index', ['activeTab' => 'pending_review']) }}"
                class="block rounded-2xl border bg-white p-5 transition-colors hover:bg-sky-50/40"
                style="border-color: rgba(15, 23, 42, 0.08);"
            >
                <div class="text-xs font-medium text-slate-500">Perlu tindakan segera</div>
                <div
                    class="mt-2 text-2xl font-medium"
                    style="font-family: 'IBM Plex Mono', monospace; font-variant-numeric: tabular-nums; color: {{ $summary['needs_action_count'] > 0 ? '#b45309' : '#15803d' }};"
                >
                    {{ $summary['needs_action_count'] }}
                </div>
                <div class="mt-2 text-xs text-slate-500">Pesanan masuk baru & permintaan revisi</div>
            </a>
        </div>

        {{-- Asymmetric 2/3 + 1/3 Main Visual & Operational Breakdown --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Left 8 cols: 6-Month Cash Flow Visual (Owner) OR Production Pipeline Board (Admin) --}}
            <div class="rounded-2xl border bg-white p-6 lg:col-span-8" style="border-color: rgba(15, 23, 42, 0.08);">
                @if ($isOwner && $monthlyTrend !== null)
                    <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-medium text-slate-900">Arus kas 6 bulan terakhir</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Perbandingan pemasukan order dan pengeluaran operasional per bulan</p>
                        </div>
                        <div class="flex items-center gap-4 text-xs text-slate-600">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="h-2.5 w-2.5 rounded-sm" style="background: #0284c7;"></span>
                                Pemasukan
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="h-2.5 w-2.5 rounded-sm" style="background: #cbd5e1;"></span>
                                Pengeluaran
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-6 items-end gap-3 pt-4" style="height: 240px;">
                        @foreach ($monthlyTrend['labels'] as $i => $monthLabel)
                            @php
                                $inc = $monthlyTrend['income'][$i] ?? 0;
                                $exp = $monthlyTrend['expense'][$i] ?? 0;
                                $incH = $inc > 0 ? max(8, (int) round(($inc / $maxTrendValue) * 165)) : 4;
                                $expH = $exp > 0 ? max(8, (int) round(($exp / $maxTrendValue) * 165)) : 4;
                                $isCurrentMonth = $i === count($monthlyTrend['labels']) - 1;
                            @endphp
                            <div class="flex h-full flex-col items-center justify-end gap-2">
                                <div class="flex w-full items-end justify-center gap-1.5" style="height: 175px;">
                                    <div
                                        title="Pemasukan {{ $monthLabel }}: Rp{{ number_format($inc, 0, ',', '.') }}"
                                        class="w-4 rounded-t-md sm:w-6"
                                        style="height: {{ $incH }}px; background: {{ $isCurrentMonth ? '#0284c7' : '#7dd3fc' }};"
                                    ></div>
                                    <div
                                        title="Pengeluaran {{ $monthLabel }}: Rp{{ number_format($exp, 0, ',', '.') }}"
                                        class="w-4 rounded-t-md sm:w-6"
                                        style="height: {{ $expH }}px; background: {{ $isCurrentMonth ? '#94a3b8' : '#e2e8f0' }};"
                                    ></div>
                                </div>
                                <div
                                    class="text-center text-xs {{ $isCurrentMonth ? 'font-medium text-sky-700' : 'text-slate-500' }}"
                                    style="font-family: 'IBM Plex Mono', monospace;"
                                >
                                    {{ $monthLabel }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="mb-5">
                        <h2 class="text-base font-medium text-slate-900">Antrean tahap produksi</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Distribusi pesanan aktif di setiap tahap kerja workshop</p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-5">
                        @foreach ([
                            [OrderStatus::PENDING_REVIEW, 'pending_review'],
                            [OrderStatus::WAITING_ACC_PAYMENT, 'all'],
                            [OrderStatus::PRODUCTION_QUEUE, 'production'],
                            [OrderStatus::IN_PROGRESS, 'production'],
                            [OrderStatus::READY_FOR_PICKUP, 'ready'],
                        ] as [$stage, $tab])
                            <a
                                href="{{ OrderResource::getUrl('index', ['activeTab' => $tab]) }}"
                                class="rounded-xl border p-4 transition-colors hover:bg-sky-50"
                                style="border-color: rgba(15, 23, 42, 0.08);"
                            >
                                <div class="text-xs text-slate-500">{{ $stage->label() }}</div>
                                <div
                                    class="mt-2 text-2xl font-medium text-slate-900"
                                    style="font-family: 'IBM Plex Mono', monospace;"
                                >
                                    {{ $stageCounts[$stage->value] ?? 0 }}
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right 4 cols: Ranked Service Share & Low-Stock Alerts --}}
            <div class="space-y-6 lg:col-span-4">
                <div class="rounded-2xl border bg-white p-5" style="border-color: rgba(15, 23, 42, 0.08);">
                    <h2 class="text-base font-medium text-slate-900">Proporsi 4 layanan</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Berdasarkan nilai transaksi pesanan aktif</p>

                    <div class="mt-4 space-y-3">
                        @foreach ($serviceProportion as $catKey => $catStat)
                            @continue($catKey === 'LAINNYA' && $catStat['item_count'] === 0)
                            @php
                                $pct = (int) round(($catStat['total_revenue'] / $totalServiceRevenue) * 100);
                            @endphp
                            <div>
                                <div class="mb-1 flex items-center justify-between text-xs">
                                    <span class="font-medium text-slate-700">{{ $catStat['label'] }}</span>
                                    <span class="text-slate-500" style="font-family: 'IBM Plex Mono', monospace;">
                                        {{ $catStat['item_count'] }} item · {{ $pct }}%
                                    </span>
                                </div>
                                <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full" style="width: {{ max($catStat['item_count'] > 0 ? 6 : 0, $pct) }}%; background: #0284c7;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-2xl border bg-white p-5" style="border-color: rgba(15, 23, 42, 0.08);">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-medium text-slate-900">Stok bahan menipis</h2>
                        <a href="{{ RawMaterialResource::getUrl('index', ['activeTab' => 'low_stock']) }}" class="text-xs font-medium text-sky-700 hover:underline">
                            Lihat semua
                        </a>
                    </div>

                    @if ($lowStockMaterials->isEmpty())
                        <p class="mt-3 text-xs text-slate-500">Seluruh stok bahan baku berada di atas batas minimum.</p>
                    @else
                        <div class="mt-3 divide-y divide-slate-100">
                            @foreach ($lowStockMaterials as $mat)
                                <div class="flex items-center justify-between py-2.5 text-xs">
                                    <div>
                                        <div class="font-medium text-slate-800">{{ $mat->name }}</div>
                                        <div class="text-slate-500">Min. {{ number_format($mat->min_stock, 0, ',', '.') }} {{ $mat->unit }}</div>
                                    </div>
                                    <span
                                        class="rounded-md px-2 py-1 font-medium"
                                        style="background: #fef2f2; color: #b91c1c; font-family: 'IBM Plex Mono', monospace;"
                                    >
                                        {{ number_format($mat->stock_qty, 0, ',', '.') }} {{ $mat->unit }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Recent Orders Operational Queue --}}
        <div class="rounded-2xl border bg-white p-6" style="border-color: rgba(15, 23, 42, 0.08);">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-medium text-slate-900">Pesanan terbaru</h2>
                    <p class="text-xs text-slate-500">Klik baris mana saja untuk membuka detail item, mockup, dan pembayaran</p>
                </div>
                <a href="{{ OrderResource::getUrl('index') }}" class="text-xs font-medium text-sky-700 hover:underline">
                    Buka semua pesanan
                </a>
            </div>

            @if ($recentOrders->isEmpty())
                <p class="py-6 text-center text-sm text-slate-500">Belum ada pesanan yang tercatat.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-xs font-medium text-slate-500">
                                <th class="pb-3 pr-4">Kode nota</th>
                                <th class="pb-3 pr-4">Pelanggan</th>
                                <th class="pb-3 pr-4">Tahap</th>
                                <th class="pb-3 pr-4 text-right">Total</th>
                                <th class="pb-3 text-right">Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($recentOrders as $order)
                                <tr class="transition-colors hover:bg-sky-50/50">
                                    <td class="py-3 pr-4">
                                        <a
                                            href="{{ OrderResource::getUrl('edit', ['record' => $order]) }}"
                                            class="font-medium text-sky-700 hover:underline"
                                            style="font-family: 'IBM Plex Mono', monospace;"
                                        >
                                            {{ $order->order_code }}
                                        </a>
                                    </td>
                                    <td class="py-3 pr-4">
                                        <div class="font-medium text-slate-900">{{ $order->customer_name }}</div>
                                        <div class="text-xs text-slate-500" style="font-family: 'IBM Plex Mono', monospace;">{{ $order->customer_wa }}</div>
                                    </td>
                                    <td class="py-3 pr-4">
                                        <span class="inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700">
                                            {{ $order->status->label() }}
                                        </span>
                                    </td>
                                    <td
                                        class="py-3 pr-4 text-right text-slate-800"
                                        style="font-family: 'IBM Plex Mono', monospace; font-variant-numeric: tabular-nums;"
                                    >
                                        Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 text-right">
                                        @php
                                            $payStyle = match ($order->payment_status_color) {
                                                'success' => 'background:#ecfdf5; color:#047857;',
                                                'warning' => 'background:#fffbeb; color:#b45309;',
                                                default => 'background:#f1f5f9; color:#475569;',
                                            };
                                        @endphp
                                        <span class="inline-flex rounded-md px-2 py-0.5 text-xs font-medium" style="{{ $payStyle }}">
                                            {{ $order->payment_status_label }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
