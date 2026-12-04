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
                x-on:click="navigator.clipboard.writeText(trackLink); copiedLink = true; setTimeout(() => copiedLink = false, 2000)"
            >
                <span class="ca-morph-icon" :class="{ 'is-active': copiedLink }" style="margin-right:4px;" aria-hidden="true">
                    <svg class="ca-icon-default" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" /><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" /></svg>
                    <svg class="ca-icon-active" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                </span>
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
            x-on:click="navigator.clipboard.writeText(waText); copiedText = true; setTimeout(() => copiedText = false, 2000)"
        >
            <span class="ca-morph-icon" :class="{ 'is-active': copiedText }" style="margin-right:4px;" aria-hidden="true">
                <svg class="ca-icon-default" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" /><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" /></svg>
                <svg class="ca-icon-active" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
            </span>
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
