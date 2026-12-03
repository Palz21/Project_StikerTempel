<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Cindy Advertising – Percetakan Kemasan Custom & Sablon DTF' }}</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=IBM+Plex+Mono:wght@400;500;600&family=Playfair+Display:ital,wght@1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/public-layout.css') }}?v={{ filemtime(public_path('css/public-layout.css')) }}">
    @if (request()->routeIs('public.home'))
        <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
    @endif
    @livewireStyles
</head>
<body>
    <div class="bg-canvas" aria-hidden="true">
        <div class="bg-mesh"></div>
        <div class="bg-grid"></div>
        <div class="bg-texture"></div>
        <div class="bg-halftone-flanks"></div>
        <div class="bg-vignette"></div>
        <div class="bg-reg-marks">
            <span class="reg-mark tl"></span>
            <span class="reg-mark tr"></span>
            <span class="reg-mark bl"></span>
            <span class="reg-mark br"></span>
        </div>
    </div>

    @php($shopHeader = \App\Models\ShopSetting::current())
    <div
        class="topbar-wrap"
        x-data="{ mobileMenuOpen: false }"
        x-on:keydown.escape.window="mobileMenuOpen = false"
    >
        <header class="topbar">
            <div class="topbar-inner">
                <a href="{{ route('public.home') }}" wire:navigate class="brand">
                    <span class="brand-wordmark">Cindy <em>Advertising</em></span>
                    <span class="brand-sub">Kemasan Custom &amp; Sablon DTF</span>
                </a>

                <nav class="nav-center" aria-label="Navigasi Utama">
                    <a href="{{ route('public.home') }}#sec-layanan" @if (! request()->routeIs('public.home')) wire:navigate @endif>Layanan</a>
                    <a href="{{ route('public.home') }}#sec-galeri" @if (! request()->routeIs('public.home')) wire:navigate @endif>Hasil Cetak</a>
                    <a href="{{ route('public.home') }}#sec-alur" @if (! request()->routeIs('public.home')) wire:navigate @endif>Cara Pesan</a>
                    <a href="{{ route('public.home') }}#lacak-pesanan" @if (! request()->routeIs('public.home')) wire:navigate @endif>Lacak Pesanan</a>
                </nav>

                <div class="nav-actions">
                    <a href="{{ route('public.order') }}" wire:navigate class="nav-link">
                        <span>Pesan Sekarang</span>
                    </a>
                    <button
                        type="button"
                        class="ca-menu-toggle"
                        :class="{ 'is-open': mobileMenuOpen }"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-label="Buka atau tutup menu navigasi"
                        x-on:click="mobileMenuOpen = ! mobileMenuOpen"
                    >
                        <svg class="ca-morph-burger" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                            <line class="line-top" x1="4" y1="7" x2="20" y2="7" />
                            <line class="line-mid" x1="4" y1="12" x2="20" y2="12" />
                            <line class="line-bot" x1="4" y1="17" x2="20" y2="17" />
                        </svg>
                    </button>
                </div>
            </div>
        </header>

        <nav
            x-show="mobileMenuOpen"
            x-cloak
            class="ca-mobile-drawer"
            aria-label="Menu Navigasi Mobile"
        >
            <a href="{{ route('public.home') }}#sec-layanan" @if (! request()->routeIs('public.home')) wire:navigate @endif x-on:click="mobileMenuOpen = false">
                <span>Layanan Cetak</span>
                <span>&rarr;</span>
            </a>
            <a href="{{ route('public.home') }}#sec-galeri" @if (! request()->routeIs('public.home')) wire:navigate @endif x-on:click="mobileMenuOpen = false">
                <span>Hasil Cetak Nyata</span>
                <span>&rarr;</span>
            </a>
            <a href="{{ route('public.home') }}#sec-alur" @if (! request()->routeIs('public.home')) wire:navigate @endif x-on:click="mobileMenuOpen = false">
                <span>Cara Pesan</span>
                <span>&rarr;</span>
            </a>
            <a href="{{ route('public.home') }}#lacak-pesanan" @if (! request()->routeIs('public.home')) wire:navigate @endif x-on:click="mobileMenuOpen = false">
                <span>Lacak Status Pesanan</span>
                <span>&rarr;</span>
            </a>
        </nav>
    </div>

    <main class="container">
        {{ $slot }}
    </main>

    <footer class="footer">
        <div>{{ $shopHeader->shop_name }} &ndash; {{ $shopHeader->address }}</div>
        <div style="margin-top: 6px; display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 4px 10px;">
            <span style="white-space: nowrap;">Buka Senin–Sabtu, 08.00–17.00 WIB</span>
            <span style="opacity: 0.45;" aria-hidden="true">|</span>
            <a href="{{ url('/admin') }}" style="color: var(--text-muted); text-decoration: underline; text-underline-offset: 3px; white-space: nowrap;">Portal Staf / Admin</a>
        </div>
    </footer>

    @livewireScripts
    @include('components.lenis-scripts')
</body>
</html>
