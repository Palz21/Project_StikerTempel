@php
    use App\Enums\DesignStatus;
    use App\Enums\OrderStatus;
    use App\Enums\PickupMethod;
    use App\Filament\Resources\OrderResource\Support\OrderUiHelper;

    $statusBadgeClass = match ($order->status) {
        OrderStatus::PENDING_REVIEW => 'badge-gray',
        OrderStatus::WAITING_ACC_PAYMENT => 'badge-warn',
        OrderStatus::PRODUCTION_QUEUE, OrderStatus::IN_PROGRESS => 'badge-info',
        OrderStatus::READY_FOR_PICKUP, OrderStatus::COMPLETED => 'badge-success',
        OrderStatus::CANCELLED => 'badge-danger',
    };

    $paymentBadgeClass = match ($order->payment_status_color) {
        'success' => 'badge-success',
        'warning' => 'badge-warn',
        default => 'badge-gray',
    };

    $currentStageNum = $order->status->stageOrder();
@endphp

<div>
    @if ($feedbackMessage)
        <div class="alert alert-success">{{ $feedbackMessage }}</div>
    @endif

    @if ($errorMessage)
        <div class="alert alert-danger">{{ $errorMessage }}</div>
    @endif

    {{-- Header Summary Card --}}
    <section class="card">
        <div style="display:flex; flex-wrap:wrap; align-items:flex-start; justify-content:space-between; gap:0.75rem; margin-bottom:1rem;">
            <div>
                <div style="font-size:0.8rem; color:var(--muted); font-weight:600;">KODE PESANAN</div>
                <h1 style="margin:0.1rem 0 0.25rem; font-size:1.4rem; font-weight:800; letter-spacing:-0.02em;">
                    {{ $order->order_code }}
                </h1>
                <div style="font-size:0.9rem; color:#334155;">
                    Pemesan: <strong>{{ $order->customer_name }}</strong> &bull; {{ $order->created_at?->format('d M Y, H:i') }}
                </div>
            </div>

            <div style="display:flex; flex-wrap:wrap; gap:0.45rem;">
                <span class="badge {{ $statusBadgeClass }}">{{ $order->status->label() }}</span>
                <span class="badge {{ $paymentBadgeClass }}">{{ $order->payment_status_label }}</span>
            </div>
        </div>

        {{-- 6-Stage Progress Bar or Cancelled Banner --}}
        @if ($order->status === OrderStatus::CANCELLED)
            <div class="alert alert-danger" style="margin-bottom:0;">
                <strong>Pesanan Dibatalkan</strong>
                @if ($order->cancelled_at)
                    <span>({{ $order->cancelled_at->format('d M Y, H:i') }})</span>
                @endif
                <div style="margin-top:0.25rem;">Alasan: {{ $order->cancel_reason ?: '-' }}</div>
                @if ($order->refund_amount > 0)
                    <div style="margin-top:0.25rem;">
                        Nominal Refund Tercatat: <strong>Rp{{ number_format($order->refund_amount, 0, ',', '.') }}</strong>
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
                        <span class="step-num">{{ $num < $currentStageNum ? '✓' : $num }}</span>
                        <span>{{ $stage->label() }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Mockup Review & ACC / Revision Card --}}
    <section class="card">
        <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.5rem; margin-bottom:0.75rem;">
            <div>
                <h2 class="card-title" style="margin-bottom:0.1rem;">Pratinjau Mockup & Persetujuan Desain</h2>
                <p class="card-sub" style="margin-bottom:0;">
                    Periksa ejaan, ukuran, dan posisi logo dengan teliti sebelum naik ke antrean produksi.
                </p>
            </div>
            <span class="badge {{ $order->design_status === DesignStatus::APPROVED ? 'badge-success' : ($order->design_status === DesignStatus::REVISION_REQUESTED ? 'badge-warn' : 'badge-info') }}">
                {{ $order->design_status->label() }}
            </span>
        </div>

        @if ($mockupUrl)
            <div style="margin-bottom:1rem;">
                <a href="{{ $mockupUrl }}" target="_blank" rel="noopener">
                    <img src="{{ $mockupUrl }}" alt="Mockup Desain {{ $order->order_code }}" class="mockup-img">
                </a>
                <div class="hint" style="margin-top:0.35rem; text-align:center;">
                    Ketuk gambar untuk memperbesar ukuran penuh di tab baru.
                </div>
            </div>

            @if ($canReviewDesign)
                <div class="subpanel" style="margin-bottom:1rem;">
                    <div style="font-weight:650; font-size:0.92rem; margin-bottom:0.5rem;">
                        Apakah desain mockup terbaru ini sudah sesuai untuk naik cetak?
                    </div>
                    <div style="display:flex; flex-wrap:wrap; gap:0.6rem;">
                        <button
                            type="button"
                            class="btn btn-success"
                            wire:click="approveMockup"
                            wire:confirm="Setujui desain ini untuk dilanjutkan ke proses produksi? Setelah masuk produksi, desain tidak dapat diubah lagi."
                        >
                            ✓ Setujui Desain (ACC)
                        </button>

                        <button
                            type="button"
                            class="btn btn-outline"
                            wire:click="$toggle('showRevisionBox')"
                        >
                            Ajukan Revisi Desain
                        </button>
                    </div>

                    @if ($showRevisionBox)
                        <form wire:submit="submitRevisionRequest" style="margin-top:0.85rem; display:flex; flex-direction:column; gap:0.6rem;">
                            <div class="field">
                                <label class="label" for="clientNote">Catatan Bagian yang Perlu Direvisi <span class="req">*</span></label>
                                <textarea
                                    id="clientNote"
                                    class="textarea"
                                    wire:model="clientNote"
                                    placeholder="Contoh: Mohon tulisan nomor WA di bawah logo diperbesar sedikit dan digeser ke tengah."
                                ></textarea>
                                @error('clientNote') <span class="err">{{ $message }}</span> @enderror
                            </div>
                            <div style="display:flex; gap:0.5rem;">
                                <button type="submit" class="btn btn-primary">Kirim Catatan Revisi</button>
                                <button type="button" class="btn btn-outline" wire:click="$set('showRevisionBox', false)">Batal</button>
                            </div>
                        </form>
                    @endif
                </div>
            @elseif ($order->status->isRevisionLocked() && $order->status !== OrderStatus::CANCELLED)
                <div class="alert alert-info" style="margin-bottom:1rem;">
                    <strong>Desain Terkunci untuk Produksi:</strong> Pesanan sudah memasuki tahap produksi sehingga perubahan atau revisi desain telah dikunci.
                </div>
            @elseif ($order->design_status === DesignStatus::REVISION_REQUESTED)
                <div class="alert alert-warn" style="margin-bottom:1rem;">
                    Catatan revisi Anda sedang dikerjakan oleh tim desain {{ $shop->shop_name }}. Kami akan memperbarui mockup versi berikutnya di halaman ini.
                </div>
            @endif
        @else
            <div class="subpanel" style="text-align:center; color:var(--muted); font-size:0.9rem;">
                Mockup pratinjau desain sedang disiapkan oleh tim admin {{ $shop->shop_name }}. Silakan cek kembali halaman ini secara berkala.
            </div>
        @endif

        @if ($order->revisions->isNotEmpty())
            <div style="margin-top:1rem;">
                <div style="font-size:0.84rem; font-weight:650; color:#334155; margin-bottom:0.45rem;">
                    Riwayat Versi Mockup ({{ $order->revisions->count() }} versi)
                </div>
                @foreach ($order->revisions as $rev)
                    <div class="item-row" style="padding:0.6rem 0; font-size:0.85rem;">
                        <div>
                            <span class="badge badge-gray">v{{ $rev->version }}</span>
                            <span style="color:var(--muted); margin-left:0.35rem;">{{ $rev->created_at?->format('d M Y, H:i') }}</span>
                            @if ($rev->admin_note)
                                <div style="margin-top:0.25rem;"><strong>Catatan Admin:</strong> {{ $rev->admin_note }}</div>
                            @endif
                            @if ($rev->client_note)
                                <div style="margin-top:0.2rem; color:#b45309;"><strong>Revisi Pelanggan:</strong> {{ $rev->client_note }}</div>
                            @endif
                        </div>
                        @if ($revUrl = OrderUiHelper::resolveFileUrl($rev->mockup_url))
                            <a href="{{ $revUrl }}" target="_blank" rel="noopener" class="btn btn-outline" style="min-height:2rem; padding:0.25rem 0.65rem; font-size:0.78rem;">
                                Lihat v{{ $rev->version }}
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Order Items Card --}}
    <section class="card">
        <h2 class="card-title">Rincian Item Pesanan</h2>
        <div>
            @foreach ($order->items as $item)
                <div class="item-row">
                    <div>
                        <div style="font-weight:650;">{{ $item->item_name }}</div>
                        <div style="font-size:0.82rem; color:var(--muted); margin-top:0.15rem;">
                            {{ $item->category->label() }} &bull; {{ OrderUiHelper::formatSpecs($item->category, $item->specs) }}
                        </div>
                    </div>
                    <div style="text-align:right; font-size:0.9rem;">
                        <div><strong>{{ number_format($item->qty, 0, ',', '.') }}</strong> pcs/item</div>
                        @if ($item->subtotal > 0)
                            <div style="font-weight:700; color:var(--text);">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>
                        @else
                            <div style="font-size:0.8rem; color:var(--muted);">Menunggu konfirmasi harga</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Payment Summary & Bank Info Card --}}
    <section class="card">
        <h2 class="card-title">Ringkasan Tagihan & Pembayaran</h2>
        <div class="grid-3" style="margin-top:0.75rem; margin-bottom:1rem;">
            <div class="stat-box">
                <div class="stat-label">Total Harga</div>
                <div class="stat-val">
                    {{ $order->total_price > 0 ? 'Rp' . number_format($order->total_price, 0, ',', '.') : 'Menunggu Konfirmasi' }}
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Sudah Dibayar</div>
                <div class="stat-val" style="color:#047857;">
                    Rp{{ number_format($order->total_paid, 0, ',', '.') }}
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Sisa Tagihan</div>
                <div class="stat-val" style="color:{{ $order->remaining_balance > 0 ? '#b45309' : '#047857' }};">
                    Rp{{ number_format($order->remaining_balance, 0, ',', '.') }}
                </div>
            </div>
        </div>

        @if ($order->remaining_balance > 0 && $order->status !== OrderStatus::CANCELLED)
            <div class="subpanel" style="margin-bottom:1rem;">
                <div style="font-size:0.84rem; font-weight:700; margin-bottom:0.3rem;">Rekening Pembayaran Resmi {{ $shop->shop_name }}</div>
                <div style="white-space:pre-line; font-size:0.9rem; color:#1e293b;">{{ $shop->bank_info }}</div>
                <div class="hint" style="margin-top:0.35rem;">
                    Kirim bukti transfer ke WhatsApp Admin menggunakan tombol di bagian bawah agar pembayaran segera dicatat.
                </div>
            </div>
        @endif

        @if ($order->payments->isNotEmpty())
            <div style="font-size:0.84rem; font-weight:650; color:#334155; margin-bottom:0.35rem;">Riwayat Pembayaran Tercatat</div>
            @foreach ($order->payments as $pay)
                <div class="item-row" style="padding:0.55rem 0; font-size:0.86rem;">
                    <div>
                        <strong>{{ $pay->payment_method->label() }}</strong>
                        <span style="color:var(--muted); margin-left:0.35rem;">{{ $pay->paid_at?->format('d M Y, H:i') }}</span>
                        @if ($pay->note)
                            <div style="color:var(--muted); font-size:0.8rem;">{{ $pay->note }}</div>
                        @endif
                    </div>
                    <div style="font-weight:700; color:#047857;">
                        + Rp{{ number_format($pay->amount, 0, ',', '.') }}
                    </div>
                </div>
            @endforeach
        @endif
    </section>

    {{-- Pickup / Shipping & Direct WhatsApp CTA --}}
    <section class="card">
        <h2 class="card-title">Pengambilan Barang & Bantuan Admin</h2>
        <div class="grid-2" style="margin-top:0.65rem; align-items:center;">
            <div style="font-size:0.9rem;">
                <div><strong>Metode:</strong> {{ $order->pickup_method->label() }}</div>
                @if ($order->pickup_method === PickupMethod::SELF_PICKUP)
                    <div style="margin-top:0.25rem; color:var(--muted);">Lokasi Workshop: {{ $shop->address }}</div>
                    @if ($shop->maps_url)
                        <div style="margin-top:0.5rem;">
                            <a href="{{ $shop->maps_url }}" target="_blank" rel="noopener" class="btn btn-outline" style="min-height:2.2rem; font-size:0.83rem;">
                                Buka Lokasi di Google Maps
                            </a>
                        </div>
                    @endif
                @elseif ($order->tracking_number)
                    <div style="margin-top:0.35rem;">
                        Nomor Resi Pengiriman: <strong style="background:#f1f5f9; padding:0.2rem 0.5rem; border-radius:0.35rem;">{{ $order->tracking_number }}</strong>
                    </div>
                @endif
            </div>

            <div style="display:flex; flex-direction:column; gap:0.55rem;">
                <a href="{{ $chatAdminUrl }}" target="_blank" rel="noopener" class="btn btn-wa btn-block">
                    Chat Admin WhatsApp
                </a>
            </div>
        </div>
    </section>
</div>
