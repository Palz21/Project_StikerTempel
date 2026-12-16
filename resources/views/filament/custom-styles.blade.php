<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Playfair+Display:ital,wght@1,600;1,700&display=swap" rel="stylesheet">
<style>
    :root {
        --ca-ease: cubic-bezier(0.22, 1, 0.36, 1);
        --ca-ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
        --ca-sky: #0284c7;
        --ca-sky-dark: #0369a1;
        --ca-sky-soft: #e0f2fe;
        --ca-sky-tint: #f0f9ff;
        --ca-sky-border: rgba(2, 132, 199, 0.36);
        --ca-bg: #f4f8fc;
        --ca-surface: #ffffff;
        --ca-surface-alt: #f8fbff;
        --ca-ink: #0f172a;
        --ca-secondary: #334155;
        --ca-muted: #475569;
        --ca-hairline: rgba(15, 23, 42, 0.18);
        --ca-border-strong: rgba(15, 23, 42, 0.28);
        --ca-font-serif: 'Playfair Display', Georgia, serif;
        --ca-font-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    }

    .dark {
        --ca-bg: #0b1220;
        --ca-surface: #111c30;
        --ca-surface-alt: #0f1a2d;
        --ca-ink: #f8fafc;
        --ca-secondary: #e2e8f0;
        --ca-muted: #cbd5e1;
        --ca-sky-soft: rgba(14, 165, 233, 0.18);
        --ca-sky-tint: rgba(14, 165, 233, 0.09);
        --ca-sky-border: rgba(56, 189, 248, 0.44);
        --ca-hairline: rgba(148, 163, 184, 0.28);
        --ca-border-strong: rgba(148, 163, 184, 0.42);
    }

    /* === Filament Core Chrome Polish + Transparent Foreground Above Studio Backdrop === */
    .fi-body {
        background-color: var(--ca-bg);
        color: var(--ca-ink);
    }
    .fi-layout,
    .fi-main-ctn,
    .fi-main {
        position: relative;
        z-index: 1;
        background: transparent !important;
    }
    .fi-sidebar {
        background-color: rgba(255, 255, 255, 0.90);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-right: 1px solid var(--ca-hairline);
    }
    .dark .fi-sidebar {
        background-color: rgba(17, 28, 48, 0.90);
    }
    .fi-topbar > nav {
        background-color: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border-bottom: 1.5px solid var(--ca-border-strong);
        box-shadow: 0 6px 20px -14px rgba(15, 23, 42, 0.14);
    }
    .dark .fi-topbar > nav {
        background-color: rgba(17, 28, 48, 0.88);
    }
    .fi-topbar-item-button {
        border-radius: 10px;
        transition:
            transform 420ms var(--ca-ease-spring),
            background-color 160ms var(--ca-ease),
            color 160ms var(--ca-ease);
    }
    .fi-topbar-item-button:hover {
        background-color: var(--ca-sky-tint);
        transform: translateY(-1px);
    }
    .fi-topbar-item-active .fi-topbar-item-button {
        background-color: var(--ca-sky-soft);
        box-shadow: inset 0 0 0 1px var(--ca-sky-border);
    }
    .fi-topbar-item-active .fi-topbar-item-label,
    .fi-topbar-item-active .fi-topbar-item-icon {
        color: var(--ca-sky-dark) !important;
        font-weight: 600;
    }
    .dark .fi-topbar-item-active .fi-topbar-item-label,
    .dark .fi-topbar-item-active .fi-topbar-item-icon {
        color: #7dd3fc !important;
    }
    .fi-sidebar-item-button {
        min-height: 38px;
        border-radius: 10px;
        transition: background-color 140ms var(--ca-ease), color 140ms var(--ca-ease);
    }
    .fi-sidebar-item-active .fi-sidebar-item-button {
        background-color: var(--ca-sky-soft);
        box-shadow: inset 3px 0 0 var(--ca-sky);
    }
    .fi-sidebar-item-active .fi-sidebar-item-label,
    .fi-sidebar-item-active .fi-sidebar-item-icon {
        color: var(--ca-sky-dark) !important;
    }
    .dark .fi-sidebar-item-active .fi-sidebar-item-label,
    .dark .fi-sidebar-item-active .fi-sidebar-item-icon {
        color: #7dd3fc !important;
    }
    .fi-section,
    .fi-ta-ctn,
    .fi-wi-stats-overview-stat,
    .fi-simple-main {
        background-color: rgba(255, 255, 255, 0.96);
        border-radius: 14px;
        border: 1.5px solid var(--ca-border-strong);
        box-shadow: 0 4px 14px -6px rgba(2, 132, 199, 0.08);
    }
    .dark .fi-section,
    .dark .fi-ta-ctn,
    .dark .fi-wi-stats-overview-stat,
    .dark .fi-simple-main {
        background-color: rgba(17, 28, 48, 0.96);
        box-shadow: 0 8px 20px -10px rgba(0, 0, 0, 0.45);
    }
    .fi-ta-header-ctn {
        border-bottom: 1.5px solid var(--ca-hairline);
    }
    .fi-ta-header-cell {
        background-color: var(--ca-surface-alt);
        border-bottom: 1.5px solid var(--ca-border-strong);
        border-right: 1px solid var(--ca-hairline);
    }
    .fi-ta-header-cell:last-child { border-right: none; }
    .fi-ta-row {
        border-bottom: 1.5px solid var(--ca-hairline);
    }
    .fi-ta-cell {
        border-right: 1px solid rgba(15, 23, 42, 0.09);
    }
    .dark .fi-ta-cell {
        border-right-color: rgba(148, 163, 184, 0.14);
    }
    .fi-ta-cell:last-child { border-right: none; }
    .fi-ta-row:hover {
        background-color: var(--ca-sky-tint);
    }
    .fi-tabs {
        background-color: var(--ca-surface);
        border: 1.5px solid var(--ca-hairline);
        border-radius: 12px;
        padding: 4px;
    }
    .fi-tabs-item-active {
        background-color: var(--ca-sky-soft) !important;
        border-radius: 8px;
    }
    .fi-tabs-item-active .fi-tabs-item-label {
        color: var(--ca-sky-dark) !important;
    }
    .dark .fi-tabs-item-active .fi-tabs-item-label {
        color: #7dd3fc !important;
    }
    .fi-topbar-item-label {
        color: var(--ca-secondary);
        font-weight: 500;
    }
    .fi-header:has(.fi-header-heading:not(:empty)) {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.96) 0%, rgba(240, 249, 255, 0.92) 100%);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1.5px solid var(--ca-border-strong);
        border-radius: 16px;
        padding: 16px 20px;
        box-shadow: 0 8px 24px -12px rgba(2, 132, 199, 0.14);
        margin-bottom: 4px;
    }
    .dark .fi-header:has(.fi-header-heading:not(:empty)) {
        background: linear-gradient(135deg, rgba(17, 28, 48, 0.96) 0%, rgba(15, 26, 45, 0.92) 100%);
        box-shadow: 0 10px 28px -12px rgba(0, 0, 0, 0.45);
    }
    .fi-breadcrumbs-list {
        gap: 0.4rem;
    }
    .fi-breadcrumbs-item-label {
        color: #334155 !important;
        font-weight: 500;
        font-size: 0.8125rem;
        letter-spacing: 0.005em;
    }
    .fi-breadcrumbs-item:last-child .fi-breadcrumbs-item-label {
        color: var(--ca-sky-dark) !important;
        font-weight: 600;
    }
    .fi-breadcrumbs-item-separator {
        color: #64748b !important;
    }
    .dark .fi-breadcrumbs-item-label {
        color: #cbd5e1 !important;
    }
    .dark .fi-breadcrumbs-item:last-child .fi-breadcrumbs-item-label {
        color: #7dd3fc !important;
    }
    .dark .fi-breadcrumbs-item-separator {
        color: #94a3b8 !important;
    }
    .fi-header-heading,
    .fi-simple-header-heading,
    .fi-section-header-heading {
        color: var(--ca-ink) !important;
        font-weight: 700;
        letter-spacing: -0.02em;
        text-rendering: optimizeLegibility;
    }
    .fi-header-subheading,
    .fi-simple-header-subheading,
    .fi-section-header-description,
    .fi-fo-field-wrp-helper-text,
    .fi-ta-text-item-description,
    .fi-pagination-overview {
        color: var(--ca-secondary) !important;
    }
    .fi-wi-stats-overview-stat-value,
    .fi-ta-text-item-label {
        font-variant-numeric: tabular-nums;
    }
    .fi-wi-stats-overview-stat-value {
        font-family: var(--ca-font-mono);
        font-weight: 500;
    }
    .fi-badge {
        border-radius: 6px;
        font-weight: 500;
    }
    .fi-btn {
        border-radius: 8px;
        font-weight: 500;
    }
    .fi-simple-layout {
        position: relative;
        z-index: 1;
        background: transparent !important;
    }

    /* === Brand Wordmark (Tanpa Template Ikon Logo) === */
    .ca-brand {
        display: inline-flex;
        align-items: center;
    }
    .ca-brand-text {
        display: flex;
        flex-direction: column;
        line-height: 1.08;
    }
    .fi-simple-header .ca-brand-text {
        align-items: center;
        text-align: center;
    }
    .ca-brand-title {
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--ca-ink);
        white-space: nowrap;
    }
    .ca-brand-title em {
        font-family: var(--ca-font-serif);
        font-style: italic;
        font-weight: 700;
        color: var(--ca-sky);
        margin-left: 2px;
    }
    .dark .ca-brand-title em { color: #38bdf8; }
    .ca-brand-sub {
        font-size: 10.5px;
        font-weight: 500;
        color: var(--ca-muted);
        letter-spacing: 0.02em;
        margin-top: 2px;
    }

    /* === Self-Contained Dashboard & Custom Views CSS (.ca-*) === */
    .ca-stack {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .ca-mono {
        font-family: var(--ca-font-mono);
        font-variant-numeric: tabular-nums;
    }
    .ca-hero {
        background:
            radial-gradient(ellipse 72% 76% at 88% 18%, rgba(56, 189, 248, 0.14), transparent 62%),
            radial-gradient(ellipse 85% 90% at 50% 50%, transparent 56%, rgba(2, 132, 199, 0.06) 100%),
            linear-gradient(135deg, var(--ca-surface) 0%, var(--ca-sky-tint) 100%);
        border: 1px solid var(--ca-sky-border);
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    @media (min-width: 768px) {
        .ca-hero {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
    }
    .ca-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: var(--ca-muted);
        margin-bottom: 6px;
    }
    .ca-pill-sky {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 6px;
        background: var(--ca-sky-soft);
        color: var(--ca-sky-dark);
        font-size: 12px;
        font-weight: 500;
    }
    .dark .ca-pill-sky { color: #7dd3fc; }
    .ca-hero-title {
        margin: 0;
        font-size: 24px;
        font-weight: 500;
        line-height: 1.2;
        color: var(--ca-ink);
    }
    .ca-hero-sub {
        margin: 6px 0 0;
        font-size: 14px;
        color: var(--ca-secondary);
    }
    .ca-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .ca-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 40px;
        padding: 0 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: background-color 140ms var(--ca-ease), border-color 140ms var(--ca-ease);
    }
    .ca-btn-primary {
        background: var(--ca-sky);
        color: #ffffff;
    }
    .ca-btn-primary:hover { background: var(--ca-sky-dark); }
    .ca-btn-secondary {
        background: var(--ca-surface);
        color: var(--ca-ink);
        border-color: var(--ca-border-strong);
    }
    .ca-btn-secondary:hover { background: var(--ca-sky-tint); }

    /* 4-column KPI grid */
    .ca-kpi-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }
    @media (min-width: 640px) {
        .ca-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (min-width: 1200px) {
        .ca-kpi-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }
    .ca-card {
        background: var(--ca-surface);
        border: 1.5px solid var(--ca-border-strong);
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.06);
        text-decoration: none;
        display: block;
    }
    .dark .ca-card { box-shadow: none; }
    .ca-card-highlight {
        border-color: var(--ca-sky-border);
    }
    .ca-card-link {
        transition: background-color 140ms var(--ca-ease), border-color 140ms var(--ca-ease);
    }
    .ca-card-link:hover {
        background: var(--ca-sky-tint);
        border-color: var(--ca-sky-border);
    }
    .ca-kpi-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 500;
        color: var(--ca-muted);
    }
    .ca-kpi-value {
        margin-top: 10px;
        font-family: var(--ca-font-mono);
        font-variant-numeric: tabular-nums;
        font-size: 24px;
        font-weight: 500;
        line-height: 1.2;
        color: var(--ca-ink);
    }
    .ca-kpi-foot {
        margin-top: 8px;
        font-size: 12px;
        color: var(--ca-muted);
    }

    /* Balanced Asymmetric 2/3 + 1/3 Main Grid */
    .ca-main-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
        align-items: stretch;
    }
    @media (min-width: 1024px) {
        .ca-main-grid { grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); }
    }
    .ca-main-grid > .ca-stack {
        height: 100%;
    }
    .ca-card-fill {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
    }
    .ca-section-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }
    .ca-section-title {
        margin: 0;
        font-size: 16px;
        font-weight: 500;
        color: var(--ca-ink);
    }
    .ca-section-sub {
        margin: 4px 0 0;
        font-size: 12px;
        color: var(--ca-muted);
    }
    .ca-link {
        font-size: 12px;
        font-weight: 500;
        color: var(--ca-sky-dark);
        text-decoration: none;
    }
    .dark .ca-link { color: #7dd3fc; }
    .ca-link:hover { text-decoration: underline; }

    /* 6-Month Bar Chart */
    /* 6-Month Responsive & Interactive Detail Bar Chart */
    .ca-legend {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        font-size: 12px;
        color: var(--ca-secondary);
    }
    .ca-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .ca-dot {
        width: 10px;
        height: 10px;
        border-radius: 3px;
        display: inline-block;
    }
    .ca-chart-inspector {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        padding: 12px 14px;
        border-radius: 12px;
        background: var(--ca-surface-alt);
        border: 1px solid var(--ca-sky-border);
        margin-bottom: 16px;
    }
    @media (min-width: 640px) {
        .ca-chart-inspector {
            grid-template-columns: 1.1fr repeat(3, minmax(0, 1fr));
            align-items: center;
        }
    }
    .ca-insp-label {
        font-size: 11px;
        color: var(--ca-muted);
    }
    .ca-insp-val {
        font-family: var(--ca-font-mono);
        font-variant-numeric: tabular-nums;
        font-size: 14px;
        font-weight: 600;
        color: var(--ca-ink);
        margin-top: 2px;
    }
    .ca-chart-frame {
        display: grid;
        grid-template-columns: 64px minmax(0, 1fr);
        gap: 8px;
        align-items: start;
        padding-top: 12px;
    }
    .ca-chart-yaxis {
        position: relative;
        height: 196px;
    }
    .ca-chart-ylabel {
        position: absolute;
        right: 0;
        transform: translateY(-50%);
        text-align: right;
        font-family: var(--ca-font-mono);
        font-size: 10.5px;
        line-height: 1;
        white-space: nowrap;
        color: var(--ca-muted);
    }
    .ca-chart-scroll {
        width: 100%;
        min-width: 0;
        overflow-x: auto;
        padding-top: 12px;
        margin-top: -12px;
        padding-bottom: 4px;
    }
    .ca-chart-stage {
        position: relative;
        min-width: 380px;
    }
    .ca-chart-ygrid {
        position: relative;
        height: 196px;
        border-bottom: 1px solid var(--ca-border-strong);
    }
    .ca-chart-yrow {
        position: absolute;
        left: 0;
        right: 0;
        border-top: 1px dashed var(--ca-hairline);
        pointer-events: none;
    }
    .ca-chart-cols {
        position: relative;
        z-index: 5;
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 8px;
        height: 100%;
        padding: 0 6px;
    }
    .ca-chart-col {
        position: relative;
        z-index: 5;
        appearance: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        height: 196px;
        border-radius: 10px 10px 0 0;
        padding: 6px 4px 0;
        margin: 0;
        cursor: pointer;
        border: 1px solid transparent;
        border-bottom: none;
        background: transparent;
        transition: background-color 160ms var(--ca-ease), border-color 160ms var(--ca-ease);
    }
    .ca-chart-col:hover,
    .ca-chart-col.is-active {
        background: var(--ca-sky-tint);
        border-color: var(--ca-sky-border);
    }
    .ca-chart-bars {
        display: flex;
        align-items: flex-end;
        justify-content: center;
        gap: 5px;
        height: 188px;
        width: 100%;
        pointer-events: none;
    }
    .ca-bar {
        width: clamp(14px, 2.2vw, 24px);
        border-radius: 6px 6px 0 0;
        transition: height 320ms var(--ca-ease), filter 160ms var(--ca-ease), transform 160ms var(--ca-ease);
    }
    .ca-chart-col.is-active .ca-bar {
        filter: saturate(1.12);
    }
    .ca-chart-xrow {
        position: relative;
        z-index: 5;
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 8px;
        padding: 6px 6px 0;
    }
    .ca-chart-label {
        appearance: none;
        border: 1px solid transparent;
        background: transparent;
        border-radius: 8px;
        padding: 4px 2px;
        cursor: pointer;
        font-family: var(--ca-font-mono);
        font-size: 11px;
        color: var(--ca-muted);
        text-align: center;
        transition: background-color 160ms var(--ca-ease), border-color 160ms var(--ca-ease), color 160ms var(--ca-ease), transform 320ms var(--ca-ease-spring);
    }
    .ca-chart-label:hover {
        background: var(--ca-sky-tint);
        color: var(--ca-sky-dark);
    }
    .ca-chart-label-active {
        background: var(--ca-sky-soft);
        border-color: var(--ca-sky-border);
        color: var(--ca-sky-dark);
        font-weight: 600;
    }
    .dark .ca-chart-label-active { color: #7dd3fc; }

    /* Multi-period Cash / Order Snapshots Grid */
    .ca-period-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
    @media (min-width: 768px) {
        .ca-period-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (min-width: 1200px) {
        .ca-period-grid { grid-template-columns: repeat(5, minmax(0, 1fr)); }
    }
    .ca-period-card {
        border: 1.5px solid var(--ca-hairline);
        border-radius: 12px;
        padding: 13px 14px;
        background: var(--ca-surface);
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.05);
    }
    .ca-period-card.is-accent {
        background: linear-gradient(135deg, var(--ca-surface) 0%, var(--ca-sky-tint) 100%);
        border-color: var(--ca-sky-border);
    }
    .ca-chart-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px 18px;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid var(--ca-hairline);
        font-size: 12px;
        color: var(--ca-secondary);
    }

    /* Admin Pipeline Quick Pills & 5-Stage Cards */
    .ca-stage-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
    @media (min-width: 640px) {
        .ca-stage-grid { grid-template-columns: repeat(5, minmax(0, 1fr)); }
    }
    .ca-stage-card {
        display: block;
        border: 1px solid var(--ca-hairline);
        border-radius: 10px;
        padding: 14px;
        background: var(--ca-surface-alt);
        text-decoration: none;
        transition: background-color 140ms var(--ca-ease), border-color 140ms var(--ca-ease);
    }
    .ca-stage-card:hover {
        background: var(--ca-sky-soft);
        border-color: var(--ca-sky-border);
    }
    .ca-stage-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }
    .ca-stage-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border-radius: 999px;
        background: var(--ca-surface-alt);
        border: 1px solid var(--ca-hairline);
        font-size: 12px;
        font-weight: 500;
        color: var(--ca-secondary);
        text-decoration: none;
        transition: background-color 150ms var(--ca-ease), border-color 150ms var(--ca-ease), color 150ms var(--ca-ease);
    }
    .ca-stage-pill:hover {
        background: var(--ca-sky-soft);
        border-color: var(--ca-sky-border);
        color: var(--ca-sky-dark);
    }
    .ca-list-row-link {
        text-decoration: none;
        border-radius: 8px;
        padding: 10px 8px;
        margin: 0 -8px;
        transition: background-color 140ms var(--ca-ease);
    }
    .ca-list-row-link:hover {
        background: var(--ca-sky-tint);
    }

    /* Progress Bars & Low Stock List */
    .ca-bar-track {
        height: 6px;
        width: 100%;
        border-radius: 999px;
        background: var(--ca-hairline);
        overflow: hidden;
        margin-top: 6px;
    }
    .ca-bar-fill {
        height: 100%;
        border-radius: 999px;
        background: var(--ca-sky);
    }
    .ca-list-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid var(--ca-hairline);
        font-size: 13px;
    }
    .ca-list-row:last-child { border-bottom: none; padding-bottom: 0; }
    .ca-badge-danger {
        display: inline-flex;
        padding: 3px 8px;
        border-radius: 6px;
        background: #fef2f2;
        color: #b91c1c;
        font-family: var(--ca-font-mono);
        font-size: 12px;
        font-weight: 500;
    }
    .dark .ca-badge-danger { background: rgba(239, 68, 68, 0.16); color: #fca5a5; }

    /* Recent Orders Table */
    .ca-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1.5px solid var(--ca-border-strong);
        border-radius: 12px;
        background: var(--ca-surface);
    }
    .ca-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }
    .ca-table th {
        padding: 11px 14px;
        font-size: 12px;
        font-weight: 600;
        color: var(--ca-secondary);
        background: var(--ca-surface-alt);
        border-bottom: 1.5px solid var(--ca-border-strong);
        border-right: 1px solid var(--ca-hairline);
        white-space: nowrap;
    }
    .ca-table td {
        padding: 12px 14px;
        border-bottom: 1.5px solid var(--ca-hairline);
        border-right: 1px solid rgba(15, 23, 42, 0.09);
        color: var(--ca-ink);
        vertical-align: middle;
    }
    .dark .ca-table td { border-right-color: rgba(148, 163, 184, 0.14); }
    .ca-table th:last-child,
    .ca-table td:last-child { border-right: none; }
    .ca-table tr:last-child td { border-bottom: none; }
    .ca-table tbody tr:hover { background: var(--ca-sky-tint); }
    .ca-right { text-align: right; }
    .ca-tag {
        display: inline-flex;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }
    .ca-tag-neutral { background: #f1f5f9; color: #475569; }
    .ca-tag-success { background: #ecfdf5; color: #047857; }
    .ca-tag-warn { background: #fffbeb; color: #b45309; }
    .dark .ca-tag-neutral { background: rgba(148, 163, 184, 0.16); color: #cbd5e1; }
    .dark .ca-tag-success { background: rgba(16, 185, 129, 0.16); color: #6ee7b7; }
    .dark .ca-tag-warn { background: rgba(245, 158, 11, 0.16); color: #fcd34d; }

    /* Settings Link Box & WA Modal */
    .ca-box {
        background: var(--ca-surface-alt);
        border: 1px solid var(--ca-hairline);
        border-radius: 10px;
        padding: 16px;
    }
    .ca-code {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 8px;
        background: var(--ca-sky-soft);
        color: var(--ca-sky-dark);
        font-family: var(--ca-font-mono);
        font-size: 12px;
        word-break: break-all;
    }
    .dark .ca-code { color: #7dd3fc; }
    .ca-textarea {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: 1px solid var(--ca-border-strong);
        background: var(--ca-surface);
        color: var(--ca-ink);
        font-size: 13px;
        line-height: 1.5;
        font-family: inherit;
    }

    /* === Global Light Sweep Effect (Filament Admin Controls, Custom Hero & Cards) === */
    .fi-btn,
    .fi-wi-stats-overview-stat,
    .fi-sidebar-item-button,
    .ca-hero,
    .ca-card,
    .ca-stage-card,
    .ca-stage-pill,
    .ca-btn {
        position: relative;
        overflow: hidden;
    }
    .fi-btn::after,
    .ca-btn::after,
    .fi-wi-stats-overview-stat::after,
    .ca-hero::after,
    .ca-card::after,
    .ca-stage-card::after,
    .ca-stage-pill::after {
        content: '';
        position: absolute;
        inset: 0;
        transform: translateX(-140%) skewX(-18deg);
        background: linear-gradient(108deg, transparent 20%, rgba(255, 255, 255, 0.62) 49%, rgba(224, 242, 254, 0.25) 58%, transparent 78%);
        pointer-events: none;
        transition: transform 620ms var(--ca-ease);
        z-index: 1;
    }
    .fi-wi-stats-overview-stat::after,
    .ca-hero::after,
    .ca-card::after,
    .ca-stage-card::after {
        background: linear-gradient(110deg, transparent 20%, rgba(255, 255, 255, 0.85) 46%, rgba(56, 189, 248, 0.22) 56%, transparent 78%);
    }
    .dark .fi-wi-stats-overview-stat::after,
    .dark .ca-hero::after,
    .dark .ca-card::after,
    .dark .ca-stage-card::after {
        background: linear-gradient(110deg, transparent 20%, rgba(125, 211, 252, 0.22) 48%, rgba(255, 255, 255, 0.14) 56%, transparent 78%);
    }
    .fi-btn:hover::after,
    .ca-btn:hover::after,
    .fi-wi-stats-overview-stat:hover::after,
    .ca-hero:hover::after,
    .ca-card:hover::after,
    .ca-stage-card:hover::after,
    .ca-stage-pill:hover::after {
        transform: translateX(145%) skewX(-18deg);
    }

    /* === Spring Physics (Elastic Bounce) & Morphing State Transitions === */
    .ca-btn,
    .ca-stage-pill,
    .ca-stage-card,
    .ca-card-link,
    .fi-btn,
    .fi-tabs-item,
    .fi-fo-toggle,
    .fi-fo-toggle > span,
    .fi-icon-btn {
        transition:
            transform 420ms var(--ca-ease-spring),
            background-color 180ms var(--ca-ease),
            border-color 180ms var(--ca-ease),
            box-shadow 260ms var(--ca-ease-spring),
            color 180ms var(--ca-ease);
    }
    .ca-btn:hover,
    .ca-stage-pill:hover,
    .fi-btn:hover {
        transform: translateY(-2px);
    }
    .ca-btn:active,
    .ca-stage-pill:active,
    .fi-btn:active,
    .ca-card-link:active,
    .ca-stage-card:active {
        transform: scale(0.95);
    }
    .ca-card-link:hover,
    .ca-stage-card:hover {
        transform: translateY(-3px);
    }
    .fi-sidebar-collapse-button svg,
    .fi-icon-btn svg {
        transition: transform 440ms var(--ca-ease-spring);
    }
    .fi-sidebar-collapse-button:hover svg,
    .fi-icon-btn:hover svg {
        transform: scale(1.12);
    }

    /* Morphing Icon Container (Copy <-> Check, Menu <-> Close) */
    .ca-morph-icon {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }
    .ca-morph-icon > svg {
        position: absolute;
        inset: 0;
        transition: transform 420ms var(--ca-ease-spring), opacity 220ms var(--ca-ease);
    }
    .ca-morph-icon .ca-icon-default {
        opacity: 1;
        transform: scale(1) rotate(0deg);
    }
    .ca-morph-icon .ca-icon-active {
        opacity: 0;
        transform: scale(0.35) rotate(-32deg);
    }
    .ca-morph-icon.is-active .ca-icon-default {
        opacity: 0;
        transform: scale(0.35) rotate(28deg);
    }
    .ca-morph-icon.is-active .ca-icon-active {
        opacity: 1;
        transform: scale(1.08) rotate(0deg);
    }

    /* Monthly Chart Popout History Modal */
    [x-cloak] { display: none !important; }
    .ca-popout-backdrop {
        position: fixed;
        inset: 0;
        width: 100vw;
        max-width: 100%;
        z-index: 60;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px;
        box-sizing: border-box;
        overflow: hidden;
        background: rgba(15, 23, 42, 0.48);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }
    .ca-popout-dialog {
        width: 100%;
        max-width: min(780px, calc(100vw - 24px));
        min-width: 0;
        box-sizing: border-box;
        max-height: min(86vh, 720px);
        display: flex;
        flex-direction: column;
        border-radius: 18px;
        background: var(--ca-surface);
        border: 1.5px solid var(--ca-border-strong);
        box-shadow: 0 28px 64px -16px rgba(15, 23, 42, 0.36);
        overflow: hidden;
        animation: caPopoutBounce 380ms var(--ca-ease-spring);
    }
    @keyframes caPopoutBounce {
        0%   { opacity: 0; transform: translateY(14px) scale(0.95); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    .ca-popout-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 18px 20px;
        background: linear-gradient(135deg, var(--ca-surface) 0%, var(--ca-sky-tint) 100%);
        border-bottom: 1.5px solid var(--ca-hairline);
    }
    .ca-popout-body {
        padding: 16px 20px 20px;
        overflow-y: auto;
        overscroll-behavior: contain;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .ca-popout-kpis {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    @media (min-width: 640px) {
        .ca-popout-kpis { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }
    .ca-popout-kpi {
        padding: 10px 12px;
        border-radius: 10px;
        background: var(--ca-surface-alt);
        border: 1px solid var(--ca-hairline);
    }
    .ca-popout-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 4px;
        border-radius: 11px;
        background: var(--ca-surface-alt);
        border: 1.5px solid var(--ca-hairline);
        align-self: flex-start;
    }
    .ca-popout-tab {
        appearance: none;
        border: 1px solid transparent;
        background: transparent;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--ca-secondary);
        cursor: pointer;
        transition: background-color 160ms var(--ca-ease), color 160ms var(--ca-ease), transform 320ms var(--ca-ease-spring);
    }
    .ca-popout-tab.is-active {
        background: var(--ca-sky-soft);
        border-color: var(--ca-sky-border);
        color: var(--ca-sky-dark);
    }
    .dark .ca-popout-tab.is-active { color: #7dd3fc; }
    .ca-popout-list {
        border: 1.5px solid var(--ca-hairline);
        border-radius: 12px;
        overflow: hidden;
        background: var(--ca-surface);
        max-width: 100%;
    }
    .ca-popout-item {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px 14px;
        padding: 11px 14px;
        border-bottom: 1.5px solid var(--ca-hairline);
        font-size: 12.5px;
        min-width: 0;
    }
    @media (max-width: 639px) {
        .ca-popout-head { padding: 14px 14px; }
        .ca-popout-body { padding: 14px 14px 16px; }
        .ca-popout-item { flex-direction: column; align-items: flex-start; }
    }
    .ca-popout-item:last-child { border-bottom: none; }

    /* === Responsive Polish for Filament Admin (HP & Tablet) === */
    .fi-body {
        overflow-x: clip;
    }
    .fi-main-ctn,
    .fi-main {
        min-width: 0;
        max-width: 100%;
    }
    .fi-ta-content {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .fi-tabs {
        overflow-x: auto;
        max-width: 100%;
        -webkit-overflow-scrolling: touch;
    }
    @media (max-width: 639px) {
        .fi-header:has(.fi-header-heading:not(:empty)) {
            padding: 14px 16px;
        }
        .ca-hero {
            padding: 16px;
        }
        .ca-actions {
            width: 100%;
        }
        .ca-actions > a {
            flex: 1 1 auto;
            justify-content: center;
        }
        .ca-kpi-grid {
            grid-template-columns: 1fr;
        }
        .ca-period-grid {
            grid-template-columns: 1fr;
        }
        .ca-stage-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .ca-card {
            padding: 16px;
        }
    }
    @media (min-width: 640px) and (max-width: 1023px) {
        .ca-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .ca-period-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .ca-stage-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .ca-main-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
