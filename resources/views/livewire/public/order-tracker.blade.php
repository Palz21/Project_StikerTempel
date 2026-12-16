@php
    use App\Enums\DesignStatus;
    use App\Enums\OrderStatus;
    use App\Enums\PickupMethod;
    use App\Filament\Resources\OrderResource\Support\OrderUiHelper;

    $statusTagClass = match ($order->status) {
        OrderStatus::PENDING_REVIEW => 'tag-neutral',
        OrderStatus::WAITING_ACC_PAYMENT => 'tag-warn',
        OrderStatus::PRODUCTION_QUEUE, OrderStatus::IN_PROGRESS => 'tag-info',
        OrderStatus::READY_FOR_PICKUP, OrderStatus::COMPLETED => 'tag-positive',
        OrderStatus::CANCELLED => 'tag-danger',
    };

    $paymentTagClass = match ($order->payment_status_color) {
        'success' => 'tag-positive',
        'warning' => 'tag-warn',
        default => 'tag-neutral',
    };

    $currentStageNum = $order->status->stageOrder();
    $paidPercent = $order->total_price > 0
        ? min(100, (int) round(($order->total_paid / $order->total_price) * 100))
        : 0;
@endphp

<div>
    @if ($feedbackMessage)
        <div class="alert alert-positive">{{ $feedbackMessage }}</div>
    @endif

    @if ($errorMessage)
        <div class="alert alert-danger">{{ $errorMessage }}</div>
    @endif

    {{-- Top Job-Ticket Header & 6-Stage Progress --}}
    <section class="hero-band">
        <div class="card-header" style="margin-bottom:20px;">
            <div>
                <div class="page-meta" style="margin-bottom:4px;">
                    <span>Nota pelacakan</span>
                    <span style="opacity:0.45;" aria-hidden="true">|</span>
                    <span class="mono">{{ $order->created_at?->format('d M Y, H:i') }}</span>
                </div>
                <h1 class="page-title mono" style="font-size:26px;">{{ $order->order_code }}</h1>
                <p class="card-sub" style="margin-top:4px;">
                    Pemesan: <strong style="font-weight:500; color:var(--text);">{{ $order->customer_name }}</strong>
                </p>
                <div
                    x-data="{ copiedLink: false }"
                    class="hero-band-actions"
                >
                    <a href="{{ route('public.home') }}" wire:navigate class="btn btn-outline btn-sm">
                        &larr; Beranda
                    </a>
                    <a href="{{ route('public.order') }}" wire:navigate class="btn btn-outline btn-sm">
                        Buat Pesanan Baru
                    </a>
                    <button
                        type="button"
                        class="btn btn-outline btn-sm"
                        x-on:click="navigator.clipboard?.writeText(window.location.href); copiedLink = true; setTimeout(() => copiedLink = false, 2000)"
                    >
                        <span class="ca-morph-icon" :class="{ 'is-active': copiedLink }" aria-hidden="true">
                            <svg class="ca-icon-default" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" /><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" /></svg>
                            <svg class="ca-icon-active" style="color: var(--positive-ink);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                        </span>
                        <span x-text="copiedLink ? 'Tautan Tersalin' : 'Salin Tautan Nota'"></span>
                    </button>
                </div>
            </div>

            <div style="display:flex; flex-direction:column; align-items:flex-end; gap:10px; flex-wrap:wrap;">
                <div style="display:flex; flex-wrap:wrap; gap:8px;">
                    <span class="tag {{ $statusTagClass }}">{{ $order->status->label() }}</span>
                    <span class="tag {{ $paymentTagClass }}">{{ $order->payment_status_label }}</span>
                </div>
                <x-weather-widget variant="public" />
            </div>
        </div>

        @if ($order->status === OrderStatus::CANCELLED)
            <div class="alert alert-danger" style="margin-bottom:0;">
                <strong style="font-weight:500;">Pesanan dibatalkan</strong>
                @if ($order->cancelled_at)
                    <span class="mono" style="margin-left:4px;">({{ $order->cancelled_at->format('d M Y, H:i') }})</span>
                @endif
                <div style="margin-top:4px;">Alasan: {{ $order->cancel_reason ?: '-' }}</div>
                @if ($order->refund_amount > 0)
                    <div style="margin-top:4px;">
                        Nominal refund tercatat: <span class="mono" style="font-weight:500;">Rp{{ number_format($order->refund_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>
        @else
            <div class="stepper" aria-label="Tahap pengerjaan pesanan">
                @foreach ($stages as $stage)
                    @php
                        $num = $stage->stageOrder();
                        $stepClass = $num < $currentStageNum ? 'done' : ($num === $currentStageNum ? 'active' : '');
                    @endphp
                    <div class="step {{ $stepClass }}">
                        <span class="step-num">
                            @if ($num < $currentStageNum)
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            @else
                                {{ $num }}
                            @endif
                        </span>
                        <span>{{ $stage->label() }}</span>
                    </div>
                @endforeach
            </div>

            @php
                $stageGuideText = match ($order->status) {
                    OrderStatus::PENDING_REVIEW => 'Pesanan masuk. Tim toko sedang memeriksa detail item untuk menyiapkan total biaya dan mockup.',
                    OrderStatus::WAITING_ACC_PAYMENT => 'Silakan periksa lembar mockup di bawah, klik Setujui desain (ACC) bila sudah pas, lalu lakukan pembayaran DP.',
                    OrderStatus::PRODUCTION_QUEUE => 'Desain disetujui. Pesanan Anda sudah masuk antrean mesin cetak.',
                    OrderStatus::IN_PROGRESS => 'Pesanan Anda sedang diproses di lini produksi toko kami.',
                    OrderStatus::READY_FOR_PICKUP => 'Pesanan telah selesai diproduksi dan siap diambil di toko atau segera dikirim.',
                    OrderStatus::COMPLETED => 'Pesanan telah selesai diterima. Terima kasih telah mempercayakan cetak brand Anda bersama kami.',
                    default => '',
                };
            @endphp
            @if ($stageGuideText !== '')
                <div class="stage-guide">
                    <span class="tag tag-info mono">Tahap {{ $currentStageNum }}/6</span>
                    <span>{{ $stageGuideText }}</span>
                </div>
            @endif
        @endif
    </section>

    {{-- Asymmetric 2-Column Workspace --}}
    <div class="split-track">
        {{-- Left Main Column: Proof Sheet & Items --}}
        <div>
            <section class="card">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">Lembar pratinjau mockup</h2>
                        <p class="card-sub">Periksa ejaan, ukuran, dan posisi cetak sebelum pesanan masuk produksi</p>
                    </div>
                    <span class="tag {{ $order->design_status === DesignStatus::APPROVED ? 'tag-positive' : ($order->design_status === DesignStatus::REVISION_REQUESTED ? 'tag-warn' : 'tag-info') }}">
                        {{ $order->design_status->label() }}
                    </span>
                </div>

                @if ($mockupUrl)
                    <div class="proof-sheet">
                        <div class="proof-frame">
                            <span class="proof-crop tl" aria-hidden="true"></span>
                            <span class="proof-crop tr" aria-hidden="true"></span>
                            <span class="proof-crop bl" aria-hidden="true"></span>
                            <span class="proof-crop br" aria-hidden="true"></span>
                            <a href="{{ $mockupUrl }}" target="_blank" rel="noopener">
                                <img src="{{ $mockupUrl }}" alt="Mockup desain {{ $order->order_code }}" class="mockup-img">
                            </a>
                        </div>
                        <div class="proof-meta">
                            <span class="mono">Proof {{ $order->order_code }} &ndash; Versi v{{ $order->revisions->first()?->version ?? 1 }}</span>
                            <a href="{{ $mockupUrl }}" target="_blank" rel="noopener" style="color:var(--accent-ink); font-weight:500;">
                                Buka ukuran penuh
                            </a>
                        </div>
                    </div>

                    @if ($canReviewDesign)
                        <div class="subpanel" style="margin-bottom:16px;">
                            <div style="font-size:14px; font-weight:500; margin-bottom:12px;">
                                Apakah lembar desain di atas sudah sesuai untuk naik cetak?
                            </div>
                            <div style="display:flex; flex-wrap:wrap; gap:8px;">
                                <button
                                    type="button"
                                    class="btn btn-primary"
                                    wire:click="approveMockup"
                                    wire:confirm="Setujui desain ini untuk dilanjutkan ke tahap produksi? Setelah masuk produksi, desain tidak dapat diubah lagi."
                                >
                                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                    <span>Setujui desain (ACC)</span>
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-outline"
                                    wire:click="$toggle('showRevisionBox')"
                                >
                                    <span class="ca-morph-icon {{ $showRevisionBox ? 'is-active' : '' }}" aria-hidden="true">
                                        <svg class="ca-icon-default" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9" /><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" /></svg>
                                        <svg class="ca-icon-active" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12" /></svg>
                                    </span>
                                    <span>{{ $showRevisionBox ? 'Tutup form revisi' : 'Ajukan revisi' }}</span>
                                </button>
                            </div>

                            @if ($showRevisionBox)
                                <form wire:submit="submitRevisionRequest" class="ca-spring-sheet" style="margin-top:16px; display:flex; flex-direction:column; gap:12px;">
                                    <div class="field">
                                        <label class="label" for="clientNote">Catatan bagian yang perlu direvisi <span class="req">*</span></label>
                                        <textarea
                                            id="clientNote"
                                            class="textarea"
                                            wire:model="clientNote"
                                            placeholder="Contoh: Perbesar teks nomor WA di bawah logo dan geser ke tengah"
                                        ></textarea>
                                        @error('clientNote') <span class="err">{{ $message }}</span> @enderror
                                    </div>
                                    <div style="display:flex; gap:8px;">
                                        <button type="submit" class="btn btn-dark">Kirim catatan revisi</button>
                                        <button type="button" class="btn btn-outline" wire:click="$set('showRevisionBox', false)">Batal</button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @elseif ($order->status->isRevisionLocked() && $order->status !== OrderStatus::CANCELLED)
                        <div class="alert alert-sky" style="margin-bottom:16px;">
                            Desain telah dikunci karena pesanan sudah memasuki tahap produksi.
                        </div>
                    @elseif ($order->design_status === DesignStatus::REVISION_REQUESTED)
                        <div class="alert alert-warn" style="margin-bottom:16px;">
                            Catatan revisi Anda sedang dikerjakan oleh tim {{ $shop->shop_name }}. Versi mockup terbaru akan muncul di halaman ini.
                        </div>
                    @endif
                @else
                    <div class="subpanel" style="color:var(--text-secondary); font-size:14px;">
                        Lembar pratinjau mockup sedang disiapkan oleh tim {{ $shop->shop_name }}. Silakan cek kembali tautan ini secara berkala.
                    </div>
                @endif

                @if ($order->revisions->isNotEmpty())
                    <div style="margin-top:16px;">
                        <div class="label" style="margin-bottom:8px;">Riwayat versi mockup ({{ $order->revisions->count() }})</div>
                        @foreach ($order->revisions as $rev)
                            <div class="item-row" style="font-size:13px;">
                                <div>
                                    <span class="tag tag-info mono">v{{ $rev->version }}</span>
                                    <span class="mono" style="color:var(--text-muted); margin-left:8px;">{{ $rev->created_at?->format('d M Y, H:i') }}</span>
                                    @if ($rev->admin_note)
                                        <div style="margin-top:6px; color:var(--text-secondary);">Catatan admin: {{ $rev->admin_note }}</div>
                                    @endif
                                    @if ($rev->client_note)
                                        <div style="margin-top:4px; color:var(--warn-ink);">Catatan revisi: {{ $rev->client_note }}</div>
                                    @endif
                                </div>
                                @if ($revUrl = OrderUiHelper::resolveFileUrl($rev->mockup_url))
                                    <a href="{{ $revUrl }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm">
                                        Lihat v{{ $rev->version }}
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="card ca-sweep-card" style="margin-bottom:0;">
                <div class="card-header">
                    <h2 class="card-title">Rincian item pesanan</h2>
                </div>
                <div>
                    @foreach ($order->items as $item)
                        <div class="item-row">
                            <div>
                                <div style="font-weight:500; color:var(--text);">{{ $item->item_name }}</div>
                                <div style="font-size:13px; color:var(--text-secondary); margin-top:4px;">
                                    {{ $item->category->label() }} &ndash; {{ OrderUiHelper::formatSpecs($item->category, $item->specs) }}
                                </div>
                            </div>
                            <div class="item-price-col">
                                <div class="mono" style="font-size:13px; color:var(--text-secondary);">{{ number_format($item->qty, 0, ',', '.') }} pcs</div>
                                @if ($item->subtotal > 0)
                                    <div class="mono" style="font-size:15px; font-weight:500; color:var(--text); margin-top:2px;">
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </div>
                                @else
                                    <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">Menunggu konfirmasi harga</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- Right Sticky Rail: Payment Ledger & Pickup / WA --}}
        <aside class="sticky-rail">
            <section class="card ca-sweep-card">
                <div class="card-header" style="margin-bottom:8px;">
                    <h2 class="card-title">Ringkasan tagihan</h2>
                    @if ($order->total_price > 0)
                        <span class="mono" style="font-size:12px; color:var(--accent-ink); font-weight:500;">{{ $paidPercent }}% terbayar</span>
                    @endif
                </div>

                @if ($order->total_price > 0)
                    <div class="pay-bar-track" aria-hidden="true">
                        <div class="pay-bar-fill" style="width: {{ $paidPercent }}%;"></div>
                    </div>
                @endif

                <div class="stat-line">
                    <span style="color:var(--text-secondary);">Total harga</span>
                    <span class="mono" style="font-weight:500;">
                        {{ $order->total_price > 0 ? 'Rp' . number_format($order->total_price, 0, ',', '.') : 'Menunggu' }}
                    </span>
                </div>
                <div class="stat-line">
                    <span style="color:var(--text-secondary);">Sudah dibayar</span>
                    <span class="mono" style="font-weight:500; color:var(--positive-ink);">
                        Rp{{ number_format($order->total_paid, 0, ',', '.') }}
                    </span>
                </div>
                <div class="stat-line" style="margin-bottom:16px;">
                    <span style="color:var(--text-secondary);">Sisa tagihan</span>
                    <span class="mono" style="font-weight:600; color:{{ $order->remaining_balance > 0 ? 'var(--accent-ink)' : 'var(--positive-ink)' }};">
                        Rp{{ number_format($order->remaining_balance, 0, ',', '.') }}
                    </span>
                </div>

                @if ($order->remaining_balance > 0 && $order->status !== OrderStatus::CANCELLED)
                    <div
                        x-data="{ copiedBank: false, bankText: @js($shop->bank_info) }"
                        class="subpanel"
                        style="margin-bottom:16px;"
                    >
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:6px;">
                            <div class="label">Rekening {{ $shop->shop_name }}</div>
                            <button
                                type="button"
                                class="btn btn-outline btn-sm"
                                style="min-height:26px; padding:0 10px; font-size:11.5px;"
                                x-on:click="navigator.clipboard?.writeText(bankText); copiedBank = true; setTimeout(() => copiedBank = false, 2000)"
                            >
                                <span class="ca-morph-icon" :class="{ 'is-active': copiedBank }" aria-hidden="true">
                                    <svg class="ca-icon-default" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" /><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" /></svg>
                                    <svg class="ca-icon-active" style="color: var(--positive-ink);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                                </span>
                                <span x-text="copiedBank ? 'Tersalin' : 'Salin info'"></span>
                            </button>
                        </div>
                        <div style="white-space:pre-line; font-size:13px; color:var(--text);">{{ $shop->bank_info }}</div>
                    </div>
                @endif

                @if ($order->payments->isNotEmpty())
                    <div class="label" style="margin-bottom:6px;">Riwayat pembayaran</div>
                    @foreach ($order->payments as $pay)
                        <div class="item-row" style="font-size:12px; padding:8px 0;">
                            <div>
                                <div style="font-weight:500;">{{ $pay->payment_method->label() }}</div>
                                <div class="mono" style="color:var(--text-muted);">{{ $pay->paid_at?->format('d M Y, H:i') }}</div>
                            </div>
                            <div class="mono" style="font-weight:500; color:var(--positive-ink);">
                                +Rp{{ number_format($pay->amount, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                @endif
            </section>

            <section class="card ca-sweep-card" style="margin-bottom:0;">
                <h2 class="card-title" style="margin-bottom:12px;">Pengambilan & bantuan</h2>
                <div style="font-size:13px; color:var(--text-secondary); margin-bottom:16px;">
                    <div>Metode: <strong style="font-weight:500; color:var(--text);">{{ $order->pickup_method->label() }}</strong></div>
                    @if ($order->pickup_method === PickupMethod::SELF_PICKUP)
                        <div style="margin-top:4px;">Toko: {{ $shop->address }}</div>
                        <div style="margin-top:4px; color:var(--text-muted);" class="mono">Buka Senin–Sabtu, 08.00–17.00 WIB</div>
                        @if ($shop->maps_url)
                            <div style="margin-top:10px;">
                                <a href="{{ $shop->maps_url }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm">
                                    Buka Google Maps
                                </a>
                            </div>
                        @endif
                    @elseif ($order->tracking_number)
                        <div style="margin-top:8px;">
                            Resi: <span class="tag tag-info mono">{{ $order->tracking_number }}</span>
                        </div>
                    @endif
                </div>

                <a href="{{ $chatAdminUrl }}" target="_blank" rel="noopener" class="btn btn-positive btn-lg btn-block">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                    </svg>
                    <span>Chat admin WhatsApp</span>
                </a>
            </section>
        </aside>
    </div>
</div>
