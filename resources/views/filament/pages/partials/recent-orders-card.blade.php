@php
    use App\Enums\OrderStatus;
    use App\Filament\Resources\OrderResource;
@endphp

<div class="ca-card ca-card-fill">
    <div class="ca-section-head">
        <div>
            <h2 class="ca-section-title">Pesanan terbaru</h2>
            <p class="ca-section-sub">Klik kode nota untuk membuka detail item, mockup, dan catatan pembayaran</p>
        </div>
        <a href="{{ OrderResource::getUrl('index') }}" wire:navigate class="ca-link">Buka semua pesanan</a>
    </div>

    @if ($showStageStrip ?? true)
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
    @endif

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
