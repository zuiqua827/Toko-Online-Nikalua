<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Nikalua</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
    :root {
        --adm-bg: #eaedf3;
        --adm-bg-deep: #dde3ee;
        --adm-shell: rgba(247, 249, 252, 0.88);
        --adm-surface: #ffffff;
        --adm-surface-soft: #f4f7fb;
        --adm-surface-strong: #eef3fb;
        --adm-border: rgba(148, 163, 184, 0.22);
        --adm-border-strong: rgba(148, 163, 184, 0.34);
        --adm-text: #152033;
        --adm-muted: #7c8aa5;
        --adm-accent: #3b73f0;
        --adm-accent-deep: #2256cd;
        --adm-accent-soft: #e9f0ff;
        --adm-accent-pale: #f4f8ff;
        --adm-success: #1f9d68;
        --adm-danger: #d6455f;
        --adm-warning: #d08a17;
        --adm-radius: 26px;
        --adm-radius-md: 22px;
        --adm-radius-sm: 18px;
        --adm-sidebar-width: 96px;
        --adm-aside-width: 344px;
        --adm-transition: 0.22s ease;
        --adm-shadow-sm: 0 16px 30px rgba(15, 23, 42, 0.06);
        --adm-shadow-md: 0 26px 60px rgba(15, 23, 42, 0.1);
        --adm-font-body: 'Manrope', sans-serif;
        --adm-font-heading: 'Outfit', sans-serif;
    }

    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }

    html,
    body {
        min-height: 100%;
    }

    body {
        margin: 0;
        font-family: var(--adm-font-body);
        color: var(--adm-text);
        background:
            radial-gradient(circle at top left, rgba(255, 255, 255, 0.95), transparent 20%),
            linear-gradient(180deg, #f3f5f8 0%, var(--adm-bg) 48%, var(--adm-bg-deep) 100%);
        -webkit-font-smoothing: antialiased;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        margin-top: 0;
        font-family: var(--adm-font-heading);
        color: var(--adm-text);
        letter-spacing: -0.03em;
    }

    .adm-icon {
        width: 1.1rem;
        height: 1.1rem;
        flex-shrink: 0;
    }

    .adm-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.36);
        opacity: 0;
        visibility: hidden;
        transition: var(--adm-transition);
        z-index: 1030;
    }

    .adm-overlay.show {
        opacity: 1;
        visibility: visible;
    }

    .adm-app {
        min-height: calc(100vh - 48px);
        margin: 24px;
        display: grid;
        grid-template-columns: var(--adm-sidebar-width) minmax(0, 1fr);
        background: var(--adm-shell);
        border: 1px solid rgba(255, 255, 255, 0.76);
        border-radius: 34px;
        box-shadow: 0 34px 90px rgba(15, 23, 42, 0.12);
        overflow: hidden;
        backdrop-filter: blur(20px);
    }

    .adm-sidebar {
        position: relative;
        padding: 18px 12px;
        background: rgba(255, 255, 255, 0.98);
        border-right: 1px solid var(--adm-border);
        display: flex;
        flex-direction: column;
        gap: 20px;
        z-index: 1040;
    }

    .adm-brand {
        display: flex;
        justify-content: center;
        align-items: center;
        text-decoration: none;
        color: inherit;
    }

    .adm-brand__logo {
        width: 54px;
        height: 54px;
        border-radius: 18px;
        background: linear-gradient(145deg, #4b85ff 0%, var(--adm-accent-deep) 100%);
        box-shadow: 0 18px 30px rgba(59, 115, 240, 0.28);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
        overflow: hidden;
        flex-shrink: 0;
    }

    .adm-brand__logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        filter: brightness(0) invert(1);
    }

    .adm-brand__copy {
        display: none;
        flex-direction: column;
        gap: 3px;
    }

    .adm-brand__copy strong {
        font-size: 1rem;
        line-height: 1.1;
    }

    .adm-brand__copy span {
        color: var(--adm-muted);
        font-size: 0.78rem;
        line-height: 1.4;
    }

    .adm-nav {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .adm-nav-link {
        position: relative;
        width: 100%;
        min-height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 14px;
        border-radius: 20px;
        border: 1px solid transparent;
        background: transparent;
        color: var(--adm-muted);
        text-decoration: none;
        font-weight: 800;
        transition: var(--adm-transition);
    }

    .adm-nav-link .adm-icon {
        width: 1.2rem;
        height: 1.2rem;
    }

    .adm-nav-link span {
        position: absolute;
        left: calc(100% + 18px);
        top: 50%;
        transform: translateY(-50%) translateX(-6px);
        opacity: 0;
        pointer-events: none;
        padding: 10px 13px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.98);
        border: 1px solid var(--adm-border);
        box-shadow: var(--adm-shadow-sm);
        color: var(--adm-text);
        white-space: nowrap;
        transition: var(--adm-transition);
        z-index: 2;
    }

    .adm-nav-link:hover,
    .adm-nav-link:focus-visible {
        color: var(--adm-accent);
        background: var(--adm-accent-soft);
        border-color: rgba(59, 115, 240, 0.12);
    }

    .adm-nav-link:hover span,
    .adm-nav-link:focus-visible span {
        opacity: 1;
        transform: translateY(-50%) translateX(0);
    }

    .adm-nav-link.active {
        color: #fff;
        background: linear-gradient(145deg, #4b85ff 0%, var(--adm-accent-deep) 100%);
        box-shadow: 0 18px 30px rgba(59, 115, 240, 0.24);
    }

    .adm-nav-link.active span {
        display: none;
    }

    .adm-nav-link--secondary {
        background: var(--adm-surface-soft);
        border-color: var(--adm-border);
        color: var(--adm-text);
    }

    .adm-nav-link--disabled,
    .adm-nav-link--disabled:hover {
        opacity: 0.48;
        background: transparent;
        border-color: transparent;
        color: var(--adm-muted);
        cursor: not-allowed;
        box-shadow: none;
    }

    .adm-sidebar__footer {
        margin-top: auto;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .adm-sidebar__support {
        display: grid;
        place-items: center;
        gap: 2px;
        min-height: 60px;
        padding: 12px 10px;
        border-radius: 22px;
        background: linear-gradient(180deg, #f4f7fd 0%, #edf3ff 100%);
        border: 1px solid rgba(59, 115, 240, 0.1);
        text-align: center;
    }

    .adm-sidebar__support span {
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--adm-accent);
    }

    .adm-sidebar__support strong {
        font-size: 0.8rem;
        line-height: 1.2;
    }

    .adm-page {
        min-width: 0;
        display: flex;
        flex-direction: column;
    }

    .adm-topbar {
        position: sticky;
        top: 0;
        z-index: 1020;
        padding: 20px 24px 0;
        background: linear-gradient(180deg, rgba(247, 249, 252, 0.96) 0%, rgba(247, 249, 252, 0.74) 100%);
        backdrop-filter: blur(14px);
    }

    .adm-topbar__inner {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 20px 24px;
        border-radius: 28px;
        background: rgba(255, 255, 255, 0.84);
        border: 1px solid rgba(255, 255, 255, 0.96);
        box-shadow: var(--adm-shadow-sm);
    }

    .adm-topbar__left,
    .adm-topbar__right {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
    }

    .adm-topbar__left {
        flex: 1;
    }

    .adm-mobile-toggle {
        display: none;
        width: 46px;
        height: 46px;
        border: none;
        border-radius: 16px;
        background: linear-gradient(145deg, #4b85ff 0%, var(--adm-accent-deep) 100%);
        color: #fff;
        box-shadow: 0 18px 30px rgba(59, 115, 240, 0.22);
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .adm-page-heading {
        min-width: 0;
    }

    .adm-page-heading__kicker {
        display: inline-block;
        margin-bottom: 6px;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: var(--adm-accent);
    }

    .adm-page-heading h1 {
        margin: 0;
        font-size: clamp(1.55rem, 2vw, 2.1rem);
    }

    .adm-page-heading p {
        margin: 6px 0 0;
        max-width: 56rem;
        color: var(--adm-muted);
        line-height: 1.7;
        font-size: 0.9rem;
    }

    .adm-toolbar-slot {
        min-width: 0;
        display: flex;
        justify-content: flex-end;
        flex: 1;
    }

    .adm-toolbar-slot:empty {
        display: none;
    }

    .adm-toolbar-slot > * {
        max-width: 100%;
    }

    .adm-topbar-tools {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .adm-topbar-flag,
    .adm-icon-btn {
        height: 44px;
        border-radius: 16px;
        border: 1px solid var(--adm-border);
        background: var(--adm-surface);
        box-shadow: var(--adm-shadow-sm);
    }

    .adm-topbar-flag {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 14px;
        font-size: 0.8rem;
        font-weight: 800;
        color: var(--adm-text);
    }

    .adm-topbar-flag::before {
        content: '';
        width: 16px;
        height: 16px;
        border-radius: 999px;
        background: linear-gradient(180deg, #ef4444 0 50%, #ffffff 50% 100%);
        box-shadow: inset 0 0 0 1px rgba(148, 163, 184, 0.24);
    }

    .adm-icon-btn {
        width: 44px;
        color: var(--adm-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        transition: var(--adm-transition);
    }

    .adm-icon-btn:hover {
        color: var(--adm-accent);
        background: var(--adm-accent-soft);
    }

    .adm-user-chip {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 14px 8px 8px;
        border-radius: 22px;
        background: var(--adm-surface);
        border: 1px solid var(--adm-border);
        box-shadow: var(--adm-shadow-sm);
        flex-shrink: 0;
    }

    .adm-user-chip__avatar {
        width: 46px;
        height: 46px;
        border-radius: 16px;
        background: linear-gradient(145deg, #dfe8ff 0%, #f1f5ff 100%);
        color: var(--adm-accent-deep);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-family: var(--adm-font-heading);
        font-size: 1rem;
        font-weight: 800;
        flex-shrink: 0;
    }

    .adm-user-chip strong {
        display: block;
        font-size: 0.92rem;
        line-height: 1.2;
    }

    .adm-user-chip span {
        display: block;
        margin-top: 2px;
        color: var(--adm-muted);
        font-size: 0.78rem;
        line-height: 1.35;
    }

    .adm-content {
        flex: 1;
    }

    .adm-content__inner {
        padding: 20px 24px 28px;
    }

    .adm-content-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 22px;
        align-items: start;
    }

    .adm-content-layout--aside {
        grid-template-columns: minmax(0, 1fr) var(--adm-aside-width);
    }

    .adm-main-column,
    .adm-side-column {
        min-width: 0;
    }

    .adm-side-column {
        display: grid;
        gap: 22px;
        align-content: start;
        position: sticky;
        top: 132px;
    }

    .adm-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
        padding: 15px 18px;
        border-radius: 20px;
        border: 1px solid transparent;
        box-shadow: var(--adm-shadow-sm);
    }

    .adm-alert-success {
        background: #eefbf4;
        border-color: rgba(31, 157, 104, 0.16);
        color: #19724d;
    }

    .adm-alert-danger {
        background: #fff2f4;
        border-color: rgba(214, 69, 95, 0.16);
        color: #b42948;
    }

    .adm-card,
    .adm-panel {
        border-radius: var(--adm-radius);
        border: 1px solid rgba(255, 255, 255, 0.96);
        background: var(--adm-surface);
        box-shadow: var(--adm-shadow-sm);
        overflow: hidden;
    }

    .adm-card-header,
    .adm-panel__header {
        padding: 22px 24px 18px;
        border-bottom: 1px solid var(--adm-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .adm-card-title,
    .adm-panel__title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
    }

    .adm-card-body,
    .adm-panel__body {
        padding: 24px;
    }

    .adm-chip-row {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .adm-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 46px;
        padding: 10px 16px;
        border-radius: 16px;
        border: 1px solid var(--adm-border);
        background: var(--adm-surface-soft);
        color: var(--adm-text);
        text-decoration: none;
        font-size: 0.86rem;
        font-weight: 800;
        transition: var(--adm-transition);
    }

    .adm-chip i,
    .adm-chip .adm-icon {
        width: 1rem;
        height: 1rem;
        font-size: 1rem;
    }

    .adm-chip:hover,
    .adm-chip.active {
        color: var(--adm-accent);
        background: var(--adm-accent-soft);
        border-color: rgba(59, 115, 240, 0.12);
    }

    .adm-search {
        position: relative;
        width: min(100%, 420px);
    }

    .adm-search input {
        width: 100%;
        min-height: 50px;
        padding: 12px 16px 12px 46px;
        border-radius: 18px;
        border: 1px solid var(--adm-border);
        background: var(--adm-surface);
        color: var(--adm-text);
        box-shadow: var(--adm-shadow-sm);
        transition: var(--adm-transition);
    }

    .adm-search input::placeholder {
        color: #97a3b6;
    }

    .adm-search input:focus {
        outline: none;
        border-color: rgba(59, 115, 240, 0.28);
        box-shadow:
            var(--adm-shadow-sm),
            0 0 0 4px rgba(59, 115, 240, 0.1);
    }

    .adm-search i,
    .adm-search .adm-icon {
        position: absolute;
        left: 17px;
        top: 50%;
        transform: translateY(-50%);
        color: #97a3b6;
        pointer-events: none;
    }

    .btn-adm {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 10px 16px;
        border-radius: 16px;
        border: 1px solid transparent;
        text-decoration: none;
        font-size: 0.86rem;
        font-weight: 800;
        transition: var(--adm-transition);
        cursor: pointer;
    }

    .btn-adm i,
    .btn-adm .adm-icon {
        width: 1rem;
        height: 1rem;
        font-size: 1rem;
    }

    .btn-adm-primary {
        color: #fff;
        background: linear-gradient(145deg, #4b85ff 0%, var(--adm-accent-deep) 100%);
        box-shadow: 0 18px 30px rgba(59, 115, 240, 0.22);
    }

    .btn-adm-primary:hover {
        color: #fff;
        filter: brightness(0.97);
    }

    .btn-adm-ghost {
        background: var(--adm-surface);
        border-color: var(--adm-border);
        color: var(--adm-text);
        box-shadow: var(--adm-shadow-sm);
    }

    .btn-adm-ghost:hover {
        color: var(--adm-accent);
        border-color: rgba(59, 115, 240, 0.14);
        background: var(--adm-accent-pale);
    }

    .btn-adm-success {
        background: #eefbf4;
        border-color: rgba(31, 157, 104, 0.16);
        color: var(--adm-success);
    }

    .btn-adm-danger {
        background: #fff2f4;
        border-color: rgba(214, 69, 95, 0.16);
        color: var(--adm-danger);
    }

    .form-label {
        margin-bottom: 8px;
        font-size: 0.82rem;
        font-weight: 800;
        color: var(--adm-text);
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .form-control,
    .form-select,
    textarea.form-control {
        min-height: 50px;
        border-radius: 18px;
        border: 1px solid var(--adm-border);
        padding: 12px 15px;
        background: var(--adm-surface);
        color: var(--adm-text);
        box-shadow: none;
    }

    textarea.form-control {
        min-height: 140px;
    }

    .form-control::placeholder {
        color: #97a3b6;
    }

    .form-control:focus,
    .form-select:focus,
    textarea.form-control:focus {
        border-color: rgba(59, 115, 240, 0.28);
        box-shadow: 0 0 0 4px rgba(59, 115, 240, 0.1);
    }

    .form-text {
        color: var(--adm-muted);
        font-size: 0.8rem;
    }

    .invalid-feedback {
        display: block;
        margin-top: 8px;
        color: var(--adm-danger);
        font-size: 0.8rem;
        font-weight: 700;
    }

    .adm-table-wrap,
    .table-responsive {
        overflow-x: auto;
    }

    .adm-table {
        width: 100%;
        min-width: 680px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .adm-table th {
        padding: 14px 18px;
        background: var(--adm-surface-soft);
        border-bottom: 1px solid var(--adm-border);
        color: var(--adm-muted);
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .adm-table td {
        padding: 16px 18px;
        border-bottom: 1px solid rgba(148, 163, 184, 0.14);
        vertical-align: middle;
        font-size: 0.92rem;
    }

    .adm-table tbody tr:last-child td {
        border-bottom: none;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .status-pending { background: #fff6e5; color: var(--adm-warning); }
    .status-confirmed { background: #eaf0ff; color: var(--adm-accent-deep); }
    .status-processing { background: #eef2ff; color: #5a3dc8; }
    .status-shipped { background: #e7f8f6; color: #0f8b7f; }
    .status-delivered,
    .status-verified { background: #eefbf4; color: var(--adm-success); }
    .status-cancelled,
    .status-failed { background: #fff2f4; color: var(--adm-danger); }
    .status-unpaid { background: #eef2f7; color: #66758b; }

    .pagination {
        margin-bottom: 0;
    }

    @media (max-width: 1199.98px) {
        .adm-content-layout--aside {
            grid-template-columns: 1fr;
        }

        .adm-side-column {
            position: static;
        }
    }

    @media (max-width: 991.98px) {
        body.sidebar-open {
            overflow: hidden;
        }

        .adm-app {
            min-height: calc(100vh - 20px);
            margin: 10px;
            grid-template-columns: 1fr;
            border-radius: 28px;
        }

        .adm-sidebar {
            position: fixed;
            top: 16px;
            bottom: 16px;
            left: 16px;
            width: 284px;
            border-radius: 28px;
            box-shadow: var(--adm-shadow-md);
            transform: translateX(-120%);
            transition: transform var(--adm-transition);
        }

        .adm-sidebar.open {
            transform: translateX(0);
        }

        .adm-brand {
            justify-content: flex-start;
            gap: 14px;
        }

        .adm-brand__copy {
            display: flex;
        }

        .adm-nav-link {
            justify-content: flex-start;
            padding-inline: 16px;
        }

        .adm-nav-link span {
            position: static;
            opacity: 1;
            transform: none;
            padding: 0;
            background: transparent;
            border: none;
            box-shadow: none;
            pointer-events: auto;
        }

        .adm-page {
            min-width: 0;
        }

        .adm-mobile-toggle {
            display: inline-flex;
        }

        .adm-topbar {
            padding: 14px 14px 0;
        }

        .adm-topbar__inner {
            padding: 18px;
            align-items: stretch;
            flex-direction: column;
        }

        .adm-topbar__left,
        .adm-topbar__right {
            width: 100%;
            flex-wrap: wrap;
        }

        .adm-toolbar-slot {
            width: 100%;
            justify-content: flex-start;
            order: 3;
            flex-basis: 100%;
        }

        .adm-content__inner {
            padding: 16px 14px 20px;
        }

        .adm-user-chip {
            margin-left: auto;
        }
    }

    @media (max-width: 575.98px) {
        .adm-topbar-tools {
            order: 2;
        }

        .adm-toolbar-slot,
        .adm-toolbar-slot > *,
        .adm-search,
        .btn-adm,
        .adm-user-chip {
            width: 100%;
        }

        .adm-topbar-flag,
        .adm-icon-btn {
            box-shadow: none;
        }

        .adm-card-header,
        .adm-panel__header,
        .adm-card-body,
        .adm-panel__body {
            padding-left: 18px;
            padding-right: 18px;
        }
    }
    </style>
    @stack('styles')
</head>
<body>
<div class="adm-overlay" id="adminOverlay"></div>

<div class="adm-app">
    <aside class="adm-sidebar" id="adminSidebar">
        <a href="{{ route('admin.dashboard') }}" class="adm-brand" aria-label="Dashboard admin">
            <span class="adm-brand__logo">
                <img src="{{ asset('assets/landing/Group%201.png') }}" alt="Nikalua">
            </span>
            <span class="adm-brand__copy">
                <strong>Nikalua Admin</strong>
                <span>Control workspace</span>
            </span>
        </a>

        <nav class="adm-nav">
            <a href="{{ route('admin.dashboard') }}" class="adm-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" aria-label="Dashboard" title="Dashboard">
                <x-admin.icon name="home" />
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="adm-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" aria-label="Products" title="Products">
                <x-admin.icon name="cube" />
                <span>Products</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="adm-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" aria-label="Orders" title="Orders">
                <x-admin.icon name="shopping-cart" />
                <span>Orders</span>
            </a>
            <a href="{{ route('admin.payments.index') }}" class="adm-nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" aria-label="Payments" title="Payments">
                <x-admin.icon name="credit-card" />
                <span>Payments</span>
            </a>
            <button type="button" class="adm-nav-link adm-nav-link--disabled" disabled aria-label="Users" title="Users">
                <x-admin.icon name="user" />
                <span>Users</span>
            </button>
        </nav>

        <div class="adm-sidebar__footer">
            <a href="{{ route('home') }}" target="_blank" class="adm-nav-link adm-nav-link--secondary" aria-label="Lihat Store" title="Lihat Store">
                <x-admin.icon name="storefront" />
                <span>Lihat Store</span>
            </a>

            <div class="adm-sidebar__support">
                <span>Shift</span>
                <strong>Admin Ready</strong>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="adm-nav-link w-100" aria-label="Logout" title="Logout">
                    <x-admin.icon name="arrow-right-on-rectangle" />
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="adm-page">
        <header class="adm-topbar">
            <div class="adm-topbar__inner">
                <div class="adm-topbar__left">
                    <button type="button" class="adm-mobile-toggle" id="adminSidebarToggle" aria-label="Toggle navigation">
                        <x-admin.icon name="bars-3" />
                    </button>

                    <div class="adm-page-heading">
                        <span class="adm-page-heading__kicker">@yield('page-kicker', 'Nikalua Admin')</span>
                        <h1>@yield('page-title', 'Dashboard')</h1>
                        <p>@yield('page-subtitle', 'Kelola operasional Nikalua dari panel admin yang lebih bersih, cepat, dan fokus ke aktivitas harian.')</p>
                    </div>
                </div>

                <div class="adm-topbar__right">
                    <div class="adm-toolbar-slot">@yield('page-toolbar')</div>

                    <div class="adm-topbar-tools">
                        <span class="adm-topbar-flag">ID</span>
                        <button type="button" class="adm-icon-btn" aria-label="Notifikasi">
                            <i class="bi bi-bell"></i>
                        </button>
                    </div>

                    <div class="adm-user-chip">
                        <span class="adm-user-chip__avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <div>
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>Admin shift aktif</span>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="adm-content">
            <div class="adm-content__inner">
                @foreach(['success' => 'success', 'error' => 'danger'] as $type => $cls)
                    @if(session($type))
                        <div class="adm-alert adm-alert-{{ $cls }}">
                            <x-admin.icon name="{{ $cls === 'success' ? 'check-circle' : 'x-circle' }}" />
                            <span>{{ session($type) }}</span>
                        </div>
                    @endif
                @endforeach

                <div class="adm-content-layout {{ View::hasSection('admin-sidebar') ? 'adm-content-layout--aside' : '' }}">
                    <div class="adm-main-column">
                        @yield('content')
                    </div>

                    @hasSection('admin-sidebar')
                        <aside class="adm-side-column">
                            @yield('admin-sidebar')
                        </aside>
                    @endif
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const adminSidebar = document.getElementById('adminSidebar');
const adminOverlay = document.getElementById('adminOverlay');
const adminSidebarToggle = document.getElementById('adminSidebarToggle');

function closeAdminSidebar() {
    adminSidebar?.classList.remove('open');
    adminOverlay?.classList.remove('show');
    document.body.classList.remove('sidebar-open');
}

adminSidebarToggle?.addEventListener('click', () => {
    adminSidebar?.classList.toggle('open');
    adminOverlay?.classList.toggle('show');
    document.body.classList.toggle('sidebar-open');
});

adminOverlay?.addEventListener('click', closeAdminSidebar);

window.addEventListener('resize', () => {
    if (window.innerWidth > 991) {
        closeAdminSidebar();
    }
});
</script>
@stack('scripts')
</body>
</html>
