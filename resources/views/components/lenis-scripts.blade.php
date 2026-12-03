<style>
    @view-transition { navigation: auto; }
    ::view-transition-old(root) { animation: caVtFadeOut 180ms cubic-bezier(0.22, 1, 0.36, 1) both; }
    ::view-transition-new(root) { animation: caVtFadeIn 280ms cubic-bezier(0.16, 1, 0.3, 1) both; }
    @keyframes caVtFadeOut {
        from { opacity: 1; }
        to   { opacity: 0.35; }
    }
    @keyframes caVtFadeIn {
        from { opacity: 0.35; transform: translateY(6px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    html.lenis, html.lenis body { height: auto; }
    .lenis.lenis-smooth { scroll-behavior: auto !important; }
    .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
    .lenis.lenis-stopped { overflow: hidden; }

    /* Smooth SPA Page Transition Bar & Cross-Dissolve */
    #ca-nav-progress {
        position: fixed;
        top: 0;
        left: 0;
        height: 3px;
        width: 0%;
        z-index: 9999;
        pointer-events: none;
        opacity: 0;
        background: linear-gradient(90deg, #0284c7 0%, #38bdf8 55%, #0ea5e9 100%);
        box-shadow: 0 0 10px rgba(56, 189, 248, 0.65);
        transition: width 280ms cubic-bezier(0.16, 1, 0.3, 1), opacity 220ms ease;
    }
    .ca-page-leaving {
        opacity: 0.45 !important;
        transform: translateY(6px) !important;
        filter: blur(1.5px) !important;
        transition: opacity 150ms ease-out, transform 150ms ease-out, filter 150ms ease-out !important;
    }
    @keyframes caPageEnter {
        0% {
            opacity: 0.15;
            transform: translateY(10px);
            filter: blur(1.5px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
            filter: blur(0);
        }
    }
    .ca-page-entering {
        animation: caPageEnter 340ms cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    @media (prefers-reduced-motion: reduce) {
        .ca-page-leaving {
            transform: none !important;
            filter: none !important;
        }
        @keyframes caPageEnter {
            0%   { opacity: 0.5; }
            100% { opacity: 1; }
        }
        .ca-page-entering { animation-duration: 180ms; }
    }
</style>
<div id="ca-nav-progress" aria-hidden="true"></div>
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

        const getPageContainer = () => document.querySelector('main.container, .fi-main');

        const startPageTransition = () => {
            const bar = document.getElementById('ca-nav-progress');
            if (bar) {
                bar.style.opacity = '1';
                bar.style.width = '76%';
            }
            const container = getPageContainer();
            if (container) {
                container.classList.remove('ca-page-entering');
                container.classList.add('ca-page-leaving');
            }
        };

        const finishPageTransition = () => {
            const bar = document.getElementById('ca-nav-progress');
            if (bar) {
                bar.style.width = '100%';
                window.setTimeout(() => {
                    bar.style.opacity = '0';
                    window.setTimeout(() => {
                        bar.style.width = '0%';
                    }, 220);
                }, 140);
            }

            const container = getPageContainer();
            if (container) {
                container.classList.remove('ca-page-leaving');
                container.classList.remove('ca-page-entering');
                void container.offsetWidth;
                container.classList.add('ca-page-entering');

                const clearEnter = () => {
                    container.classList.remove('ca-page-entering');
                };
                container.addEventListener('animationend', clearEnter, { once: true });
                window.setTimeout(clearEnter, 400);
            }
        };

        if (!window.__caPageTransitionBound) {
            window.__caPageTransitionBound = true;
            document.addEventListener('livewire:navigate', startPageTransition);
            document.addEventListener('livewire:navigating', startPageTransition);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initLenis, { once: true });
        } else {
            initLenis();
        }
        document.addEventListener('livewire:navigated', () => {
            document.documentElement.classList.add('lenis', 'lenis-smooth');
            finishPageTransition();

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
