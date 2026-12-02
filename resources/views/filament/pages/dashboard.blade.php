@php
    use App\Enums\OrderStatus;
    use App\Filament\Resources\CashFlowResource;
    use App\Filament\Resources\OrderResource;
    use App\Filament\Resources\RawMaterialResource;
@endphp

<x-filament-panels::page>
    <div class="ca-stack">
        {{-- Context Header --}}
        <div class="ca-hero">
            <div>
                <div class="ca-meta">
                    <span>Ringkasan operasional</span>
                    <span style="opacity:0.45;" aria-hidden="true">|</span>
                    <span class="ca-mono">{{ $periodLabel }}</span>
                    <span style="opacity:0.45;" aria-hidden="true">|</span>
                    <span class="ca-pill-sky">{{ $userRoleLabel }}</span>
                </div>
                <h1 class="ca-hero-title">Meja Kerja Cindy Advertising</h1>
                <p class="ca-hero-sub">
                    Pantau antrean sablon, sisa tagihan pelanggan, dan ketersediaan bahan baku dalam satu layar.
                </p>
            </div>

            <div class="ca-actions">
                <a href="{{ OrderResource::getUrl('create') }}" wire:navigate class="ca-btn ca-btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Order baru</span>
                </a>

                <a href="{{ url('/order') }}" target="_blank" rel="noopener" class="ca-btn ca-btn-secondary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                    </svg>
                    <span>Form publik /order</span>
                </a>
            </div>
        </div>

        {{-- 4 KPI Stat Cards --}}
        <div class="ca-kpi-grid">
            <div class="ca-card">
                <div class="ca-kpi-label"><span>Omset bulan ini</span></div>
                <div class="ca-kpi-value">Rp{{ number_format($summary['income'], 0, ',', '.') }}</div>
                <div class="ca-kpi-foot">Total kas masuk {{ $periodLabel }}</div>
            </div>

            @if ($isOwner)
                <a href="{{ CashFlowResource::getUrl('index') }}" wire:navigate class="ca-card ca-card-highlight ca-card-link">
                    <div class="ca-kpi-label" style="color: var(--ca-sky-dark);">
                        <span>Laba bersih</span>
                        <span class="ca-pill-sky">Owner</span>
                    </div>
                    <div class="ca-kpi-value" style="color: {{ $summary['net_profit'] >= 0 ? '#0284c7' : '#dc2626' }};">
                        {{ $summary['net_profit'] < 0 ? '-Rp' : 'Rp' }}{{ number_format(abs($summary['net_profit']), 0, ',', '.') }}
                    </div>
                    <div class="ca-kpi-foot">Pengeluaran Rp{{ number_format($summary['expense'], 0, ',', '.') }}</div>
                </a>
            @else
                <a href="{{ OrderResource::getUrl('index') }}" wire:navigate class="ca-card ca-card-highlight ca-card-link">
                    <div class="ca-kpi-label" style="color: var(--ca-sky-dark);"><span>Pesanan aktif berjalan</span></div>
                    <div class="ca-kpi-value" style="color: #0284c7;">{{ $activeOrdersCount }}</div>
                    <div class="ca-kpi-foot">Belum selesai dan belum dibatalkan</div>
                </a>
            @endif

            <a href="{{ OrderResource::getUrl('index', ['activeTab' => 'unpaid']) }}" wire:navigate class="ca-card ca-card-link">
                <div class="ca-kpi-label"><span>Total piutang aktif</span></div>
                <div class="ca-kpi-value">Rp{{ number_format($summary['active_receivables'], 0, ',', '.') }}</div>
                <div class="ca-kpi-foot">Sisa tagihan pelanggan belum lunas</div>
            </a>

            <a href="{{ OrderResource::getUrl('index', ['activeTab' => 'pending_review']) }}" wire:navigate class="ca-card ca-card-link">
                <div class="ca-kpi-label"><span>Perlu tindakan segera</span></div>
                <div class="ca-kpi-value" style="color: {{ $summary['needs_action_count'] > 0 ? '#d97706' : '#059669' }};">
                    {{ $summary['needs_action_count'] }}
                </div>
                <div class="ca-kpi-foot">Pesanan masuk baru & permintaan revisi</div>
            </a>
        </div>

        {{-- Asymmetric 2/3 + 1/3 Main Visual & Side Lists --}}
        <div class="ca-main-grid">
            <div class="ca-card">
                @if ($isOwner && $monthlyTrend !== null)
                    @php
                        $formatShortRp = static function (int $amount): string {
                            $abs = abs($amount);
                            $prefix = $amount < 0 ? '-' : '';
                            if ($abs >= 1_000_000) {
                                $val = round($abs / 1_000_000, 1);
                                $formatted = fmod($val, 1.0) === 0.0 ? (string) (int) $val : str_replace('.', ',', (string) $val);

                                return $prefix.'Rp'.$formatted.' jt';
                            }
                            if ($abs >= 1_000) {
                                return $prefix.'Rp'.(int) round($abs / 1_000).' rb';
                            }

                            return $prefix.'Rp'.$abs;
                        };

                        $chartSeries = [];
                        $lastChartIdx = max(0, count($monthlyTrend['labels']) - 1);
                        foreach ($monthlyTrend['labels'] as $i => $monthLabel) {
                            $incVal = (int) ($monthlyTrend['income'][$i] ?? 0);
                            $expVal = (int) ($monthlyTrend['expense'][$i] ?? 0);
                            $netVal = (int) ($monthlyTrend['net_profit'][$i] ?? ($incVal - $expVal));
                            $marginPct = $incVal > 0 ? (int) round(($netVal / $incVal) * 100) : 0;

                            $chartSeries[] = [
                                'label' => $monthLabel,
                                'incomeFmt' => 'Rp'.number_format($incVal, 0, ',', '.'),
                                'expenseFmt' => 'Rp'.number_format($expVal, 0, ',', '.'),
                                'netFmt' => ($netVal < 0 ? '-Rp' : 'Rp').number_format(abs($netVal), 0, ',', '.'),
                                'isNegative' => $netVal < 0,
                                'margin' => $marginPct.'%',
                            ];
                        }

                        $yTicks = [
                            ['top' => '0%', 'label' => $formatShortRp($chartMaxScale)],
                            ['top' => '33.33%', 'label' => $formatShortRp((int) round(($chartMaxScale * 2) / 3))],
                            ['top' => '66.66%', 'label' => $formatShortRp((int) round($chartMaxScale / 3))],
                        ];
                    @endphp

                    <div
                        x-data="{
                            activeIdx: {{ $lastChartIdx }},
                            series: @js($chartSeries),
                            get current() {
                                return this.series[this.activeIdx] || this.series[0];
                            }
                        }"
                    >
                        <div class="ca-section-head">
                            <div>
                                <h2 class="ca-section-title">Arus kas 6 bulan terakhir</h2>
                                <p class="ca-section-sub">Arahkan kursor atau ketuk kolom bulan untuk melihat rincian pemasukan dan laba bersih</p>
                            </div>
                            <div class="ca-legend">
                                <span class="ca-legend-item">
                                    <span class="ca-dot" style="background: #0284c7;"></span>
                                    Pemasukan
                                </span>
                                <span class="ca-legend-item">
                                    <span class="ca-dot" style="background: #94a3b8;"></span>
                                    Pengeluaran
                                </span>
                            </div>
                        </div>

                        {{-- Interactive Selected Month Inspector --}}
                        <div class="ca-chart-inspector" aria-live="polite">
                            <div>
                                <div class="ca-insp-label">Periode terpilih</div>
                                <div class="ca-insp-val" style="color: var(--ca-sky-dark);" x-text="current.label"></div>
                            </div>
                            <div>
                                <div class="ca-insp-label">Pemasukan</div>
                                <div class="ca-insp-val" x-text="current.incomeFmt"></div>
                            </div>
                            <div>
                                <div class="ca-insp-label">Pengeluaran</div>
                                <div class="ca-insp-val" style="color: var(--ca-secondary);" x-text="current.expenseFmt"></div>
                            </div>
                            <div>
                                <div class="ca-insp-label">Laba bersih (<span x-text="current.margin"></span>)</div>
                                <div
                                    class="ca-insp-val"
                                    :style="{ color: current.isNegative ? '#dc2626' : '#047857' }"
                                    x-text="current.netFmt"
                                ></div>
                            </div>
                        </div>

                        <div class="ca-chart-frame">
                            <div class="ca-chart-yaxis" aria-hidden="true">
                                @foreach ($yTicks as $tick)
                                    <span class="ca-chart-ylabel" style="top: {{ $tick['top'] }};">{{ $tick['label'] }}</span>
                                @endforeach
                                <span class="ca-chart-ylabel" style="top: 100%;">Rp0</span>
                            </div>

                            <div class="ca-chart-scroll">
                                <div class="ca-chart-stage">
                                    <div class="ca-chart-ygrid">
                                        @foreach ($yTicks as $tick)
                                            <div class="ca-chart-yrow" style="top: {{ $tick['top'] }};"></div>
                                        @endforeach

                                        <div class="ca-chart-cols">
                                            @foreach ($monthlyTrend['labels'] as $i => $monthLabel)
                                                @php
                                                    $inc = (int) ($monthlyTrend['income'][$i] ?? 0);
                                                    $exp = (int) ($monthlyTrend['expense'][$i] ?? 0);
                                                    $incPct = $inc > 0 ? max(4, min(100, (int) round(($inc / $chartMaxScale) * 100))) : 2;
                                                    $expPct = $exp > 0 ? max(4, min(100, (int) round(($exp / $chartMaxScale) * 100))) : 2;
                                                    $isCurrentMonth = $i === $lastChartIdx;
                                                @endphp
                                                <button
                                                    type="button"
                                                    class="ca-chart-col"
                                                    :class="{ 'is-active': activeIdx === {{ $i }} }"
                                                    x-on:mouseenter="activeIdx = {{ $i }}"
                                                    x-on:focus="activeIdx = {{ $i }}"
                                                    x-on:click="activeIdx = {{ $i }}"
                                                    title="Rincian {{ $monthLabel }}: Pemasukan Rp{{ number_format($inc, 0, ',', '.') }}, Pengeluaran Rp{{ number_format($exp, 0, ',', '.') }}"
                                                >
                                                    <div class="ca-chart-bars">
                                                        <div
                                                            class="ca-bar"
                                                            style="height: {{ $incPct }}%; background: {{ $isCurrentMonth ? '#0284c7' : '#38bdf8' }};"
                                                        ></div>
                                                        <div
                                                            class="ca-bar"
                                                            style="height: {{ $expPct }}%; background: {{ $isCurrentMonth ? '#64748b' : '#cbd5e1' }};"
                                                        ></div>
                                                    </div>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="ca-chart-xrow">
                                        @foreach ($monthlyTrend['labels'] as $i => $monthLabel)
                                            @php
                                                $isCurrentMonth = $i === $lastChartIdx;
                                            @endphp
                                            <div
                                                class="ca-chart-label {{ $isCurrentMonth ? 'ca-chart-label-active' : '' }}"
                                                :class="{ 'ca-chart-label-active': activeIdx === {{ $i }} }"
                                            >
                                                {{ $monthLabel }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="ca-chart-footer">
                            <span>
                                Total masuk 6 bulan:
                                <strong class="ca-mono" style="color: var(--ca-ink);">Rp{{ number_format($periodTotals['income'], 0, ',', '.') }}</strong>
                            </span>
                            <span>
                                Total keluar:
                                <strong class="ca-mono" style="color: var(--ca-ink);">Rp{{ number_format($periodTotals['expense'], 0, ',', '.') }}</strong>
                            </span>
                            <span>
                                Akumulasi laba bersih:
                                <strong class="ca-mono" style="color: {{ $periodTotals['net_profit'] >= 0 ? '#047857' : '#dc2626' }};">
                                    {{ $periodTotals['net_profit'] < 0 ? '-Rp' : 'Rp' }}{{ number_format(abs($periodTotals['net_profit']), 0, ',', '.') }}
                                </strong>
                            </span>
                        </div>
                    </div>
                @else
                    <div class="ca-section-head">
                        <div>
                            <h2 class="ca-section-title">Antrean tahap produksi</h2>
                            <p class="ca-section-sub">Distribusi pesanan aktif di setiap tahap kerja toko</p>
                        </div>
                    </div>

                    <div class="ca-stage-grid">
                        @foreach ([
                            [OrderStatus::PENDING_REVIEW, 'pending_review'],
                            [OrderStatus::WAITING_ACC_PAYMENT, 'all'],
                            [OrderStatus::PRODUCTION_QUEUE, 'production'],
                            [OrderStatus::IN_PROGRESS, 'production'],
                            [OrderStatus::READY_FOR_PICKUP, 'ready'],
                        ] as [$stage, $tab])
                            <a href="{{ OrderResource::getUrl('index', ['activeTab' => $tab]) }}" wire:navigate class="ca-stage-card">
                                <div style="font-size: 12px; color: var(--ca-muted);">{{ $stage->label() }}</div>
                                <div class="ca-kpi-value" style="margin-top: 8px;">{{ $stageCounts[$stage->value] ?? 0 }}</div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="ca-stack" style="gap: 16px;">
                <div class="ca-card">
                    <div class="ca-section-head" style="margin-bottom: 12px;">
                        <div>
                            <h2 class="ca-section-title">Proporsi 4 layanan</h2>
                            <p class="ca-section-sub">Berdasarkan nilai transaksi pesanan aktif</p>
                        </div>
                    </div>

                    <div class="ca-stack" style="gap: 12px;">
                        @php
                            $catColors = [
                                'CUP' => '#0284c7',
                                'PLASTIK' => '#0ea5e9',
                                'DTF_BAJU' => '#2563eb',
                                'STIKER' => '#0369a1',
                                'LAINNYA' => '#64748b',
                            ];
                        @endphp
                        @foreach ($serviceProportion as $catKey => $catStat)
                            @continue($catKey === 'LAINNYA' && $catStat['item_count'] === 0)
                            @php
                                $pct = (int) round(($catStat['total_revenue'] / $totalServiceRevenue) * 100);
                                $barColor = $catColors[$catKey] ?? '#0284c7';
                            @endphp
                            <div>
                                <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:baseline; gap:4px 8px; font-size:12px;">
                                    <span style="display:inline-flex; align-items:center; gap:6px; font-weight:600; color:var(--ca-ink);">
                                        <span class="ca-dot" style="width:8px; height:8px; border-radius:999px; background:{{ $barColor }};"></span>
                                        {{ $catStat['label'] }}
                                    </span>
                                    <span class="ca-mono" style="color:var(--ca-muted); font-size:11.5px;">
                                        Rp{{ number_format($catStat['total_revenue'], 0, ',', '.') }} ({{ $pct }}%)
                                    </span>
                                </div>
                                <div style="font-size:11px; color:var(--ca-muted); margin-top:2px;">
                                    {{ $catStat['item_count'] }} item tercatat
                                </div>
                                <div class="ca-bar-track">
                                    <div class="ca-bar-fill" style="width: {{ max($catStat['item_count'] > 0 ? 6 : 0, $pct) }}%; background: {{ $barColor }};"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="ca-card">
                    <div class="ca-section-head" style="margin-bottom: 8px;">
                        <h2 class="ca-section-title">Stok bahan menipis</h2>
                        <a href="{{ RawMaterialResource::getUrl('index', ['activeTab' => 'low_stock']) }}" wire:navigate class="ca-link">Lihat semua</a>
                    </div>

                    @if ($lowStockMaterials->isEmpty())
                        <p class="ca-section-sub">Seluruh stok bahan baku berada di atas batas minimum.</p>
                    @else
                        <div>
                            @foreach ($lowStockMaterials as $mat)
                                <a href="{{ RawMaterialResource::getUrl('edit', ['record' => $mat]) }}" wire:navigate class="ca-list-row ca-list-row-link">
                                    <div>
                                        <div style="font-weight:500; color:var(--ca-ink);">{{ $mat->name }}</div>
                                        <div style="font-size:12px; color:var(--ca-muted);">Min. {{ number_format($mat->min_stock, 0, ',', '.') }} {{ $mat->unit }}</div>
                                    </div>
                                    <span class="ca-badge-danger">{{ number_format($mat->stock_qty, 0, ',', '.') }} {{ $mat->unit }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Recent Orders Table + Stage Quick Filter Pills --}}
        <div class="ca-card">
            <div class="ca-section-head">
                <div>
                    <h2 class="ca-section-title">Pesanan terbaru</h2>
                    <p class="ca-section-sub">Klik kode nota untuk membuka detail item, mockup, dan catatan pembayaran</p>
                </div>
                <a href="{{ OrderResource::getUrl('index') }}" wire:navigate class="ca-link">Buka semua pesanan</a>
            </div>

            <div class="ca-stage-strip" aria-label="Filter cepat tahap produksi">
                @foreach ([
                    [OrderStatus::PENDING_REVIEW, 'pending_review'],
                    [OrderStatus::WAITING_ACC_PAYMENT, 'all'],
                    [OrderStatus::PRODUCTION_QUEUE, 'production'],
                    [OrderStatus::IN_PROGRESS, 'production'],
                    [OrderStatus::READY_FOR_PICKUP, 'ready'],
                ] as [$stage, $tab])
                    <a href="{{ OrderResource::getUrl('index', ['activeTab' => $tab]) }}" wire:navigate class="ca-stage-pill">
                        <span>{{ $stage->label() }}</span>
                        <span class="ca-pill-sky ca-mono">{{ $stageCounts[$stage->value] ?? 0 }}</span>
                    </a>
                @endforeach
            </div>

            @if ($recentOrders->isEmpty())
                <p class="ca-section-sub" style="padding: 16px 0;">Belum ada pesanan yang tercatat.</p>
            @else
                <div class="ca-table-wrap">
                    <table class="ca-table">
                        <thead>
                            <tr>
                                <th>Kode nota</th>
                                <th>Pelanggan</th>
                                <th>Tahap</th>
                                <th class="ca-right">Total</th>
                                <th class="ca-right">Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ OrderResource::getUrl('edit', ['record' => $order]) }}" wire:navigate class="ca-link ca-mono">
                                            {{ $order->order_code }}
                                        </a>
                                        <div class="ca-mono" style="font-size:11px; color:var(--ca-muted); margin-top:2px;">
                                            {{ $order->items->count() }} item | {{ $order->created_at?->format('d M H:i') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-weight:500;">{{ $order->customer_name }}</div>
                                        <div class="ca-mono" style="font-size:12px; color:var(--ca-muted);">{{ $order->customer_wa }}</div>
                                    </td>
                                    <td>
                                        <span class="ca-tag ca-tag-neutral">{{ $order->status->label() }}</span>
                                    </td>
                                    <td class="ca-right ca-mono">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td class="ca-right">
                                        @php
                                            $payTagClass = match ($order->payment_status_color) {
                                                'success' => 'ca-tag-success',
                                                'warning' => 'ca-tag-warn',
                                                default => 'ca-tag-neutral',
                                            };
                                        @endphp
                                        <span class="ca-tag {{ $payTagClass }}">{{ $order->payment_status_label }}</span>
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
