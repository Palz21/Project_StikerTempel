<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
    :root {
        --ca-ease: cubic-bezier(0.22, 1, 0.36, 1);
    }

    /* Warm light surfaces & quiet hairlines */
    .fi-body {
        background-color: #f7f4ee;
        color: #1f1b16;
    }
    .dark .fi-body {
        background-color: #161513;
        color: #efe9de;
    }

    /* Sidebar rhythm: deepest warm neutral surface, 36px nav rows, 4px gap */
    .fi-sidebar {
        background-color: #fdfbf7;
        border-right: 1px solid rgba(31, 27, 22, 0.08);
    }
    .dark .fi-sidebar {
        background-color: #12110f;
        border-right: 1px solid rgba(239, 233, 222, 0.08);
    }
    .fi-topbar > nav {
        background-color: #fdfbf7;
        border-bottom: 1px solid rgba(31, 27, 22, 0.08);
        box-shadow: none;
    }
    .dark .fi-topbar > nav {
        background-color: #12110f;
        border-bottom: 1px solid rgba(239, 233, 222, 0.08);
    }
    .fi-sidebar-nav-groups {
        row-gap: 20px;
    }
    .fi-sidebar-group-items {
        row-gap: 4px;
    }
    .fi-sidebar-item-button {
        min-height: 36px;
        border-radius: 8px;
        transition: background-color 140ms var(--ca-ease), color 140ms var(--ca-ease);
    }
    .dark .fi-sidebar-item-active .fi-sidebar-item-button {
        background-color: #262421;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
    }

    /* Cards, tables & sections: warm surfaces with crisp hairlines */
    .fi-section,
    .fi-ta-ctn,
    .fi-wi-stats-overview-stat,
    .fi-simple-main {
        border-radius: 14px;
        border: 1px solid rgba(31, 27, 22, 0.08);
        box-shadow: 0 1px 2px rgba(31, 27, 22, 0.04);
    }
    .fi-section,
    .fi-ta-ctn,
    .fi-wi-stats-overview-stat,
    .fi-simple-main {
        background-color: #fdfbf7;
    }
    .dark .fi-section,
    .dark .fi-ta-ctn,
    .dark .fi-wi-stats-overview-stat,
    .dark .fi-simple-main {
        background-color: #1c1a18;
        border-color: rgba(239, 233, 222, 0.08);
        box-shadow: none;
    }

    /* Calm headings: weight 500, no heavy 700-900 shouting */
    .fi-header-heading,
    .fi-simple-header-heading {
        font-weight: 500;
        letter-spacing: -0.01em;
    }
    .fi-section-header-heading {
        font-weight: 500;
    }

    /* Tabular numbers for Rupiah figures, quantities, and stats */
    .fi-wi-stats-overview-stat-value,
    .fi-ta-text-item-label {
        font-variant-numeric: tabular-nums;
    }
    .fi-wi-stats-overview-stat-value {
        font-family: 'IBM Plex Mono', ui-monospace, SFMono-Regular, monospace;
        font-weight: 500;
    }

    /* Badges: refined 6px radius instead of oversized pills */
    .fi-badge {
        border-radius: 6px;
        font-weight: 500;
    }

    /* Controls & buttons: nested 8px radius & tactile press */
    .fi-btn {
        border-radius: 8px;
        font-weight: 500;
        transition: background-color 140ms var(--ca-ease), border-color 140ms var(--ca-ease), color 140ms var(--ca-ease), transform 140ms var(--ca-ease);
    }
    .fi-btn:active {
        transform: scale(0.98);
    }
</style>
