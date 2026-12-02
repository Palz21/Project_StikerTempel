<style>
    html.lenis, html.lenis body { height: auto; }
    .lenis.lenis-smooth { scroll-behavior: auto !important; }
    .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
    .lenis.lenis-stopped { overflow: hidden; }
</style>
<script src="https://cdn.jsdelivr.net/npm/lenis@latest/dist/lenis.min.js" defer></script>
<script>
    (function () {
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        const initLenis = () => {
            if (typeof window.Lenis === 'undefined') {
                return;
            }

            if (window.__caLenis) {
                window.__caLenis.resize();
                return;
            }

            const lenis = new window.Lenis({
                lerp: 0.095,
                smoothWheel: true,
                wheelMultiplier: 0.95,
                prevent: (node) => Boolean(
                    node && node.closest && node.closest('.fi-modal-window, .fi-dropdown-panel, [data-lenis-prevent], textarea, select')
                ),
            });

            window.__caLenis = lenis;

            if (window.gsap && window.ScrollTrigger) {
                lenis.on('scroll', window.ScrollTrigger.update);
                if (!window.__caLenisGsapTickerBound) {
                    window.__caLenisGsapTickerBound = true;
                    window.gsap.ticker.add((time) => {
                        lenis.raf(time * 1000);
                    });
                    window.gsap.ticker.lagSmoothing(0);
                }
            } else {
                const raf = (time) => {
                    if (window.__caLenisGsapTickerBound) {
                        return;
                    }
                    lenis.raf(time);
                    window.__caLenisRaf = window.requestAnimationFrame(raf);
                };
                window.__caLenisRaf = window.requestAnimationFrame(raf);
            }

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
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initLenis, { once: true });
        } else {
            initLenis();
        }
        window.addEventListener('load', initLenis, { once: true });
        document.addEventListener('livewire:navigated', () => {
            if (window.__caLenis) {
                window.__caLenis.resize();
            } else {
                initLenis();
            }
        });
    })();
</script>
