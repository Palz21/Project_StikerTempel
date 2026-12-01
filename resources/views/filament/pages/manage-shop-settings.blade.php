<x-filament-panels::page>
    <div class="space-y-6">
        <div
            x-data="{ copied: false, orderUrl: @js($this->publicOrderUrl) }"
            class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900"
        >
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-1">
                    <h3 class="text-base font-medium text-gray-950 dark:text-white">
                        Tautan pemesanan mandiri pelanggan
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Bagikan tautan ini lewat WhatsApp agar pelanggan dapat mengisi spesifikasi pesanan dan mengunggah logo tanpa login.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <code class="rounded-lg bg-gray-100 px-3 py-2 text-xs font-medium text-gray-800 dark:bg-gray-800 dark:text-gray-200" style="font-family: 'IBM Plex Mono', monospace;">
                        {{ $this->publicOrderUrl }}
                    </code>

                    <x-filament::button
                        type="button"
                        size="sm"
                        icon="heroicon-o-clipboard-document"
                        x-on:click="navigator.clipboard.writeText(orderUrl); copied = true; setTimeout(() => copied = false, 2000)"
                    >
                        <span x-text="copied ? 'Tersalin' : 'Salin link'"></span>
                    </x-filament::button>
                </div>
            </div>
        </div>

        <form wire:submit="save" class="space-y-6">
            {{ $this->form }}

            <div class="flex justify-end">
                <x-filament::button type="submit" icon="heroicon-o-check">
                    Simpan pengaturan
                </x-filament::button>
            </div>
        </form>
    </div>
</x-filament-panels::page>
