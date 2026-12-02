<style>
    html.lenis, html.lenis body { height: auto; }
    .lenis.lenis-smooth { scroll-behavior: auto !important; }
    .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
    .lenis.lenis-stopped { overflow: hidden; }
</style>
<script src="{{ asset('vendor/lenis/lenis.min.js') }}" data-navigate-once></script>
<script data-navigate-once>
    (function () {
        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const initLenis = () => {
            if (typeof window.Lenis === 'undefined') {
                return;
            }

            if (window.__caLenis) {
                window.__caLenis.resize();
                return;
            }

            const lenis = new window.Lenis({
                lerp: reducedMotion ? 0.13 : 0.085,
                smoothWheel: true,
                wheelMultiplier: 1.0,
                prevent: (node) => Boolean(
                    node && node.closest && node.closest('.fi-modal-window, .fi-dropdown-panel, [data-lenis-prevent], textarea, select')
                ),
            });

            window.__caLenis = lenis;
            document.documentElement.classList.add('lenis', 'lenis-smooth');

            const bindTickerOrRaf = () => {
                if (window.gsap && window.ScrollTrigger) {
                    if (!window.__caLenisGsapTickerBound) {
                        window.__caLenisGsapTickerBound = true;
                        lenis.on('scroll', window.ScrollTrigger.update);
                        window.gsap.ticker.add((time) => {
                            lenis.raf(time * 1000);
                        });
                        window.gsap.ticker.lagSmoothing(0);
                    }
                    return;
                }

                if (!window.__caLenisRafRunning) {
                    window.__caLenisRafRunning = true;
                    const raf = (time) => {
                        if (window.__caLenisGsapTickerBound) {
                            window.__caLenisRafRunning = false;
                            return;
                        }
                        lenis.raf(time);
                        window.requestAnimationFrame(raf);
                    };
                    window.requestAnimationFrame(raf);
                }
            };

            bindTickerOrRaf();

            if (!window.__caLenisAnchorBound) {
                window.__caLenisAnchorBound = true;
                document.addEventListener('click', (event) => {
                    const link = event.target.closest('a[href*="#"]');
                    if (!link) {
                        return;
                    }
                    try {
                        const url = new URL(link.href, window.location.origin);
                        if (url.pathname === window.location.pathname && url.hash && url.hash.length > 1) {
                            const target = document.querySelector(url.hash);
                            if (target) {
                                event.preventDefault();
                                lenis.scrollTo(target, { offset: -78 });
                            }
                        }
                    } catch (_) {
                        // Ignore malformed hrefs
                    }
                });
            }
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initLenis, { once: true });
        } else {
            initLenis();
        }
        document.addEventListener('livewire:navigated', () => {
            document.documentElement.classList.add('lenis', 'lenis-smooth');
            if (!window.__caLenis) {
                initLenis();
            }

            if (window.__caLenis) {
                const hash = window.location.hash;
                if (hash && hash.length > 1) {
                    const target = document.querySelector(hash);
                    if (target) {
                        window.__caLenis.resize();
                        window.requestAnimationFrame(() => {
                            window.__caLenis.scrollTo(target, { offset: -78 });
                        });
                        return;
                    }
                }
                window.__caLenis.scrollTo(0, { immediate: true });
                window.__caLenis.resize();
            }
        });
    })();
</script>
