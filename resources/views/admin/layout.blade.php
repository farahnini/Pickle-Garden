<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — Pickle Garden')</title>
    <link rel="icon" href="{{ asset('assets/logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Same palette as the public site: dark green, gold and ivory.
           The old variable names are kept because the admin views use them in inline styles. */
        :root {
            --green-950: #07140d;
            --green-900: #0b1f14;
            --green-800: #12301f;
            --gold: #c49a45;
            --gold-light: #d8b26a;
            --gold-tint: rgba(196, 154, 69, 0.12);
            --ink: #14201a;
            --ink-soft: #5d6a5f;
            --cream: #f6f2e8;
            --cream-deep: #ece4d2;
            --terracotta: #a8822f;
            --terracotta-dark: #8a6a24;
            --bg-body: #f4efe3;
            --card-bg: #ffffff;
            --border-light: rgba(20, 32, 26, 0.09);
            --radius-lg: 14px;
            --radius-md: 10px;
            --radius-sm: 6px;
            --radius-pill: 10px;
            --font-display: "Fraunces", Georgia, serif;
            --font-body: "Outfit", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --shadow-sm: 0 1px 2px rgba(7, 20, 13, 0.04), 0 2px 8px rgba(7, 20, 13, 0.04);
            --shadow-md: 0 8px 24px rgba(7, 20, 13, 0.07);
            --shadow-lg: 0 20px 48px rgba(7, 20, 13, 0.14);
            --ease: cubic-bezier(0.16, 1, 0.3, 1);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-body);
            background: var(--bg-body);
            color: var(--ink);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; }

        .admin-shell { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 248px;
            flex-shrink: 0;
            background: var(--green-950);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 30px 18px 22px;
            border-right: 1px solid rgba(216, 178, 106, 0.14);
        }

        .sidebar-head { display: flex; align-items: center; justify-content: space-between; padding: 0 10px; }

        .sidebar .brand {
            font-family: var(--font-display);
            font-size: 1.45rem;
            font-weight: 600;
            color: #ffffff;
            text-decoration: none;
            display: flex;
            gap: 5px;
        }

        .sidebar .brand em { font-style: italic; color: var(--gold-light); font-weight: 400; }

        .sidebar .tagline {
            font-size: 0.68rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.4);
            padding: 0 10px;
            margin: 6px 0 34px;
        }

        .nav-label {
            font-size: 0.66rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.32);
            padding: 0 12px;
            margin: 0 0 8px;
        }

        .sidebar nav { display: flex; flex-direction: column; gap: 2px; }

        .sidebar nav a, .nav-foot a {
            position: relative;
            color: rgba(255, 255, 255, 0.66);
            text-decoration: none;
            padding: 10px 12px;
            border-radius: var(--radius-md);
            font-size: 0.92rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: background .25s ease, color .25s ease;
        }

        .sidebar nav a svg, .nav-foot a svg { width: 18px; height: 18px; fill: currentColor; opacity: 0.7; flex-shrink: 0; }
        .sidebar nav a:hover, .nav-foot a:hover { color: #ffffff; background: rgba(255, 255, 255, 0.05); }

        .sidebar nav a.active { color: #ffffff; background: rgba(216, 178, 106, 0.12); }
        .sidebar nav a.active::before {
            content: "";
            position: absolute;
            left: -18px;
            top: 8px;
            bottom: 8px;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: var(--gold-light);
        }
        .sidebar nav a.active svg { opacity: 1; color: var(--gold-light); }

        .nav-foot { margin-top: auto; padding-top: 16px; border-top: 1px solid rgba(255, 255, 255, 0.08); display: flex; flex-direction: column; gap: 2px; }
        .nav-foot a { font-size: 0.86rem; color: rgba(255, 255, 255, 0.5); }

        .menu-toggle { display: none; background: none; border: 1px solid rgba(255, 255, 255, 0.2); color: #ffffff; border-radius: var(--radius-sm); padding: 6px 10px; font-family: var(--font-body); font-size: 0.8rem; cursor: pointer; }

        /* Main area */
        .main {
            flex: 1;
            min-width: 0;
            padding: 40px 48px 64px;
            max-width: 1320px;
            margin: 0 auto;
            width: 100%;
        }

        .admin-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--border-light);
        }

        .admin-page-header > div:first-child > span:first-child {
            color: var(--terracotta) !important;
            font-size: 0.72rem !important;
            letter-spacing: 0.16em !important;
        }

        .admin-page-header h1 {
            font-family: var(--font-display);
            font-weight: 500;
            font-size: 2.1rem;
            line-height: 1.15;
            letter-spacing: -0.01em;
            margin-top: 4px;
        }

        .admin-page-header .page-sub { font-size: 0.92rem; color: var(--ink-soft); margin-top: 6px; }

        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; }
        .topbar h1 { font-family: var(--font-display); font-weight: 500; font-size: 2.1rem; }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: var(--radius-md);
            font-family: var(--font-body);
            font-weight: 600;
            font-size: 0.88rem;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: background .25s ease, border-color .25s ease, box-shadow .25s ease, transform .25s var(--ease);
            white-space: nowrap;
        }
        .btn:hover { transform: translateY(-1px); }
        .btn:active { transform: none; }

        .btn-primary { background: var(--green-900); color: #ffffff; }
        .btn-primary:hover { background: var(--green-800); box-shadow: var(--shadow-md); }

        .btn-clay { background: linear-gradient(135deg, #e2c27e 0%, #c49a45 60%, #a87f34 100%); color: var(--green-950); }
        .btn-clay:hover { box-shadow: 0 8px 20px rgba(196, 154, 69, 0.3); }

        .btn-ghost { background: #ffffff; color: var(--ink); border-color: var(--border-light); }
        .btn-ghost:hover { border-color: var(--ink); }

        /* Cards */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            padding: 28px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
        }

        .card h2 {
            font-family: var(--font-display);
            font-weight: 500;
            font-size: 1.3rem;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .card h2 a { font-family: var(--font-body); font-size: 0.82rem !important; font-weight: 600 !important; color: var(--terracotta) !important; }

        /* minmax(0, ...) stops a wide table from pushing the other column off screen */
        .grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 24px; }
        .grid > .card { margin-bottom: 0; }
        .grid + .card, .grid + .grid { margin-top: 24px; }

        /* Stats */
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }

        .stat {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            padding: 22px 22px 20px;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            text-decoration: none;
            transition: border-color .25s ease, box-shadow .25s ease;
        }
        a.stat:hover { border-color: rgba(196, 154, 69, 0.5); box-shadow: var(--shadow-md); }

        .stat-content { display: flex; flex-direction: column-reverse; }

        .stat .value {
            font-family: var(--font-display);
            font-size: 2.4rem;
            font-weight: 500;
            line-height: 1;
            color: var(--ink);
            margin-bottom: 10px;
        }

        .stat .label { color: var(--ink-soft); font-size: 0.82rem; font-weight: 500; }

        .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: var(--radius-md);
            background: var(--gold-tint);
            color: var(--terracotta);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }
        .stat-icon svg { width: 19px; height: 19px; fill: currentColor; }

        /* Tables */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 13px 14px; text-align: left; border-bottom: 1px solid var(--border-light); font-size: 0.92rem; vertical-align: middle; }
        th { font-size: 0.7rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: var(--ink-soft); background: var(--cream); }
        th:first-child { border-top-left-radius: var(--radius-sm); }
        th:last-child { border-top-right-radius: var(--radius-sm); }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover td { background: rgba(196, 154, 69, 0.04); }

        /* Forms */
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 0.84rem; font-weight: 600; color: var(--ink); margin-bottom: 7px; }

        input, textarea, select {
            width: 100%;
            padding: 11px 14px;
            border-radius: var(--radius-md);
            border: 1px solid rgba(20, 32, 26, 0.16);
            background: #ffffff;
            font-family: var(--font-body);
            font-size: 0.94rem;
            color: var(--ink);
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        input:hover, textarea:hover, select:hover { border-color: rgba(20, 32, 26, 0.3); }
        input:focus, textarea:focus, select:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(196, 154, 69, 0.18); }
        input[type="checkbox"], input[type="radio"] { width: auto; accent-color: var(--green-900); }
        input[type="file"] { padding: 9px; background: var(--cream); border-style: dashed; cursor: pointer; }
        textarea { min-height: 100px; resize: vertical; }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border-radius: var(--radius-sm);
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            white-space: nowrap;
        }
        .badge::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .badge-success { background: rgba(29, 74, 47, 0.1); color: #1d4a2f; }
        .badge-warning { background: rgba(196, 120, 30, 0.12); color: #9a5c12; }
        .badge-vip { background: var(--gold-tint); color: #8a6a24; border: 1px solid rgba(196, 154, 69, 0.35); }

        /* Messages */
        .msg { padding: 12px 16px; border-radius: var(--radius-md); margin-bottom: 22px; font-size: 0.9rem; font-weight: 500; border: 1px solid transparent; }
        .msg.success { background: rgba(29, 74, 47, 0.08); color: #1d4a2f; border-color: rgba(29, 74, 47, 0.18); }
        .msg.error { background: rgba(180, 40, 40, 0.07); color: #a12a2a; border-color: rgba(180, 40, 40, 0.18); }

        /* List rows (events, promotions) */
        .item-list-row {
            padding: 16px;
            border: 1px solid var(--border-light);
            border-radius: var(--radius-md);
            background: #ffffff;
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
            gap: 18px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .item-list-row:hover { border-color: rgba(196, 154, 69, 0.45); box-shadow: var(--shadow-sm); }
        .item-list-row img { width: 84px; height: 84px; object-fit: cover; border-radius: var(--radius-sm); flex-shrink: 0; }
        .item-list-details { flex: 1; min-width: 0; }
        .item-list-details h4 { font-family: var(--font-display); font-size: 1.1rem; font-weight: 500; margin-bottom: 4px; }
        .item-list-details p { font-size: 0.88rem; color: var(--ink-soft); margin-bottom: 8px; line-height: 1.5; }

        /* Collapsible form panel */
        .panel > summary { list-style: none; cursor: pointer; display: flex; justify-content: space-between; align-items: baseline; gap: 12px; flex-wrap: wrap; font-family: var(--font-display); font-size: 1.2rem; }
        .panel > summary::-webkit-details-marker { display: none; }
        .panel > summary::after { content: "+"; font-family: var(--font-body); color: var(--terracotta); font-size: 1.3rem; margin-left: auto; }
        .panel[open] > summary::after { content: "–"; }
        .panel-hint { font-family: var(--font-body); font-size: 0.82rem; color: var(--ink-soft); }
        .form-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0 18px; margin-top: 22px; }
        .form-grid .span-all { grid-column: 1 / -1; }
        .check { display: flex; align-items: center; gap: 10px; font-size: 0.9rem; margin: 4px 0 20px; cursor: pointer; }
        .form-actions { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }

        /* Data tables */
        .data-table th { background: var(--cream); padding: 12px 20px; }
        .data-table th:first-child, .data-table th:last-child { border-radius: 0; }
        .data-table td { padding: 14px 20px; }
        .person { display: flex; align-items: center; gap: 12px; }
        .avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--green-900); color: var(--gold-light); display: grid; place-items: center; font-weight: 600; font-size: 0.85rem; flex-shrink: 0; }
        .person-name { font-weight: 600; white-space: nowrap; }
        .person-sub { font-size: 0.8rem; color: var(--ink-soft); white-space: nowrap; }
        .mono { font-family: ui-monospace, "Cascadia Mono", Consolas, monospace; font-size: 0.84rem; white-space: nowrap; color: var(--ink-soft); }
        .nowrap { white-space: nowrap; }
        .muted { color: var(--ink-soft); font-size: 0.86rem; }
        td.empty { text-align: center; padding: 48px 20px; color: var(--ink-soft); }
        td.empty strong { display: block; color: var(--ink); margin-bottom: 4px; }

        /* Event form and list */
        .form-row { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 0 14px; }
        [hidden] { display: none !important; }
        .segmented { display: inline-flex; padding: 3px; background: var(--cream); border: 1px solid var(--border-light); border-radius: var(--radius-md); }
        .segmented label { margin: 0; cursor: pointer; }
        .segmented input { position: absolute; opacity: 0; pointer-events: none; }
        .segmented span { display: block; padding: 8px 18px; border-radius: 8px; font-size: 0.88rem; font-weight: 600; color: var(--ink-soft); transition: background .2s ease, color .2s ease; }
        .segmented input:checked + span { background: var(--green-900); color: #ffffff; }
        .segmented input:focus-visible + span { outline: 2px solid var(--gold); outline-offset: 2px; }
        .day-picker { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 6px; }
        .day-picker label { margin: 0; cursor: pointer; }
        .day-picker input { position: absolute; opacity: 0; pointer-events: none; }
        .day-picker span { display: block; text-align: center; padding: 9px 0; border: 1px solid rgba(20, 32, 26, 0.16); border-radius: var(--radius-sm); font-size: 0.82rem; font-weight: 600; color: var(--ink-soft); transition: all .2s ease; }
        .day-picker input:checked + span { background: var(--green-900); border-color: var(--green-900); color: var(--gold-light); }
        .day-picker input:focus-visible + span { outline: 2px solid var(--gold); outline-offset: 2px; }
        .btn-sm { padding: 6px 12px; font-size: 0.78rem; }
        .btn-danger { color: #a12a2a; }
        .btn-danger:hover { border-color: #a12a2a; }
        .row-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
        .item-list-details .schedule { color: var(--ink); font-weight: 500; margin-bottom: 2px; }
        .item-list-details .meta { font-size: 0.82rem; }
        .row-actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .row-actions form { margin: 0; }
        .item-list-row.is-hidden { opacity: 0.6; }
        .thumb-empty { width: 84px; height: 84px; border-radius: var(--radius-sm); background: var(--cream); display: grid; place-items: center; font-size: 0.72rem; color: var(--ink-soft); flex-shrink: 0; }
        .empty-block { text-align: center; padding: 40px 0; color: var(--ink-soft); }
        .empty-block strong { display: block; color: var(--ink); margin-bottom: 4px; }

        /* Member status dropdown, coloured like a badge */
        .status-form { margin: 0; }
        .status-select { width: auto; padding: 5px 28px 5px 10px; font-size: 0.8rem; font-weight: 600; border-radius: var(--radius-sm); border: 1px solid transparent; cursor: pointer; }
        .status-active { background-color: rgba(29, 74, 47, 0.1); color: #1d4a2f; }
        .status-pending { background-color: rgba(196, 120, 30, 0.12); color: #9a5c12; }
        .status-expired { background-color: rgba(20, 32, 26, 0.07); color: var(--ink-soft); }
        .status-suspended { background-color: rgba(180, 40, 40, 0.08); color: #a12a2a; }

        /* Opening hours */
        .hours-table td { padding: 8px 10px; }
        .hours-table th { padding: 10px; }
        .hours-table td.day { font-weight: 600; width: 64px; }
        .hours-table input[type="time"] { padding: 8px 10px; min-width: 0; }
        .hours-table td.closed-cell { text-align: center; width: 70px; }
        .hours-table input[type="checkbox"] { width: 18px; height: 18px; cursor: pointer; }

        /* Filters */
        .filter-row { display: flex; gap: 12px; align-items: center; margin-bottom: 20px; flex-wrap: wrap; }
        .filter-row .search-input { flex: 1; min-width: 240px; }
        .filter-row .filter-select { width: auto; min-width: 180px; }

        /* Gallery manager */
        .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; }
        .gallery-grid-card { background: #ffffff; border: 1px solid var(--border-light); border-radius: var(--radius-md); overflow: hidden; display: flex; flex-direction: column; transition: box-shadow .25s ease, border-color .25s ease; }
        .gallery-grid-card:hover { border-color: rgba(196, 154, 69, 0.45); box-shadow: var(--shadow-md); }
        .gallery-grid-card img { width: 100%; height: 150px; object-fit: cover; }
        .gallery-grid-body { padding: 12px; display: flex; flex-direction: column; justify-content: space-between; gap: 8px; flex: 1; font-size: 0.86rem; }

        /* Login */
        .login-wrap {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background:
                linear-gradient(180deg, rgba(7, 20, 13, 0.82), rgba(7, 20, 13, 0.92)),
                url('{{ asset('assets/web/gallery/branding/branding-85.jpg') }}') center / cover no-repeat,
                var(--green-950);
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: var(--radius-lg);
            padding: 40px 36px;
            box-shadow: var(--shadow-lg);
            border-top: 3px solid var(--gold);
        }
        .login-card h1 { font-family: var(--font-display); font-weight: 500; font-size: 1.6rem; }
        .login-card .brand { display: flex; gap: 5px; }
        .login-card .tagline { font-style: normal !important; font-family: var(--font-body) !important; font-size: 0.7rem !important; letter-spacing: 0.18em; text-transform: uppercase; }

        /* Tablet and phone: sidebar becomes a slim top bar with a menu button */
        @media (max-width: 860px) {
            .admin-shell { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: sticky; top: 0; z-index: 40; padding: 14px 18px; border-right: 0; border-bottom: 1px solid rgba(216, 178, 106, 0.14); }
            .sidebar .tagline, .nav-label { display: none; }
            .menu-toggle { display: inline-block; }
            .sidebar nav, .nav-foot { display: none; }
            .sidebar.open nav, .sidebar.open .nav-foot { display: flex; }
            .sidebar.open nav { margin-top: 14px; }
            .sidebar nav a.active::before { left: 0; }
            .main { padding: 28px 20px 48px; }
            .grid { grid-template-columns: 1fr; }
            .stats { grid-template-columns: repeat(2, 1fr); }
            .form-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 1180px) and (min-width: 861px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
            .grid { grid-template-columns: minmax(0, 1fr) !important; }
            .form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .main { padding: 32px 32px 56px; }
        }
        @media (max-width: 480px) {
            .stats { grid-template-columns: 1fr 1fr; gap: 10px; }
            .stat { padding: 16px; }
            .stat-icon { display: none; }
            .admin-page-header h1 { font-size: 1.7rem; }
            .card { padding: 20px; }
        }

        /* No lines: space, soft fills and shadow do the separating */
        .sidebar, .admin-page-header, .nav-foot, .card, .stat, th, td, .item-list-row, .gallery-grid-card, .login-card, .msg, .badge-vip, .segmented { border: 0 !important; }
        .sidebar nav a.active::before { display: none; }
        tbody tr:nth-child(even) td { background: rgba(236, 228, 210, 0.45); }
        .admin-page-header { padding-bottom: 0; }
        .captcha-image { margin-bottom: 8px; }
        .captcha-new { display: inline-block; margin-top: 8px; font-size: 0.82rem; }
    </style>
</head>
<body>
    @if(View::hasSection('content'))
        <div class="admin-shell">
            <aside class="sidebar" id="sidebar">
                <div class="sidebar-head">
                    <a href="{{ route('admin.dashboard') }}" class="brand" style="align-items: center; gap: 10px;"><img src="{{ asset('assets/logo.jpg') }}" alt="" style="width: 40px; height: 40px; border-radius: 50%;">Pickle <em>Garden</em></a>
                    <button class="menu-toggle" type="button" onclick="document.getElementById('sidebar').classList.toggle('open')" aria-label="Toggle menu">Menu</button>
                </div>
                <p class="tagline">Club admin</p>
                <p class="nav-label">Manage</p>
                <nav>
                    <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <svg viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                        Dashboard
                    </a>
                    <a class="{{ request()->routeIs('admin.members*') ? 'active' : '' }}" href="{{ route('admin.members') }}">
                        <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                        Members
                    </a>
                    <a class="{{ request()->routeIs('admin.events*') ? 'active' : '' }}" href="{{ route('admin.events') }}">
                        <svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11zM7 11h5v5H7z"/></svg>
                        Events
                    </a>
                    <a class="{{ request()->routeIs('admin.rates*') ? 'active' : '' }}" href="{{ route('admin.rates') }}">
                        <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg>
                        Court rates
                    </a>
                    <a class="{{ request()->routeIs('admin.promotions*') ? 'active' : '' }}" href="{{ route('admin.promotions') }}">
                        <svg viewBox="0 0 24 24"><path d="M21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.42l9 9c.36.36.86.58 1.41.58.55 0 1.05-.22 1.41-.59l7-7c.37-.36.59-.86.59-1.41 0-.55-.23-1.06-.59-1.42zM5.5 7C4.67 7 4 6.33 4 5.5S4.67 4 5.5 4 7 4.67 7 5.5 6.33 7 5.5 7z"/></svg>
                        Promotions
                    </a>
                    <a class="{{ request()->routeIs('admin.gallery*') ? 'active' : '' }}" href="{{ route('admin.gallery') }}">
                        <svg viewBox="0 0 24 24"><path d="M22 16V4c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2zm-11-4l2.03 2.71L16 11l4 5H4l7-9z"/></svg>
                        Gallery
                    </a>
                    <a class="{{ request()->routeIs('admin.hours*') ? 'active' : '' }}" href="{{ route('admin.hours') }}">
                        <svg viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
                        Opening hours
                    </a>
                </nav>
                <div class="nav-foot">
                    <a href="{{ url('/') }}" target="_blank" rel="noopener">
                        <svg viewBox="0 0 24 24"><path d="M19 19H5V5h7V3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2v-7h-2v7zM14 3v2h3.59l-9.83 9.83 1.41 1.41L19 6.41V10h2V3h-7z"/></svg>
                        View website
                    </a>
                    <a href="{{ route('admin.logout') }}">
                        <svg viewBox="0 0 24 24"><path d="M10.09 15.59L11.5 17l5-5-5-5-1.41 1.41L12.67 11H3v2h9.67l-2.58 2.59zM19 3H5c-1.11 0-2 .9-2 2v4h2V5h14v14H5v-4H3v4c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/></svg>
                        Log out
                    </a>
                </div>
            </aside>
            <main class="main">
                @if (session('success'))
                    <div class="msg success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="msg error">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    @else
        @yield('body')
    @endif
</body>
</html>
