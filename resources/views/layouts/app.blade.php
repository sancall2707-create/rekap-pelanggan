<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Panhead</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap4-theme@1.0.0/dist/select2-bootstrap4.min.css">
    <style>
        /* ── VARIABLES ── */
        :root {
            --ph-red:        #c8102e;
            --ph-red2:       #e8152f;
            --ph-red-light:  rgba(200,16,46,0.1);
            --ph-red-subtle: rgba(200,16,46,0.06);
            --ph-sidebar:    #13131a;
            --ph-sidebar2:   #1c1c26;
            --ph-body:       #f0f2f5;
            --ph-card:       #ffffff;
            --ph-text:       #1f2937;
            --ph-muted:      #6b7280;
            --ph-border:     #e5e7eb;
            --ph-shadow:     0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
            --ph-shadow-md:  0 4px 12px rgba(0,0,0,.1), 0 8px 32px rgba(0,0,0,.06);
        }

        /* ── BASE ── */
        * { box-sizing: border-box; }

        body,
        body *:not(i):not(.fa):not([class*="fa-"]) {
            font-family: 'Poppins', sans-serif !important;
        }

        body { background: var(--ph-body) !important; color: var(--ph-text) !important; }

        /* ── SIDEBAR ── */
        .main-sidebar {
            background: var(--ph-sidebar) !important;
            border-right: none !important;
            box-shadow: 2px 0 12px rgba(0,0,0,.25) !important;
        }

        /* Brand */
        .brand-link {
            background: var(--ph-sidebar) !important;
            border-bottom: 1px solid rgba(255,255,255,.06) !important;
            padding: 14px 16px !important;
        }

        .brand-link:hover { background: var(--ph-sidebar2) !important; }

        .brand-logo-box {
            width: 34px;
            height: 34px;
            background: var(--ph-red);
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            flex-shrink: 0;
        }

        .brand-logo-box i { color: #fff; font-size: 1rem; }

        .brand-text {
            font-size: 1.05rem !important;
            font-weight: 700 !important;
            letter-spacing: 1px;
            color: #fff !important;
        }

        .brand-text small {
            display: block;
            font-size: 0.6rem;
            font-weight: 400;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,.35) !important;
            margin-top: 1px;
            line-height: 1;
        }

        /* User panel */
        .sidebar .user-panel {
            border-bottom: 1px solid rgba(255,255,255,.06) !important;
            padding: 12px 16px 14px !important;
            margin: 0 !important;
        }

        .sidebar .user-panel .info a {
            color: rgba(255,255,255,.9) !important;
            font-weight: 500 !important;
            font-size: 0.82rem !important;
        }

        .user-role-badge {
            display: inline-block;
            font-size: 0.6rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 2px 8px;
            border-radius: 20px;
            margin-top: 3px;
        }

        .user-role-badge.admin { background: var(--ph-red-light); color: var(--ph-red); border: 1px solid rgba(200,16,46,.3); }
        .user-role-badge.manager { background: rgba(16,185,129,.12); color: #10b981; border: 1px solid rgba(16,185,129,.3); }

        .user-avatar-box {
            width: 36px; height: 36px;
            background: var(--ph-sidebar2);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,.6);
            font-size: 0.95rem;
            margin-right: 10px;
            flex-shrink: 0;
        }

        /* Nav section label */
        .nav-header {
            font-size: 0.6rem !important;
            font-weight: 600 !important;
            letter-spacing: 2px !important;
            text-transform: uppercase !important;
            color: rgba(255,255,255,.2) !important;
            padding: 20px 16px 6px !important;
        }

        /* Nav items */
        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link {
            color: rgba(255,255,255,.55) !important;
            border-radius: 8px !important;
            margin: 2px 8px !important;
            padding: 9px 14px !important;
            font-size: 0.82rem !important;
            font-weight: 500 !important;
            transition: all .2s ease !important;
            border-left: 3px solid transparent !important;
        }

        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link:hover {
            background: rgba(255,255,255,.06) !important;
            color: #fff !important;
            border-left-color: rgba(200,16,46,.5) !important;
        }

        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active {
            background: var(--ph-red-subtle) !important;
            color: #fff !important;
            border-left-color: var(--ph-red) !important;
        }

        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active .nav-icon {
            color: var(--ph-red) !important;
        }

        .nav-icon { margin-right: 10px !important; width: 18px !important; text-align: center; font-size: 0.95rem !important; }

        /* Sidebar scrollbar */
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 2px; }

        /* ── NAVBAR ── */
        .main-header.navbar {
            background: #fff !important;
            border-bottom: 1px solid var(--ph-border) !important;
            box-shadow: 0 1px 4px rgba(0,0,0,.06) !important;
            min-height: 58px !important;
        }

        .main-header .nav-link {
            color: var(--ph-muted) !important;
            font-size: 0.82rem !important;
            font-weight: 500 !important;
            padding: 8px 12px !important;
        }

        .main-header .nav-link:hover { color: var(--ph-text) !important; }

        .topbar-user {
            display: flex; align-items: center; gap: 10px;
            padding: 6px 14px;
            border-radius: 8px;
            transition: background .2s;
        }

        .topbar-user:hover { background: #f3f4f6; }

        .topbar-avatar {
            width: 34px; height: 34px;
            background: var(--ph-red);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 0.8rem;
            font-weight: 600;
            flex-shrink: 0;
        }

        .topbar-user-name {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--ph-text) !important;
            line-height: 1.2;
        }

        .topbar-user-role {
            font-size: 0.68rem;
            color: var(--ph-muted) !important;
            font-weight: 400;
        }

        .dropdown-menu {
            border: 1px solid var(--ph-border) !important;
            border-radius: 10px !important;
            box-shadow: 0 8px 24px rgba(0,0,0,.1) !important;
            padding: 6px !important;
            min-width: 180px !important;
        }

        .dropdown-item {
            border-radius: 6px !important;
            font-size: 0.82rem !important;
            padding: 8px 14px !important;
        }

        .dropdown-item:hover { background: #f3f4f6 !important; }
        .dropdown-item.text-danger:hover { background: #fff5f5 !important; }
        .dropdown-divider { margin: 4px 0 !important; border-color: var(--ph-border) !important; }

        /* ── CONTENT HEADER ── */
        .content-header {
            padding: 20px 24px 10px !important;
        }

        .content-header h1 {
            font-size: 1.3rem !important;
            font-weight: 700 !important;
            color: var(--ph-text) !important;
        }

        .breadcrumb {
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
            font-size: 0.75rem !important;
        }

        .breadcrumb-item a { color: var(--ph-red) !important; font-weight: 500; }
        .breadcrumb-item.active { color: var(--ph-muted) !important; }
        .breadcrumb-item + .breadcrumb-item::before { color: var(--ph-border) !important; }

        /* ── CONTENT AREA ── */
        .content-wrapper {
            background: var(--ph-body) !important;
        }

        section.content { padding: 10px 24px 24px !important; }

        /* ── CARDS ── */
        .card {
            border: none !important;
            border-radius: 12px !important;
            box-shadow: var(--ph-shadow) !important;
            background: var(--ph-card) !important;
            margin-bottom: 20px !important;
        }

        .card-header {
            background: transparent !important;
            border-bottom: 1px solid var(--ph-border) !important;
            padding: 16px 20px !important;
            border-radius: 12px 12px 0 0 !important;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 0.9rem !important;
            font-weight: 600 !important;
            color: var(--ph-text) !important;
            margin: 0 !important;
        }

        .card-body { padding: 20px !important; }

        .card-footer {
            background: #f9fafb !important;
            border-top: 1px solid var(--ph-border) !important;
            border-radius: 0 0 12px 12px !important;
            padding: 12px 20px !important;
            font-size: 0.8rem !important;
        }

        /* Card outline variants */
        .card-primary.card-outline { border-top: 3px solid var(--ph-red) !important; }
        .card-success.card-outline  { border-top: 3px solid #10b981 !important; }
        .card-warning.card-outline  { border-top: 3px solid #f59e0b !important; }
        .card-info.card-outline     { border-top: 3px solid #3b82f6 !important; }
        .card-danger.card-outline   { border-top: 3px solid #ef4444 !important; }

        /* ── TABLES ── */
        .table {
            font-size: 0.82rem !important;
            color: var(--ph-text) !important;
        }

        .table thead th {
            background: #f8f9fa !important;
            color: var(--ph-muted) !important;
            font-size: 0.72rem !important;
            font-weight: 600 !important;
            letter-spacing: .8px !important;
            text-transform: uppercase !important;
            border-bottom: 2px solid var(--ph-border) !important;
            border-top: none !important;
            padding: 10px 14px !important;
            white-space: nowrap;
        }

        .table td {
            padding: 10px 14px !important;
            border-top: 1px solid #f3f4f6 !important;
            vertical-align: middle !important;
        }

        .table-hover tbody tr:hover { background: #fafbfc !important; }

        .table-bordered { border: none !important; }
        .table-bordered td, .table-bordered th { border: none !important; border-bottom: 1px solid #f3f4f6 !important; }
        .table-bordered thead th { border-bottom: 2px solid var(--ph-border) !important; }

        .table-sm td, .table-sm th { padding: 8px 14px !important; }

        /* ── BADGES ── */
        .badge {
            font-size: 0.7rem !important;
            font-weight: 600 !important;
            padding: 4px 10px !important;
            border-radius: 20px !important;
        }

        .badge-success  { background: #dcfce7 !important; color: #166534 !important; }
        .badge-danger   { background: #fee2e2 !important; color: #991b1b !important; }
        .badge-warning  { background: #fef3c7 !important; color: #92400e !important; }
        .badge-info     { background: #dbeafe !important; color: #1e40af !important; }
        .badge-secondary{ background: #f1f5f9 !important; color: #64748b !important; border: 1px solid #e2e8f0 !important; }
        .badge-primary  { background: var(--ph-red-light) !important; color: var(--ph-red) !important; }

        /* ── BUTTONS ── */
        .btn {
            font-size: 0.8rem !important;
            font-weight: 600 !important;
            border-radius: 8px !important;
            padding: 7px 16px !important;
            transition: all .2s !important;
            letter-spacing: .2px !important;
        }

        .btn-sm  { padding: 5px 12px !important; font-size: 0.75rem !important; }
        .btn-xs  { padding: 3px 9px !important; font-size: 0.7rem !important; border-radius: 6px !important; }
        .btn-lg  { padding: 10px 24px !important; font-size: 0.9rem !important; }

        .btn-primary  { background: var(--ph-red) !important; border-color: var(--ph-red) !important; color: #fff !important; }
        .btn-primary:hover { background: var(--ph-red2) !important; border-color: var(--ph-red2) !important; box-shadow: 0 4px 12px rgba(200,16,46,.35) !important; }

        .btn-info     { background: #3b82f6 !important; border-color: #3b82f6 !important; color: #fff !important; }
        .btn-info:hover { background: #2563eb !important; border-color: #2563eb !important; }

        .btn-warning  { background: #f59e0b !important; border-color: #f59e0b !important; color: #fff !important; }
        .btn-warning:hover { background: #d97706 !important; border-color: #d97706 !important; }

        .btn-danger   { background: #ef4444 !important; border-color: #ef4444 !important; color: #fff !important; }
        .btn-danger:hover { background: #dc2626 !important; border-color: #dc2626 !important; }

        .btn-success  { background: #10b981 !important; border-color: #10b981 !important; color: #fff !important; }
        .btn-success:hover { background: #059669 !important; border-color: #059669 !important; }

        .btn-secondary { background: #f1f5f9 !important; border-color: #e2e8f0 !important; color: #475569 !important; }
        .btn-secondary:hover { background: #e2e8f0 !important; }

        .btn-default  { background: #f8f9fa !important; border-color: #dee2e6 !important; color: var(--ph-text) !important; }

        /* ── FORMS ── */
        .form-control {
            border: 1.5px solid #e5e7eb !important;
            border-radius: 8px !important;
            font-size: 0.82rem !important;
            padding: 8px 12px !important;
            color: var(--ph-text) !important;
            transition: border-color .2s, box-shadow .2s !important;
        }

        .form-control:focus {
            border-color: var(--ph-red) !important;
            box-shadow: 0 0 0 3px var(--ph-red-light) !important;
        }

        .form-control-sm { padding: 6px 10px !important; font-size: 0.78rem !important; }

        .form-group label {
            font-size: 0.78rem !important;
            font-weight: 600 !important;
            color: var(--ph-muted) !important;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 6px !important;
        }

        .input-group-text {
            border: 1.5px solid #e5e7eb !important;
            border-radius: 8px !important;
            background: #f9fafb !important;
            font-size: 0.82rem !important;
        }

        /* Select2 overrides */
        .select2-container--bootstrap4 .select2-selection {
            border: 1.5px solid #e5e7eb !important;
            border-radius: 8px !important;
            min-height: 38px !important;
        }

        .select2-container--bootstrap4.select2-container--focus .select2-selection {
            border-color: var(--ph-red) !important;
            box-shadow: 0 0 0 3px var(--ph-red-light) !important;
        }

        /* ── ALERTS ── */
        .alert {
            border: none !important;
            border-radius: 10px !important;
            font-size: 0.83rem !important;
            padding: 12px 16px !important;
            font-weight: 500 !important;
            display: flex !important;
            align-items: center !important;
            gap: 10px;
        }

        .alert-success { background: #f0fdf4 !important; color: #166534 !important; border-left: 4px solid #22c55e !important; }
        .alert-danger  { background: #fff5f5 !important; color: #991b1b !important; border-left: 4px solid #ef4444 !important; }
        .alert-warning { background: #fffbeb !important; color: #92400e !important; border-left: 4px solid #f59e0b !important; }
        .alert-info    { background: #eff6ff !important; color: #1e40af !important; border-left: 4px solid #3b82f6 !important; }

        .alert .close { color: inherit !important; opacity: .5 !important; font-size: 1rem !important; }

        /* ── PAGINATION ── */
        .pagination {
            font-size: 0.8rem !important;
        }

        .page-link {
            border: 1px solid var(--ph-border) !important;
            color: var(--ph-muted) !important;
            border-radius: 6px !important;
            margin: 0 2px !important;
            padding: 5px 11px !important;
            font-weight: 500 !important;
        }

        .page-link:hover { background: #f3f4f6 !important; color: var(--ph-text) !important; }
        .page-item.active .page-link { background: var(--ph-red) !important; border-color: var(--ph-red) !important; color: #fff !important; }
        .page-item.disabled .page-link { opacity: .4 !important; }

        /* ── FOOTER ── */
        .main-footer {
            background: #fff !important;
            border-top: 1px solid var(--ph-border) !important;
            font-size: 0.78rem !important;
            color: var(--ph-muted) !important;
            padding: 14px 24px !important;
        }

        /* ── STAT CARDS (custom) ── */
        .stat-card {
            background: #fff;
            border-radius: 14px;
            padding: 22px 24px;
            box-shadow: var(--ph-shadow);
            display: flex;
            align-items: center;
            gap: 18px;
            transition: transform .2s, box-shadow .2s;
            overflow: hidden;
            position: relative;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--ph-shadow-md);
        }

        .stat-card-icon {
            width: 54px; height: 54px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .stat-card-body { flex: 1; min-width: 0; }

        .stat-card-value {
            font-size: 1.85rem;
            font-weight: 700;
            color: var(--ph-text);
            line-height: 1.1;
            letter-spacing: -1px;
        }

        .stat-card-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--ph-muted);
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-top: 3px;
        }

        .stat-card-link {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--ph-red);
            text-decoration: none;
            letter-spacing: .3px;
            margin-top: 8px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .stat-card-link:hover { color: var(--ph-red2); }

        .stat-card-bg {
            position: absolute;
            right: -12px;
            top: -8px;
            font-size: 5.5rem;
            opacity: 0.045;
            line-height: 1;
        }

        /* Stat card color variants */
        .stat-red   .stat-card-icon { background: var(--ph-red-light);       color: var(--ph-red); }
        .stat-green .stat-card-icon { background: rgba(16,185,129,.1);        color: #10b981; }
        .stat-blue  .stat-card-icon { background: rgba(59,130,246,.1);        color: #3b82f6; }
        .stat-amber .stat-card-icon { background: rgba(245,158,11,.1);        color: #f59e0b; }
        .stat-purple.stat-card-icon-bg { background: rgba(139,92,246,.1);     color: #8b5cf6; }

        .stat-red   .stat-card-bg { color: var(--ph-red); }
        .stat-green .stat-card-bg { color: #10b981; }
        .stat-blue  .stat-card-bg { color: #3b82f6; }
        .stat-amber .stat-card-bg { color: #f59e0b; }

        /* ── PAGE HEADER ── */
        .page-header-box {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap; gap: 12px;
        }

        .page-header-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--ph-text);
            margin: 0;
        }

        .page-header-sub {
            font-size: 0.75rem;
            color: var(--ph-muted);
            margin-top: 3px;
        }

        /* ── MISC ── */
        .text-muted { color: var(--ph-muted) !important; }

        .small-box { display: none !important; }  /* hide if accidentally used */

        /* DataTables */
        div.dataTables_wrapper div.dataTables_info { font-size: 0.78rem !important; color: var(--ph-muted) !important; }
        div.dataTables_wrapper div.dataTables_filter input { border: 1.5px solid var(--ph-border) !important; border-radius: 8px !important; font-size: 0.8rem !important; padding: 5px 10px !important; }
        div.dataTables_wrapper div.dataTables_length select { border: 1.5px solid var(--ph-border) !important; border-radius: 8px !important; font-size: 0.8rem !important; padding: 4px 8px !important; }

        /* ── CONTENT WRAPPER MARGIN ── */
        @media (min-width: 992px) {
            .sidebar-mini.sidebar-collapse .content-wrapper,
            .sidebar-mini.sidebar-collapse .main-footer {
                margin-left: 4.6rem !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Top Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link px-3" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars" style="color:#9ca3af"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto align-items-center pr-2">
            <li class="nav-item dropdown">
                <a class="nav-link p-0" data-toggle="dropdown" href="#" style="text-decoration:none">
                    <div class="topbar-user">
                        <div class="topbar-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div class="d-none d-md-block">
                            <div class="topbar-user-name">{{ auth()->user()->name }}</div>
                            <div class="topbar-user-role">{{ ucfirst(auth()->user()->role) }}</div>
                        </div>
                        <i class="fas fa-chevron-down ml-2" style="font-size:.65rem;color:#9ca3af"></i>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-right mt-2">
                    <div class="px-3 py-2 mb-1" style="border-bottom:1px solid #f3f4f6">
                        <div style="font-size:.82rem;font-weight:600;color:#1f2937">{{ auth()->user()->name }}</div>
                        <div style="font-size:.72rem;color:#6b7280">{{ auth()->user()->email }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('manager.dashboard') }}" class="brand-link" style="text-decoration:none;display:flex;align-items:center">
            <div class="brand-logo-box">
                <i class="fas fa-chart-bar"></i>
            </div>
            <div class="brand-text">
                Panhead
                <small>Management System</small>
            </div>
        </a>

        <div class="sidebar">
            <!-- User Panel -->
            <div class="user-panel d-flex align-items-center">
                <div class="user-avatar-box">
                    <i class="fas fa-user"></i>
                </div>
                <div class="info" style="padding:0">
                    <a href="#" class="d-block" style="font-size:.82rem;font-weight:600;color:rgba(255,255,255,.9);text-decoration:none">
                        {{ auth()->user()->name }}
                    </a>
                    <span class="user-role-badge {{ auth()->user()->role }}">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>
            </div>

            <!-- Nav Menu -->
            <nav class="mt-2 pb-3">
                @if(auth()->user()->role === 'admin')
                    <p class="nav-header">Menu Utama</p>
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-home"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.pelanggan.index') }}" class="nav-link {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Data Pelanggan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.rekapitulasi.index') }}" class="nav-link {{ request()->routeIs('admin.rekapitulasi.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-clipboard-list"></i>
                                <p>Rekapitulasi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.laporan.index') }}" class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-file-chart-bar"></i>
                                <p>Laporan</p>
                            </a>
                        </li>
                    </ul>
                    <p class="nav-header">Pengaturan</p>
                    <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                        <li class="nav-item">
                            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-shield"></i>
                                <p>Kelola Pengguna</p>
                            </a>
                        </li>
                    </ul>
                @else
                    <p class="nav-header">Menu Utama</p>
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <li class="nav-item">
                            <a href="{{ route('manager.dashboard') }}" class="nav-link {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-home"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('manager.pelanggan.index') }}" class="nav-link {{ request()->routeIs('manager.pelanggan.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Data Pelanggan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('manager.rekapitulasi.index') }}" class="nav-link {{ request()->routeIs('manager.rekapitulasi.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-clipboard-list"></i>
                                <p>Rekapitulasi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('manager.laporan.index') }}" class="nav-link {{ request()->routeIs('manager.laporan.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-file-chart-bar"></i>
                                <p>Laporan</p>
                            </a>
                        </li>
                    </ul>
                @endif
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap:8px">
                    <div>
                        <h1 class="m-0" style="font-size:1.25rem;font-weight:700">@yield('page-title', 'Dashboard')</h1>
                        <ol class="breadcrumb mb-0 mt-1">
                            <li class="breadcrumb-item">
                                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('manager.dashboard') }}">
                                    <i class="fas fa-home" style="font-size:.7rem"></i>
                                </a>
                            </li>
                            @yield('breadcrumb')
                        </ol>
                    </div>
                    <div>@yield('header-actions')</div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <section class="content">
            <div class="container-fluid">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                        <button type="button" class="close" data-dismiss="alert" style="position:relative;top:auto;right:auto;margin-left:auto;padding:0;line-height:1">
                            <span>&times;</span>
                        </button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ session('error') }}</span>
                        <button type="button" class="close" data-dismiss="alert" style="position:relative;top:auto;right:auto;margin-left:auto;padding:0;line-height:1">
                            <span>&times;</span>
                        </button>
                    </div>
                @endif
                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>{{ session('warning') }}</span>
                        <button type="button" class="close" data-dismiss="alert" style="position:relative;top:auto;right:auto;margin-left:auto;padding:0;line-height:1">
                            <span>&times;</span>
                        </button>
                    </div>
                @endif

                @yield('content')
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <strong style="color:#374151">Panhead Management System</strong>
        <span class="float-right">PT. Pilar Indo Utama &copy; {{ date('Y') }}</span>
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    setTimeout(function() { $('.alert').alert('close'); }, 5000);
</script>
@stack('scripts')
</body>
</html>
