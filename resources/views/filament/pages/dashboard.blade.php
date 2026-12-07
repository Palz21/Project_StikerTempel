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

            <div class="ca-actions" style="align-items: center;">
                <x-weather-widget variant="admin" />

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

        {{-- Periodic Cash Flow Snapshots (Owner) / Order Activity Strip (Admin) --}}
        @if ($isOwner && $cashSnapshots !== null)
            <div class="ca-card">
                <div class="ca-section-head" style="margin-bottom: 12px;">
                    <div>
                        <h2 class="ca-section-title">Rekap total kas periodik</h2>
                        <p class="ca-section-sub">Ringkasan kas masuk, keluar, dan saldo bersih untuk hari ini, kemarin, minggu ini, minggu lalu, hingga kumulatif</p>
                    </div>
                    <a href="{{ CashFlowResource::getUrl('index') }}" wire:navigate class="ca-link">Buka buku kas</a>
                </div>

                <div class="ca-period-grid">
                    @foreach (['today', 'yesterday', 'this_week', 'last_week', 'all_time'] as $pKey)
                        @php
                            $snap = $cashSnapshots[$pKey];
                        @endphp
                        <div class="ca-period-card {{ in_array($pKey, ['today', 'all_time'], true) ? 'is-accent' : '' }}">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:6px;">
                                <span style="font-size:12px; font-weight:600; color:var(--ca-secondary);">{{ $snap['label'] }}</span>
                                @if ($pKey === 'today')
                                    <span class="ca-pill-sky" style="font-size:10.5px;">Live</span>
                                @endif
                            </div>
                            <div class="ca-mono" style="margin-top:8px; font-size:17px; font-weight:600; color:{{ $snap['net'] >= 0 ? 'var(--ca-ink)' : '#dc2626' }};">
                                {{ $snap['net'] < 0 ? '-Rp' : 'Rp' }}{{ number_format(abs($snap['net']), 0, ',', '.') }}
                            </div>
                            <div class="ca-mono" style="margin-top:6px; font-size:11px; color:var(--ca-muted); display:flex; flex-direction:column; gap:2px;">
                                <span style="color:#047857;">+Rp{{ number_format($snap['income'], 0, ',', '.') }} masuk</span>
                                <span style="color:var(--ca-secondary);">-Rp{{ number_format($snap['expense'], 0, ',', '.') }} keluar</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Full-width 5-Stage Pipeline Row + Order Snapshot for Non-Owner --}}
        @if (! $isOwner)
            <div class="ca-card">
                <div class="ca-section-head">
                    <div>
                        <h2 class="ca-section-title">Antrean tahap produksi &amp; ringkasan harian</h2>
                        <p class="ca-section-sub">
                            Pesanan masuk hari ini: <strong class="ca-mono">{{ $orderSnapshots['today']['count'] }}</strong>
                            | Kemarin: <strong class="ca-mono">{{ $orderSnapshots['yesterday']['count'] }}</strong>
                            | Minggu ini: <strong class="ca-mono">{{ $orderSnapshots['this_week']['count'] }}</strong>
                            | Minggu lalu: <strong class="ca-mono">{{ $orderSnapshots['last_week']['count'] }}</strong>
                        </p>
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
            </div>
        @endif

        {{-- Balanced Asymmetric 2/3 + 1/3 Main Visual & Side Lists --}}
        <div class="ca-main-grid">
            @if ($isOwner && $monthlyTrend !== null)
                <div class="ca-card ca-card-fill">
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
                            $hist = $monthlyHistory[$i] ?? [
                                'full_label' => $monthLabel,
                                'orders_count' => 0,
                                'cash_count' => 0,
                                'orders' => [],
                                'cash_flows' => [],
                            ];

                            $chartSeries[] = [
                                'label' => $monthLabel,
                                'fullLabel' => $hist['full_label'],
                                'incomeFmt' => 'Rp'.number_format($incVal, 0, ',', '.'),
                                'expenseFmt' => 'Rp'.number_format($expVal, 0, ',', '.'),
                                'netFmt' => ($netVal < 0 ? '-Rp' : 'Rp').number_format(abs($netVal), 0, ',', '.'),
                                'isNegative' => $netVal < 0,
                                'margin' => $marginPct.'%',
                                'ordersCount' => (int) $hist['orders_count'],
                                'cashCount' => (int) $hist['cash_count'],
                                'orders' => $hist['orders'],
                                'cashFlows' => $hist['cash_flows'],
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
                            detailOpen: false,
                            detailTab: 'orders',
                            series: @js($chartSeries),
                            get current() {
                                return this.series[this.activeIdx] || this.series[0];
                            },
                            openDetail(idx) {
                                this.activeIdx = idx;
                                this.detailOpen = true;
                            },
                            prevMonth() {
                                if (this.activeIdx > 0) this.activeIdx--;
                            },
                            nextMonth() {
                                if (this.activeIdx < this.series.length - 1) this.activeIdx++;
                            },
                            formatRp(val) {
                                return 'Rp' + Number(val || 0).toLocaleString('id-ID');
                            }
                        }"
                        x-on:keydown.escape.window="detailOpen = false"
                    >
                        <div class="ca-section-head">
                            <div>
                                <h2 class="ca-section-title">Arus kas 6 bulan terakhir</h2>
                                <p class="ca-section-sub">Arahkan kursor untuk ringkasan, lalu klik batang atau nama bulan untuk membuka popout histori</p>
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
                                <div style="display:flex; align-items:center; gap:8px; margin-top:2px;">
                                    <span class="ca-insp-val" style="color: var(--ca-sky-dark); margin-top:0;" x-text="current.label"></span>
                                    <button
                                        type="button"
                                        class="ca-pill-sky"
                                        style="cursor:pointer; border:1px solid var(--ca-sky-border); font-size:11px;"
                                        x-on:click="openDetail(activeIdx)"
                                    >
                                        Lihat histori
                                    </button>
                                </div>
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
                                                    x-on:click="openDetail({{ $i }})"
                                                    title="Klik untuk membuka histori {{ $monthLabel }}"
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
                                            <button
                                                type="button"
                                                class="ca-chart-label {{ $isCurrentMonth ? 'ca-chart-label-active' : '' }}"
                                                :class="{ 'ca-chart-label-active': activeIdx === {{ $i }} }"
                                                x-on:click="openDetail({{ $i }})"
                                                x-on:mouseenter="activeIdx = {{ $i }}"
                                                x-on:focus="activeIdx = {{ $i }}"
                                            >
                                                {{ $monthLabel }}
                                            </button>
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

                        {{-- Popout Histori Pesanan & Kas Bulan Terpilih (hanya muncul saat diklik) --}}
                        <div
                            x-show="detailOpen"
                            x-cloak
                            class="ca-popout-backdrop"
                            role="dialog"
                            aria-modal="true"
                            aria-labelledby="ca-popout-title"
                            x-on:click.self="detailOpen = false"
                        >
                            <div class="ca-popout-dialog" data-lenis-prevent>
                                <div class="ca-popout-head">
                                    <div>
                                        <div style="font-size:11.5px; color:var(--ca-sky-dark); font-weight:600;">Histori Bulanan</div>
                                        <h3 id="ca-popout-title" style="margin:2px 0 0; font-size:18px; font-weight:700; color:var(--ca-ink);" x-text="current.fullLabel"></h3>
                                    </div>
                                    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:6px;">
                                        <button
                                            type="button"
                                            class="ca-btn ca-btn-secondary"
                                            style="height:32px; padding:0 10px; font-size:12px;"
                                            :disabled="activeIdx === 0"
                                            x-on:click="prevMonth()"
                                        >
                                            &larr; Sebelumnya
                                        </button>
                                        <button
                                            type="button"
                                            class="ca-btn ca-btn-secondary"
                                            style="height:32px; padding:0 10px; font-size:12px;"
                                            :disabled="activeIdx === series.length - 1"
                                            x-on:click="nextMonth()"
                                        >
                                            Berikutnya &rarr;
                                        </button>
                                        <button
                                            type="button"
                                            class="ca-btn ca-btn-secondary"
                                            style="height:32px; padding:0 10px; font-size:13px;"
                                            aria-label="Tutup popout histori"
                                            x-on:click="detailOpen = false"
                                        >
                                            Tutup
                                        </button>
                                    </div>
                                </div>

                                <div class="ca-popout-body" data-lenis-prevent>
                                    <div class="ca-popout-kpis">
                                        <div class="ca-popout-kpi">
                                            <div class="ca-insp-label">Pemasukan</div>
                                            <div class="ca-insp-val" style="color:#047857;" x-text="current.incomeFmt"></div>
                                        </div>
                                        <div class="ca-popout-kpi">
                                            <div class="ca-insp-label">Pengeluaran</div>
                                            <div class="ca-insp-val" x-text="current.expenseFmt"></div>
                                        </div>
                                        <div class="ca-popout-kpi">
                                            <div class="ca-insp-label">Laba bersih (<span x-text="current.margin"></span>)</div>
                                            <div class="ca-insp-val" :style="{ color: current.isNegative ? '#dc2626' : '#0284c7' }" x-text="current.netFmt"></div>
                                        </div>
                                        <div class="ca-popout-kpi">
                                            <div class="ca-insp-label">Aktivitas tercatat</div>
                                            <div class="ca-insp-val" style="font-size:13px;">
                                                <span x-text="current.ordersCount"></span> order | <span x-text="current.cashCount"></span> kas
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ca-popout-tabs" role="tablist">
                                        <button
                                            type="button"
                                            role="tab"
                                            class="ca-popout-tab"
                                            :class="{ 'is-active': detailTab === 'orders' }"
                                            x-on:click="detailTab = 'orders'"
                                        >
                                            Pesanan Bulan Ini (<span x-text="current.ordersCount"></span>)
                                        </button>
                                        <button
                                            type="button"
                                            role="tab"
                                            class="ca-popout-tab"
                                            :class="{ 'is-active': detailTab === 'cash' }"
                                            x-on:click="detailTab = 'cash'"
                                        >
                                            Rincian Arus Kas (<span x-text="current.cashCount"></span>)
                                        </button>
                                    </div>

                                    {{-- Tab 1: Monthly Orders --}}
                                    <div x-show="detailTab === 'orders'" class="ca-popout-list">
                                        <template x-if="!current.orders || current.orders.length === 0">
                                            <div style="padding:18px; font-size:13px; color:var(--ca-muted); text-align:center;">
                                                Belum ada pesanan yang tercatat pada bulan ini.
                                            </div>
                                        </template>
                                        <template x-for="ord in current.orders" :key="ord.id">
                                            <div class="ca-popout-item">
                                                <div style="min-width:0; flex:1 1 240px;">
                                                    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:8px;">
                                                        <a :href="ord.edit_url" wire:navigate class="ca-link ca-mono" style="font-weight:600;" x-text="ord.code"></a>
                                                        <span class="ca-mono" style="font-size:11px; color:var(--ca-muted);" x-text="ord.created_at"></span>
                                                        <span class="ca-tag ca-tag-neutral" style="font-size:11px;" x-text="ord.status_label"></span>
                                                    </div>
                                                    <div style="margin-top:3px; font-weight:600; color:var(--ca-ink);" x-text="ord.customer"></div>
                                                    <div style="font-size:11.5px; color:var(--ca-muted);" x-text="ord.items_summary"></div>
                                                </div>
                                                <div style="text-align:right; flex-shrink:0;">
                                                    <div class="ca-mono" style="font-weight:600; color:var(--ca-ink);" x-text="formatRp(ord.total_price)"></div>
                                                    <div style="font-size:11px; color:var(--ca-secondary); margin-top:2px;" x-text="ord.payment_label"></div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    {{-- Tab 2: Monthly Cash Flow Entries --}}
                                    <div x-show="detailTab === 'cash'" class="ca-popout-list">
                                        <template x-if="!current.cashFlows || current.cashFlows.length === 0">
                                            <div style="padding:18px; font-size:13px; color:var(--ca-muted); text-align:center;">
                                                Belum ada mutasi kas pada bulan ini.
                                            </div>
                                        </template>
                                        <template x-for="(cf, idx) in current.cashFlows" :key="idx">
                                            <div class="ca-popout-item">
                                                <div style="min-width:0; flex:1 1 260px;">
                                                    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:8px;">
                                                        <span class="ca-mono" style="font-size:11px; color:var(--ca-muted);" x-text="cf.date"></span>
                                                        <span
                                                            class="ca-tag"
                                                            :class="cf.type === 'INCOME' ? 'ca-tag-success' : 'ca-tag-warn'"
                                                            style="font-size:11px;"
                                                            x-text="cf.category"
                                                        ></span>
                                                        <template x-if="cf.order_code">
                                                            <span class="ca-mono" style="font-size:11px; color:var(--ca-sky-dark);" x-text="cf.order_code"></span>
                                                        </template>
                                                    </div>
                                                    <div style="margin-top:3px; color:var(--ca-ink);" x-text="cf.description"></div>
                                                </div>
                                                <div
                                                    class="ca-mono"
                                                    style="font-weight:600; flex-shrink:0;"
                                                    :style="{ color: cf.type === 'INCOME' ? '#047857' : '#b45309' }"
                                                    x-text="(cf.type === 'INCOME' ? '+' : '-') + formatRp(cf.amount)"
                                                ></div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                @include('filament.pages.partials.recent-orders-card', ['showStageStrip' => false])
            @endif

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

                <div class="ca-card ca-card-fill">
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

        {{-- Full-width Recent Orders for Owner (Admin already displays it balanced inside .ca-main-grid) --}}
        @if ($isOwner)
            @include('filament.pages.partials.recent-orders-card', ['showStageStrip' => true])
        @endif
    </div>
</x-filament-panels::page>
