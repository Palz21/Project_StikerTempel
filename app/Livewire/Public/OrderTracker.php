<?php

namespace App\Livewire\Public;

use App\Enums\DesignStatus;
use App\Enums\OrderStatus;
use App\Filament\Resources\OrderResource\Support\OrderUiHelper;
use App\Models\Order;
use App\Models\ShopSetting;
use App\Services\RevisionService;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class OrderTracker extends Component
{
    public Order $order;

    public bool $showRevisionBox = false;

    public string $clientNote = '';

    public ?string $feedbackMessage = null;

    public ?string $errorMessage = null;

    public function mount(string $uuid): void
    {
        if (! Str::isUuid($uuid)) {
            abort(404);
        }

        $order = Order::query()
            ->with(['items', 'revisions', 'payments'])
            ->where('uuid', $uuid)
            ->first();

        if ($order === null) {
            abort(404);
        }

        $this->order = $order;

        if (request()->boolean('submitted')) {
            $this->feedbackMessage = 'Pesanan Anda berhasil dikirim! Simpan halaman ini untuk memantau status pengerjaan dan pratinjau desain.';
        }
    }

    public function approveMockup(RevisionService $revisionService): void
    {
        $this->errorMessage = null;
        $this->feedbackMessage = null;

        try {
            $this->order = $revisionService->approveDesign($this->order->fresh())->load(['items', 'revisions', 'payments']);
            $this->showRevisionBox = false;
            $this->feedbackMessage = 'Terima kasih! Desain telah Anda setujui (ACC) dan siap dilanjutkan ke tahap produksi.';
        } catch (DomainException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function submitRevisionRequest(RevisionService $revisionService): void
    {
        $this->errorMessage = null;
        $this->feedbackMessage = null;

        $this->validate([
            'clientNote' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'clientNote.required' => 'Tuliskan bagian desain yang ingin direvisi.',
            'clientNote.min' => 'Catatan revisi minimal 3 karakter.',
        ]);

        try {
            $this->order = $revisionService
                ->requestRevision($this->order->fresh(), $this->clientNote)
                ->load(['items', 'revisions', 'payments']);

            $this->clientNote = '';
            $this->showRevisionBox = false;
            $this->feedbackMessage = 'Permintaan revisi desain berhasil dikirim ke tim Cindy Advertising.';
        } catch (DomainException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        $shop = ShopSetting::current();
        $stages = [
            OrderStatus::PENDING_REVIEW,
            OrderStatus::WAITING_ACC_PAYMENT,
            OrderStatus::PRODUCTION_QUEUE,
            OrderStatus::IN_PROGRESS,
            OrderStatus::READY_FOR_PICKUP,
            OrderStatus::COMPLETED,
        ];

        $canReviewDesign = ! $this->order->status->isRevisionLocked()
            && $this->order->current_mockup_url !== null
            && $this->order->design_status === DesignStatus::WAITING_ACC;

        $shopWa = Order::normalizeWhatsApp($shop->whatsapp_number);
        $chatAdminText = "Halo Admin {$shop->shop_name}, saya ingin menanyakan pesanan *{$this->order->order_code}* a.n. *{$this->order->customer_name}*.";
        $chatAdminUrl = "https://wa.me/{$shopWa}?text=".rawurlencode($chatAdminText);

        return view('livewire.public.order-tracker', [
            'shop' => $shop,
            'stages' => $stages,
            'canReviewDesign' => $canReviewDesign,
            'mockupUrl' => OrderUiHelper::resolveFileUrl($this->order->current_mockup_url),
            'chatAdminUrl' => $chatAdminUrl,
        ])->title("Pelacakan {$this->order->order_code} — {$shop->shop_name}");
    }
}
