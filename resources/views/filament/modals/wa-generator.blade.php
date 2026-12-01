<div
    x-data="{
        copiedText: false,
        copiedLink: false,
        waText: @js($message),
        trackLink: @js($tracking_url),
    }"
    class="space-y-4"
>
    <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-gray-800/60">
        <div class="mb-2 text-xs font-medium text-gray-500 dark:text-gray-400">
            Tautan pelacakan publik pelanggan
        </div>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <code class="break-all text-xs font-medium text-gray-900 dark:text-gray-100" style="font-family: 'IBM Plex Mono', monospace;">{{ $tracking_url }}</code>
            <x-filament::button
                type="button"
                size="xs"
                color="gray"
                icon="heroicon-o-clipboard-document"
                x-on:click="navigator.clipboard.writeText(trackLink); copiedLink = true; setTimeout(() => copiedLink = false, 2000)"
            >
                <span x-text="copiedLink ? 'Link tersalin' : 'Salin link'"></span>
            </x-filament::button>
        </div>
    </div>

    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-950 dark:text-white">
            Pratinjau pesan WhatsApp
        </label>
        <textarea
            rows="10"
            readonly
            class="block w-full rounded-lg border border-gray-300 bg-white p-3 text-sm text-gray-900 shadow-sm dark:border-white/15 dark:bg-gray-900 dark:text-gray-100"
        >{{ $message }}</textarea>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-2 pt-2">
        <x-filament::button
            type="button"
            color="gray"
            icon="heroicon-o-clipboard-document-check"
            x-on:click="navigator.clipboard.writeText(waText); copiedText = true; setTimeout(() => copiedText = false, 2000)"
        >
            <span x-text="copiedText ? 'Teks tersalin' : 'Salin teks'"></span>
        </x-filament::button>

        <x-filament::button
            tag="a"
            href="{{ $wa_url }}"
            target="_blank"
            rel="noopener"
            color="success"
            icon="heroicon-o-chat-bubble-left-ellipsis"
        >
            Buka WhatsApp
        </x-filament::button>
    </div>
</div>
