<x-filament-panels::page>
    <div class="ca-stack">
        <div
            x-data="{ copied: false, orderUrl: @js($this->publicOrderUrl) }"
            class="ca-card"
        >
            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:16px;">
                <div>
                    <h3 class="ca-section-title">Tautan pemesanan mandiri pelanggan</h3>
                    <p class="ca-section-sub">
                        Bagikan tautan ini lewat WhatsApp agar pelanggan dapat mengisi spesifikasi pesanan dan mengunggah logo tanpa login.
                    </p>
                </div>

                <div style="display:flex; flex-wrap:wrap; align-items:center; gap:8px;">
                    <code class="ca-code">{{ $this->publicOrderUrl }}</code>

                    <x-filament::button
                        type="button"
                        size="sm"
                        x-on:click="navigator.clipboard.writeText(orderUrl); copied = true; setTimeout(() => copied = false, 2000)"
                    >
                        <span class="ca-morph-icon" :class="{ 'is-active': copied }" style="margin-right:4px;" aria-hidden="true">
                            <svg class="ca-icon-default" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" /><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" /></svg>
                            <svg class="ca-icon-active" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                        </span>
                        <span x-text="copied ? 'Tersalin' : 'Salin link'"></span>
                    </x-filament::button>

                    <x-filament::button
                        tag="a"
                        :href="$this->publicOrderUrl"
                        target="_blank"
                        rel="noopener"
                        size="sm"
                        color="gray"
                        icon="heroicon-o-arrow-top-right-on-square"
                    >
                        Buka form
                    </x-filament::button>
                </div>
            </div>
        </div>

        <form wire:submit="save" class="ca-stack">
            {{ $this->form }}

            <div style="display:flex; justify-content:flex-end;">
                <x-filament::button type="submit" icon="heroicon-o-check">
                    Simpan pengaturan
                </x-filament::button>
            </div>
        </form>
    </div>
</x-filament-panels::page>
