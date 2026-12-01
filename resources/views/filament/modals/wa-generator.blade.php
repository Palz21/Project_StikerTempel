<div
    x-data="{
        copiedText: false,
        copiedLink: false,
        waText: @js($message),
        trackLink: @js($tracking_url),
    }"
    class="ca-stack"
    style="gap: 16px;"
>
    <div class="ca-box">
        <div style="font-size:12px; font-weight:500; color:var(--ca-muted); margin-bottom:8px;">
            Tautan pelacakan publik pelanggan
        </div>
        <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px;">
            <code class="ca-code">{{ $tracking_url }}</code>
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

    <div>
        <div style="font-size:13px; font-weight:500; color:var(--ca-ink); margin-bottom:8px;">
            Pratinjau pesan WhatsApp
        </div>
        <textarea rows="10" readonly class="ca-textarea">{{ $message }}</textarea>
    </div>

    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:flex-end; gap:8px;">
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
