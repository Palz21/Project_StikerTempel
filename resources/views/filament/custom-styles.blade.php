<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
    :root {
        --ca-ease: cubic-bezier(0.22, 1, 0.36, 1);
        --ca-sky: #0284c7;
        --ca-sky-dark: #0369a1;
        --ca-sky-soft: #e0f2fe;
        --ca-sky-tint: #f0f9ff;
        --ca-sky-border: rgba(2, 132, 199, 0.22);
        --ca-bg: #f4f8fc;
        --ca-surface: #ffffff;
        --ca-surface-alt: #f8fbff;
        --ca-ink: #0f172a;
        --ca-secondary: #475569;
        --ca-muted: #64748b;
        --ca-hairline: rgba(15, 23, 42, 0.08);
        --ca-border-strong: rgba(15, 23, 42, 0.14);
        --ca-font-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    }

    .dark {
        --ca-bg: #0b1220;
        --ca-surface: #111c30;
        --ca-surface-alt: #0f1a2d;
        --ca-ink: #f1f5f9;
        --ca-secondary: #cbd5e1;
        --ca-muted: #94a3b8;
        --ca-sky-soft: rgba(14, 165, 233, 0.18);
        --ca-sky-tint: rgba(14, 165, 233, 0.09);
        --ca-sky-border: rgba(56, 189, 248, 0.28);
        --ca-hairline: rgba(148, 163, 184, 0.14);
        --ca-border-strong: rgba(148, 163, 184, 0.24);
    }

    /* === Filament Core Chrome Polish === */
    .fi-body {
        background-color: var(--ca-bg);
        color: var(--ca-ink);
    }
    .fi-sidebar {
        background-color: var(--ca-surface);
        border-right: 1px solid var(--ca-hairline);
    }
    .fi-topbar > nav {
        background-color: var(--ca-surface);
        border-bottom: 1px solid var(--ca-hairline);
        box-shadow: none;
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
        background-color: var(--ca-surface);
        border-radius: 14px;
        border: 1px solid var(--ca-hairline);
        box-shadow: 0 1px 3px rgba(2, 132, 199, 0.05);
    }
    .dark .fi-section,
    .dark .fi-ta-ctn,
    .dark .fi-wi-stats-overview-stat,
    .dark .fi-simple-main {
        box-shadow: none;
    }
    .fi-ta-header-cell {
        background-color: var(--ca-surface-alt);
    }
    .fi-ta-row:hover {
        background-color: var(--ca-sky-tint);
    }
    .fi-tabs {
        background-color: var(--ca-surface);
        border: 1px solid var(--ca-hairline);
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
    .fi-header-heading,
    .fi-simple-header-heading,
    .fi-section-header-heading {
        font-weight: 500;
        letter-spacing: -0.01em;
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
        background: linear-gradient(180deg, #e0f2fe 0%, #f4f8fc 44%, #f4f8fc 100%);
    }
    .dark .fi-simple-layout {
        background: linear-gradient(180deg, #0c2238 0%, #0b1220 45%, #0b1220 100%);
    }

    /* === Brand Logo === */
    .ca-brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    .ca-brand-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: var(--ca-sky-soft);
        color: var(--ca-sky);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ca-brand-text {
        display: flex;
        flex-direction: column;
        line-height: 1.1;
    }
    .ca-brand-title {
        font-size: 15px;
        font-weight: 600;
        color: var(--ca-ink);
    }
    .ca-brand-sub {
        font-size: 11px;
        color: var(--ca-muted);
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
        background: linear-gradient(135deg, var(--ca-surface) 0%, var(--ca-sky-tint) 100%);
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
        border: 1px solid var(--ca-hairline);
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(2, 132, 199, 0.05);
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

    /* Asymmetric 2/3 + 1/3 Main Grid */
    .ca-main-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
        align-items: start;
    }
    @media (min-width: 1024px) {
        .ca-main-grid { grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); }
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
    .ca-legend {
        display: flex;
        align-items: center;
        gap: 16px;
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
    .ca-chart-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 12px;
        align-items: end;
        height: 230px;
        padding-top: 12px;
        border-bottom: 1px solid var(--ca-hairline);
        padding-bottom: 12px;
    }
    .ca-chart-col {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        height: 100%;
        gap: 8px;
    }
    .ca-chart-bars {
        display: flex;
        align-items: flex-end;
        justify-content: center;
        gap: 6px;
        height: 175px;
        width: 100%;
    }
    .ca-bar {
        width: 18px;
        border-radius: 5px 5px 0 0;
        transition: opacity 140ms var(--ca-ease);
    }
    @media (min-width: 640px) {
        .ca-bar { width: 24px; }
    }
    .ca-chart-label {
        font-family: var(--ca-font-mono);
        font-size: 11px;
        color: var(--ca-muted);
        text-align: center;
    }
    .ca-chart-label-active {
        color: var(--ca-sky-dark);
        font-weight: 500;
    }
    .dark .ca-chart-label-active { color: #7dd3fc; }

    /* Admin 5-Stage Pipeline Cards */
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
    }
    .ca-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }
    .ca-table th {
        padding: 10px 12px;
        font-size: 12px;
        font-weight: 500;
        color: var(--ca-muted);
        background: var(--ca-surface-alt);
        border-bottom: 1px solid var(--ca-hairline);
        white-space: nowrap;
    }
    .ca-table td {
        padding: 12px;
        border-bottom: 1px solid var(--ca-hairline);
        color: var(--ca-ink);
        vertical-align: middle;
    }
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
    .ca-btn {
        position: relative;
        overflow: hidden;
    }
    .fi-btn::after,
    .ca-btn::after,
    .fi-wi-stats-overview-stat::after,
    .ca-hero::after,
    .ca-card::after,
    .ca-stage-card::after {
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
    .ca-stage-card:hover::after {
        transform: translateX(145%) skewX(-18deg);
    }
</style>
