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
        --ca-bg: #f4f8fc;
        --ca-surface: #ffffff;
        --ca-ink: #0f172a;
        --ca-muted: #64748b;
        --ca-hairline: rgba(15, 23, 42, 0.08);
    }

    /* Airy light-blue studio canvas */
    .fi-body {
        background-color: var(--ca-bg);
        color: var(--ca-ink);
    }
    .dark .fi-body {
        background-color: #0b1220;
        color: #eef4fa;
    }

    /* Clean white sidebar with distinct sky-blue active bar */
    .fi-sidebar {
        background-color: var(--ca-surface);
        border-right: 1px solid var(--ca-hairline);
    }
    .dark .fi-sidebar {
        background-color: #0f172a;
        border-right: 1px solid rgba(226, 232, 240, 0.08);
    }
    .fi-topbar > nav {
        background-color: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid var(--ca-hairline);
        box-shadow: none;
    }
    .dark .fi-topbar > nav {
        background-color: rgba(15, 23, 42, 0.88);
        border-bottom: 1px solid rgba(226, 232, 240, 0.08);
    }
    .fi-main {
        max-width: 1440px;
    }
    .fi-sidebar-group-items {
        row-gap: 4px;
    }
    .fi-sidebar-item-button {
        min-height: 38px;
        border-radius: 10px;
        padding-left: 12px;
        padding-right: 12px;
        transition: background-color 140ms var(--ca-ease), color 140ms var(--ca-ease);
    }
    .fi-sidebar-item-active .fi-sidebar-item-button {
        background-color: var(--ca-sky-soft);
        color: var(--ca-sky-dark);
        box-shadow: inset 3px 0 0 var(--ca-sky);
    }
    .fi-sidebar-item-active .fi-sidebar-item-label,
    .fi-sidebar-item-active .fi-sidebar-item-icon {
        color: var(--ca-sky-dark) !important;
    }
    .dark .fi-sidebar-item-active .fi-sidebar-item-button {
        background-color: rgba(14, 165, 233, 0.16);
        box-shadow: inset 3px 0 0 #38bdf8;
    }
    .dark .fi-sidebar-item-active .fi-sidebar-item-label,
    .dark .fi-sidebar-item-active .fi-sidebar-item-icon {
        color: #7dd3fc !important;
    }

    /* Elevated crisp cards & tables */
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
        background-color: #111c30;
        border-color: rgba(148, 163, 184, 0.14);
        box-shadow: none;
    }

    /* Subtle sky-tinted table headers and hover rows */
    .fi-ta-header-cell {
        background-color: #f8fbff;
    }
    .dark .fi-ta-header-cell {
        background-color: #0f1a2d;
    }
    .fi-ta-row:hover {
        background-color: var(--ca-sky-tint);
    }
    .dark .fi-ta-row:hover {
        background-color: rgba(14, 165, 233, 0.08);
    }

    /* Tabs styled as clean segmented studio switcher */
    .fi-tabs {
        background-color: var(--ca-surface);
        border: 1px solid var(--ca-hairline);
        border-radius: 12px;
        padding: 4px;
        box-shadow: 0 1px 2px rgba(2, 132, 199, 0.04);
    }
    .dark .fi-tabs {
        background-color: #111c30;
        border-color: rgba(148, 163, 184, 0.14);
    }
    .fi-tabs-item-active {
        background-color: var(--ca-sky-soft) !important;
        border-radius: 8px;
    }
    .fi-tabs-item-active .fi-tabs-item-label {
        color: var(--ca-sky-dark) !important;
    }

    /* Calm headings & tabular figures */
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
        font-family: 'IBM Plex Mono', ui-monospace, monospace;
        font-weight: 500;
    }
    .fi-badge {
        border-radius: 6px;
        font-weight: 500;
    }
    .fi-btn {
        border-radius: 8px;
        font-weight: 500;
        transition: background-color 140ms var(--ca-ease), border-color 140ms var(--ca-ease), color 140ms var(--ca-ease), transform 140ms var(--ca-ease);
    }
    .fi-btn:active {
        transform: scale(0.98);
    }

    /* Login page airy sky backdrop */
    .fi-simple-layout {
        background: linear-gradient(180deg, #e0f2fe 0%, #f4f8fc 42%, #f4f8fc 100%);
    }
    .dark .fi-simple-layout {
        background: linear-gradient(180deg, #0c2238 0%, #0b1220 45%, #0b1220 100%);
    }
</style>
