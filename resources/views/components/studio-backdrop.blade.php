@props([
    'variant' => 'public',
])

<div class="bg-canvas ca-bg-canvas ca-bg-{{ $variant }}" aria-hidden="true">
    <div class="bg-mesh ca-bg-mesh"></div>
    <div class="bg-grid ca-bg-grid"></div>
    <div class="bg-texture ca-bg-grain"></div>
    <div class="bg-halftone-flanks ca-bg-halftone"></div>

    {{-- Top-Left & Left Margin Print Atelier Graphics --}}
    <svg class="ca-bg-flank ca-bg-flank-tl" viewBox="0 0 420 420" fill="none">
        <circle cx="80" cy="70" r="240" stroke="#0284c7" stroke-opacity="0.22" stroke-width="1.4" stroke-dasharray="8 8" />
        <circle cx="80" cy="70" r="180" stroke="#0ea5e9" stroke-opacity="0.26" stroke-width="1.2" />
        <circle cx="80" cy="70" r="118" stroke="#1d4ed8" stroke-opacity="0.20" stroke-width="1.2" stroke-dasharray="4 6" />
        <path d="M-20 270C80 210 155 295 255 225C335 170 385 205 430 165" stroke="#0284c7" stroke-opacity="0.24" stroke-width="1.5" />
        <path d="M-20 315C90 250 170 340 275 268C355 212 395 245 430 210" stroke="#38bdf8" stroke-opacity="0.28" stroke-width="1.2" stroke-dasharray="5 5" />
        <circle cx="195" cy="145" r="5" fill="#0ea5e9" fill-opacity="0.34" />
        <circle cx="292" cy="108" r="3.5" fill="#1d4ed8" fill-opacity="0.32" />
    </svg>

    {{-- Top-Right & Right Margin Print Atelier Graphics --}}
    <svg class="ca-bg-flank ca-bg-flank-tr" viewBox="0 0 420 420" fill="none">
        <circle cx="345" cy="78" r="235" stroke="#1d4ed8" stroke-opacity="0.20" stroke-width="1.4" />
        <circle cx="345" cy="78" r="172" stroke="#0284c7" stroke-opacity="0.24" stroke-width="1.2" stroke-dasharray="7 7" />
        <circle cx="345" cy="78" r="110" stroke="#38bdf8" stroke-opacity="0.28" stroke-width="1.2" />
        <path d="M0 155C75 198 152 122 248 188C325 240 375 196 440 242" stroke="#1d4ed8" stroke-opacity="0.22" stroke-width="1.5" />
        <path d="M25 205C105 242 175 170 268 232C340 280 385 242 440 282" stroke="#0ea5e9" stroke-opacity="0.26" stroke-width="1.2" stroke-dasharray="4 6" />
        <rect x="218" y="96" width="10" height="10" rx="2" transform="rotate(45 218 96)" stroke="#0284c7" stroke-opacity="0.34" stroke-width="1.4" />
    </svg>

    {{-- Bottom-Left & Bottom-Right Soft Geometric Flank Accent --}}
    <svg class="ca-bg-flank ca-bg-flank-bl" viewBox="0 0 320 260" fill="none">
        <path d="M-20 180C55 110 135 200 225 135C270 102 300 120 330 95" stroke="#0284c7" stroke-opacity="0.22" stroke-width="1.4" />
        <circle cx="64" cy="196" r="96" stroke="#38bdf8" stroke-opacity="0.24" stroke-width="1.2" stroke-dasharray="6 6" />
    </svg>
    <svg class="ca-bg-flank ca-bg-flank-br" viewBox="0 0 320 260" fill="none">
        <path d="M-10 95C70 140 145 78 235 142C280 174 305 156 340 180" stroke="#1d4ed8" stroke-opacity="0.20" stroke-width="1.4" />
        <circle cx="256" cy="196" r="104" stroke="#0284c7" stroke-opacity="0.22" stroke-width="1.2" stroke-dasharray="5 6" />
    </svg>

    {{-- Desktop Outer Flank Print Calibration Marks & Ink Swatch Rail --}}
    <div class="ca-bg-rail ca-bg-rail-left">
        <div class="ca-bg-target">
            <span></span>
        </div>
        <div class="ca-bg-ruler">
            <i></i><i></i><i class="tall"></i><i></i><i></i><i class="tall"></i><i></i><i></i>
        </div>
        <div class="ca-bg-swatches">
            <span style="background:#38bdf8;"></span>
            <span style="background:#0284c7;"></span>
            <span style="background:#1d4ed8;"></span>
            <span style="background:#0f172a;"></span>
        </div>
    </div>

    <div class="ca-bg-rail ca-bg-rail-right">
        <div class="ca-bg-target">
            <span></span>
        </div>
        <div class="ca-bg-ruler right">
            <i></i><i></i><i class="tall"></i><i></i><i></i><i class="tall"></i><i></i><i></i>
        </div>
    </div>

    <div class="bg-vignette ca-bg-vignette"></div>
    <div class="bg-reg-marks">
        <span class="reg-mark tl"></span>
        <span class="reg-mark tr"></span>
        <span class="reg-mark bl"></span>
        <span class="reg-mark br"></span>
    </div>
</div>

<style>
    .ca-bg-canvas {
        position: fixed;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
        background-color: #e4effa;
    }
    .dark .ca-bg-admin {
        background-color: #0b1220;
    }
    .ca-bg-mesh {
        position: absolute;
        inset: -8%;
        background:
            radial-gradient(50% 44% at 8% 12%, rgba(14, 165, 233, 0.34), transparent 64%),
            radial-gradient(46% 42% at 92% 10%, rgba(37, 99, 235, 0.28), transparent 64%),
            radial-gradient(52% 46% at 88% 88%, rgba(2, 132, 199, 0.30), transparent 66%),
            radial-gradient(48% 44% at 10% 88%, rgba(99, 102, 241, 0.22), transparent 64%);
        filter: blur(34px);
        animation: caBgAuraDrift 18s ease-in-out infinite alternate;
    }
    .dark .ca-bg-admin .ca-bg-mesh {
        background:
            radial-gradient(46% 42% at 10% 14%, rgba(56, 189, 248, 0.18), transparent 66%),
            radial-gradient(44% 40% at 90% 12%, rgba(37, 99, 235, 0.20), transparent 66%),
            radial-gradient(48% 42% at 86% 86%, rgba(14, 165, 233, 0.16), transparent 68%),
            radial-gradient(44% 40% at 12% 84%, rgba(99, 102, 241, 0.15), transparent 66%);
    }
    @keyframes caBgAuraDrift {
        0%   { transform: translate3d(0, 0, 0) scale(1); }
        100% { transform: translate3d(-1.8%, 1.5%, 0) scale(1.04); }
    }
    .ca-bg-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(to right, rgba(2, 132, 199, 0.085) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(2, 132, 199, 0.085) 1px, transparent 1px);
        background-size: 46px 46px;
        mask-image: radial-gradient(ellipse 94% 90% at 50% 45%, rgba(0, 0, 0, 0.45) 18%, rgba(0, 0, 0, 0.92) 86%);
        -webkit-mask-image: radial-gradient(ellipse 94% 90% at 50% 45%, rgba(0, 0, 0, 0.45) 18%, rgba(0, 0, 0, 0.92) 86%);
    }
    .dark .ca-bg-admin .ca-bg-grid {
        background-image:
            linear-gradient(to right, rgba(56, 189, 248, 0.06) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(56, 189, 248, 0.06) 1px, transparent 1px);
    }
    .ca-bg-grain {
        position: absolute;
        inset: 0;
        background-image: url('/images/bg-grain.png');
        background-size: 180px 180px;
        background-repeat: repeat;
        opacity: 0.24;
    }
    .dark .ca-bg-admin .ca-bg-grain {
        opacity: 0.16;
    }
    .ca-bg-halftone {
        position: absolute;
        inset: 0;
        background-image: url('/images/bg-halftone.png');
        background-size: 44px 44px;
        background-repeat: repeat;
        opacity: 0.42;
        mask-image: linear-gradient(90deg, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.22) 10%, rgba(0, 0, 0, 0) 24%, rgba(0, 0, 0, 0) 76%, rgba(0, 0, 0, 0.22) 90%, rgba(0, 0, 0, 0.85) 100%);
        -webkit-mask-image: linear-gradient(90deg, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.22) 10%, rgba(0, 0, 0, 0) 24%, rgba(0, 0, 0, 0) 76%, rgba(0, 0, 0, 0.22) 90%, rgba(0, 0, 0, 0.85) 100%);
    }

    /* Corner & Side Flank Vector Atelier Ornaments */
    .ca-bg-flank {
        position: absolute;
        pointer-events: none;
        opacity: 0.62;
    }
    .ca-bg-flank-tl {
        top: -20px;
        left: -20px;
        width: clamp(220px, 28vw, 420px);
        height: auto;
    }
    .ca-bg-flank-tr {
        top: -20px;
        right: -20px;
        width: clamp(220px, 28vw, 420px);
        height: auto;
    }
    .ca-bg-flank-bl {
        bottom: -10px;
        left: -10px;
        width: clamp(180px, 22vw, 320px);
        height: auto;
    }
    .ca-bg-flank-br {
        bottom: -10px;
        right: -10px;
        width: clamp(180px, 22vw, 320px);
        height: auto;
    }

    /* Outer Side Margin Calibration Rails (>= 1240px desktop) */
    .ca-bg-rail {
        display: none;
    }
    @media (min-width: 1240px) {
        .ca-bg-rail {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 22px;
            opacity: 0.72;
        }
        .ca-bg-rail-left { left: 18px; }
        .ca-bg-rail-right { right: 18px; }
        .ca-bg-target {
            position: relative;
            width: 22px;
            height: 22px;
            border-radius: 999px;
            border: 1.5px solid rgba(2, 132, 199, 0.42);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .ca-bg-target::before,
        .ca-bg-target::after {
            content: '';
            position: absolute;
            background: rgba(2, 132, 199, 0.42);
        }
        .ca-bg-target::before { width: 30px; height: 1px; }
        .ca-bg-target::after  { width: 1px; height: 30px; }
        .ca-bg-target span {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: #0284c7;
        }
        .ca-bg-ruler {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 7px;
            padding: 8px 0;
            border-left: 1.5px solid rgba(2, 132, 199, 0.28);
        }
        .ca-bg-ruler.right {
            align-items: flex-end;
            border-left: none;
            border-right: 1.5px solid rgba(2, 132, 199, 0.28);
        }
        .ca-bg-ruler i {
            display: block;
            width: 8px;
            height: 1.5px;
            background: rgba(2, 132, 199, 0.34);
        }
        .ca-bg-ruler i.tall {
            width: 15px;
            background: rgba(2, 132, 199, 0.52);
        }
        .ca-bg-swatches {
            display: flex;
            flex-direction: column;
            gap: 7px;
            padding: 7px 5px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.65);
            border: 1px solid rgba(2, 132, 199, 0.26);
        }
        .dark .ca-bg-admin .ca-bg-swatches {
            background: rgba(17, 28, 48, 0.72);
        }
        .ca-bg-swatches span {
            width: 8px;
            height: 8px;
            border-radius: 999px;
        }
    }

    /* Strong Spotlight Vignette (keeps center luminous while framing outer margins cleanly) */
    .ca-bg-vignette {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 68% 66% at 50% 42%, rgba(255, 255, 255, 0.72) 28%, rgba(224, 242, 254, 0.22) 64%, rgba(15, 23, 42, 0.14) 100%),
            linear-gradient(90deg, rgba(15, 23, 42, 0.10) 0%, transparent 14%, transparent 86%, rgba(15, 23, 42, 0.10) 100%);
    }
    .dark .ca-bg-admin .ca-bg-vignette {
        background:
            radial-gradient(ellipse 72% 70% at 50% 44%, transparent 32%, rgba(2, 6, 23, 0.74) 100%);
    }
    .bg-reg-marks {
        display: none;
    }
    @media (min-width: 1360px) {
        .bg-reg-marks {
            display: block;
            position: absolute;
            inset: 0;
        }
        .reg-mark {
            position: absolute;
            width: 20px;
            height: 20px;
            border-color: rgba(2, 132, 199, 0.36);
            border-style: solid;
        }
        .reg-mark.tl { top: 24px; left: 24px; border-width: 2px 0 0 2px; }
        .reg-mark.tr { top: 24px; right: 24px; border-width: 2px 2px 0 0; }
        .reg-mark.bl { bottom: 24px; left: 24px; border-width: 0 0 2px 2px; }
        .reg-mark.br { bottom: 24px; right: 24px; border-width: 0 2px 2px 0; }
    }
</style>
