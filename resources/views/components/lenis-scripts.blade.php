<style>
    html { scroll-behavior: smooth; }
    #ca-nav-progress {
        position: fixed;
        top: 0;
        left: 0;
        height: 2px;
        width: 0%;
        z-index: 9999;
        pointer-events: none;
        opacity: 0;
        background-color: #0284c7;
        transition: width 220ms cubic-bezier(0.22, 1, 0.36, 1), opacity 180ms ease;
    }
    @media (prefers-reduced-motion: reduce) {
        html { scroll-behavior: auto; }
    }
</style>
<div id="ca-nav-progress" aria-hidden="true"></div>
<script data-navigate-once>
    (function () {
        if (window.__caNavBound) {
            return;
        }
        window.__caNavBound = true;

        const bar = () => document.getElementById('ca-nav-progress');

        document.addEventListener('livewire:navigate', () => {
            const el = bar();
            if (!el) return;
            el.style.opacity = '1';
            el.style.width = '72%';
        });

        document.addEventListener('livewire:navigated', () => {
            const el = bar();
            if (el) {
                el.style.width = '100%';
                window.setTimeout(() => {
                    el.style.opacity = '0';
                    window.setTimeout(() => { el.style.width = '0%'; }, 180);
                }, 120);
            }

            if (window.location.hash && window.location.hash.length > 1) {
                const target = document.querySelector(window.location.hash);
                if (target) {
                    const topbar = document.querySelector('.topbar-wrap, .fi-topbar');
                    const offset = (topbar ? topbar.offsetHeight : 64) + 16;
                    const y = target.getBoundingClientRect().top + window.scrollY - offset;
                    window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
                }
            }
        });
    })();
</script>
