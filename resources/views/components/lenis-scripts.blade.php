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

    /* In-page Anchor Slider Micro Sweep & Target Section Arrival Halo */
    @keyframes caTargetMicroSweep {
        0% {
            box-shadow: 0 0 0 0 rgba(2, 132, 199, 0), 0 0 0 0 rgba(56, 189, 248, 0);
        }
        28% {
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.48), 0 22px 48px -14px rgba(2, 132, 199, 0.36);
        }
        100% {
            box-shadow: 0 0 0 10px rgba(56, 189, 248, 0), 0 0 0 0 rgba(2, 132, 199, 0);
        }
    }
    @keyframes caArrivalBeam {
        0%   { opacity: 0; transform: translateX(-120%) skewX(-18deg); }
        18%  { opacity: 1; }
        100% { opacity: 0; transform: translateX(135%) skewX(-18deg); }
    }
    .ca-section-arrive {
        position: relative;
        animation: caTargetMicroSweep 1150ms cubic-bezier(0.16, 1, 0.3, 1) 1;
    }
    .ca-arrival-beam {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 8;
        border-radius: inherit;
        background: linear-gradient(108deg, transparent 22%, rgba(255, 255, 255, 0.72) 48%, rgba(56, 189, 248, 0.26) 56%, transparent 78%);
        animation: caArrivalBeam 880ms cubic-bezier(0.16, 1, 0.3, 1) 1 forwards;
    }
    @keyframes caControlPulse {
        0%   { transform: scale(0.95); }
        55%  { transform: scale(1.04); }
        100% { transform: scale(1); }
    }
    .ca-anchor-clicked {
        animation: caControlPulse 420ms cubic-bezier(0.34, 1.56, 0.64, 1) 1;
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

        const triggerArrivalSweep = (target) => {
            if (!target) {
                return;
            }
            target.classList.remove('ca-section-arrive');
            void target.offsetWidth;
            target.classList.add('ca-section-arrive');

            const hadPositionStatic = window.getComputedStyle(target).position === 'static';
            if (hadPositionStatic) {
                target.style.position = 'relative';
            }

            const existingBeam = target.querySelector('.ca-arrival-beam');
            if (existingBeam) {
                existingBeam.remove();
            }
            const beam = document.createElement('span');
            beam.className = 'ca-arrival-beam';
            beam.setAttribute('aria-hidden', 'true');
            target.appendChild(beam);

            window.setTimeout(() => {
                beam.remove();
                target.classList.remove('ca-section-arrive');
                if (hadPositionStatic) {
                    target.style.position = '';
                }
            }, 1200);
        };

        const smoothSlideToTarget = (target, triggerEl, hashText) => {
            if (!target) {
                return;
            }
            if (triggerEl) {
                triggerEl.classList.remove('ca-anchor-clicked');
                void triggerEl.offsetWidth;
                triggerEl.classList.add('ca-anchor-clicked');
                window.setTimeout(() => triggerEl.classList.remove('ca-anchor-clicked'), 450);
            }

            const topbar = document.querySelector('.topbar-wrap, .fi-topbar');
            const headerOffset = -Math.max(82, (topbar ? topbar.offsetHeight : 64) + 18);

            if (hashText && window.history && typeof window.history.replaceState === 'function') {
                window.history.replaceState(null, '', hashText);
            }

            const lenis = window.__caLenis;
            if (lenis && typeof lenis.scrollTo === 'function') {
                lenis.scrollTo(target, {
                    offset: headerOffset,
                    duration: reducedMotion ? 0.45 : 1.15,
                    easing: (t) => (t === 1 ? 1 : 1 - Math.pow(2, -10 * t)),
                    onComplete: () => triggerArrivalSweep(target),
                });
                return;
            }

            const top = target.getBoundingClientRect().top + window.scrollY + headerOffset;
            window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
            window.setTimeout(() => triggerArrivalSweep(target), 420);
        };

        const initLenis = () => {
            if (typeof window.Lenis === 'undefined') {
                return;
            }

            if (window.__caLenis) {
                window.__caLenis.resize();
                return;
            }

            const lenis = new window.Lenis({
                lerp: reducedMotion ? 0.14 : 0.082,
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
                    const link = event.target.closest('a[href*="#"], [data-scroll-target]');
                    if (!link) {
                        return;
                    }
                    try {
                        const scrollSel = link.getAttribute('data-scroll-target');
                        if (scrollSel) {
                            const target = document.querySelector(scrollSel);
                            if (target) {
                                event.preventDefault();
                                smoothSlideToTarget(target, link, scrollSel);
                            }
                            return;
                        }
                        const url = new URL(link.href, window.location.origin);
                        if (url.pathname === window.location.pathname && url.hash && url.hash.length > 1) {
                            const target = document.querySelector(url.hash);
                            if (target) {
                                event.preventDefault();
                                smoothSlideToTarget(target, link, url.hash);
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
                            smoothSlideToTarget(target, null, hash);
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
