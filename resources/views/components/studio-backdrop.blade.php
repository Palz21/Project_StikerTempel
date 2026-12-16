@props([
    'variant' => 'public',
])

{{-- Quiet, clean tinted-neutral canvas (zero drifting blur blobs, zero decorative filler) --}}
<div class="ca-bg-canvas ca-bg-{{ $variant }}" aria-hidden="true"></div>

<style>
    .ca-bg-canvas {
        position: fixed;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background-color: #f6f8fb;
    }
    .dark .ca-bg-admin {
        background-color: #0b1220;
    }
</style>
