<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Absensi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css'])
    <style>
        :root {
            --slate: #172839;
            --slate-dark: #0f1c28;
            --slate-light: #2d3e50;
            --accent: #172839;
            --accent-light: #2d3e50;
            --surface: #ffffff;
            --surface-alt: #f3f3f3;
            --border: #e2e2e2;
            --text: #1a1c1c;
            --text-muted: #5f5e5e;
            --success: #2ecc71;
            --danger: #c0392b;
            --warning: #f39c12;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--surface-alt);
            color: var(--text);
        }
        .font-display { font-family: 'Playfair Display', serif; }

        /* Layout */
        .admin-wrap { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--slate);
            color: #fff;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            transition: transform 0.3s;
        }
        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .sidebar-brand p {
            font-size: 11px;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 2px;
        }
        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.15s;
        }
        .sidebar-nav a:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }
        .sidebar-nav a.active {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }
        .sidebar-nav a i { width: 18px; text-align: center; font-size: 14px; }
        .sidebar-divider {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.08);
            margin: 12px 8px;
        }
        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        /* Main area */
        .main-wrap {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .topbar-left h2 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 600;
        }
        .page-content {
            flex: 1;
            padding: 28px;
        }

        /* Cards */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }
        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 15px;
            font-weight: 600;
        }
        .card-body { padding: 20px; }

        /* Stat cards */
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
        }
        .stat-card .label { font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.8px; font-weight: 600; }
        .stat-card .value { font-size: 28px; font-weight: 700; margin-top: 4px; font-family: 'Playfair Display', serif; }
        .stat-card .trend { font-size: 12px; margin-top: 4px; }

        /* Tables */
        .table-wrap { overflow-x: auto; }
        table.data { width: 100%; border-collapse: collapse; font-size: 13px; }
        table.data th {
            text-align: left;
            padding: 10px 16px;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            background: var(--surface-alt);
            border-bottom: 1px solid var(--border);
        }
        table.data td {
            padding: 10px 16px;
            border-bottom: 1px solid var(--border);
        }
        table.data tr:last-child td { border-bottom: none; }
        table.data tr:hover td { background: rgba(79, 139, 201, 0.04); }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s;
        }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: var(--accent-light); }
        .btn-success { background: var(--success); color: #fff; }
        .btn-success:hover { opacity: 0.9; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { opacity: 0.9; }
        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text);
        }
        .btn-outline:hover { background: var(--surface-alt); }
        .btn-sm { padding: 5px 10px; font-size: 12px; border-radius: 6px; }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-success { background: #e8f8ef; color: #1a8a4a; }
        .badge-danger { background: #fde8e8; color: #c0392b; }
        .badge-warning { background: #fef5e6; color: #b7800f; }
        .badge-info { background: #e8f0fe; color: #2d6bb4; }

        /* Forms */
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; color: var(--text-muted); margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.15s;
        }
        .form-control:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(79,139,201,0.15); }

        /* Grid helpers */
        .flex-between { display: flex; align-items: center; justify-content: space-between; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .gap-4 { gap: 16px; }
        .mb-4 { margin-bottom: 16px; }
        .mb-6 { margin-bottom: 24px; }
        .mb-8 { margin-bottom: 32px; }
        .mt-4 { margin-top: 16px; }
        .text-muted { color: var(--text-muted); }
        .text-sm { font-size: 13px; }
        .text-xs { font-size: 12px; }
        .fw-600 { font-weight: 600; }

        /* Mobile toggle */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 90;
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .main-wrap { margin-left: 0; }
            .topbar { padding: 0 16px; }
            .page-content { padding: 16px; }
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
        }

        /* Flash messages */
        .flash {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .flash-success { background: #e8f8ef; color: #1a8a4a; border: 1px solid #b8ebcc; }
        .flash-error { background: #fde8e8; color: #c0392b; border: 1px solid #f5c6cb; }

        /* Pagination */
        .pagination { display: flex; gap: 4px; align-items: center; padding: 12px 0; }
        .pagination a, .pagination span {
            padding: 6px 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 12px;
            text-decoration: none;
            color: var(--text);
        }
        .pagination a:hover { background: var(--surface-alt); }
        .pagination .active { background: var(--accent); color: #fff; border-color: var(--accent); }

        /* Monthly grid specific */
        .month-grid { overflow-x: auto; }
        .month-grid table { border-collapse: collapse; font-size: 12px; width: 100%; min-width: 600px; }
        .month-grid th {
            padding: 8px 6px;
            text-align: center;
            font-weight: 600;
            font-size: 11px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
        }
        .month-grid th:first-child { text-align: left; padding-left: 12px; position: sticky; left: 0; background: var(--surface); }
        .month-grid td {
            padding: 6px 4px;
            text-align: center;
            border-bottom: 1px solid var(--border);
        }
        .month-grid td:first-child {
            text-align: left;
            padding-left: 12px;
            font-weight: 500;
            position: sticky;
            left: 0;
            background: var(--surface);
        }
        .month-grid tr:hover td { background: rgba(79,139,201,0.04); }
        .month-grid tr:hover td:first-child { background: var(--surface); }
        .dot-present { width: 20px; height: 20px; border-radius: 50%; background: var(--success); display: inline-block; }
        .dot-absent { width: 20px; height: 20px; border-radius: 50%; background: #f0c0c0; display: inline-block; }
        .dot-weekend { width: 20px; height: 20px; border-radius: 50%; background: var(--surface-alt); display: inline-block; border: 1px solid var(--border); }
        .dot-future { width: 20px; height: 20px; border-radius: 50%; background: transparent; display: inline-block; }

        /* Nav month */
        .nav-month {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 16px;
        }
        .nav-month .month-title {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-weight: 600;
        }
        .nav-month button {
            background: none;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 6px 10px;
            cursor: pointer;
            color: var(--text-muted);
            transition: all 0.15s;
        }
        .nav-month button:hover { background: var(--surface-alt); color: var(--text); }
    </style>
</head>
<body>

<div class="admin-wrap">

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h1>Absensi</h1>
            <p>Panel Administrasi</p>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" style="background:rgba(255,255,255,0.06);color:#fff;margin-bottom:8px;font-weight:600">
                <i class="fas fa-arrow-left"></i> Kembali ke Hub
            </a>
            <hr class="sidebar-divider">
            <a href="{{ route('absensi.admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-simple"></i> Dashboard
            </a>
            <a href="{{ route('absensi.admin.employees.index') }}" class="{{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Karyawan
            </a>
            <a href="{{ route('absensi.admin.attendance.index') }}" class="{{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i> Absensi
            </a>
            <hr class="sidebar-divider">
            <a href="{{ route('absensi.admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                <i class="fas fa-gear"></i> Pengaturan
            </a>
            <a href="{{ route('absensi.create') }}" target="_blank">
                <i class="fas fa-camera"></i> Halaman Absensi
            </a>
            @if(Auth::user()->isSuperAdmin())
            <hr class="sidebar-divider">
            <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,0.35);padding:8px 12px 4px">Super Admin</div>
            <a href="{{ route('super.users.index') }}" class="{{ request()->routeIs('super.*') ? 'active' : '' }}">
                <i class="fas fa-user-shield"></i> Kelola User
            </a>
            @endif
        </nav>
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="display:flex;align-items:center;gap:10px;padding:8px 12px;border-radius:8px;background:none;border:none;color:rgba(255,255,255,0.5);cursor:pointer;font-size:13px;width:100%">
                    <i class="fas fa-sign-out-alt" style="width:18px;text-align:center"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    {{-- MAIN --}}
    <div class="main-wrap">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div class="topbar-left">
                <button onclick="toggleSidebar()" class="btn btn-outline btn-sm md-hidden" style="display:inline-flex">
                    <i class="fas fa-bars"></i>
                </button>
                <h2>@yield('page-title', 'Dashboard')</h2>
            </div>
            <div style="display:flex;align-items:center;gap:10px">
                @if(session('super_admin_original_id'))
                <a href="{{ route('super.stop-impersonate') }}" class="btn btn-sm" style="background:var(--danger);color:#fff;font-size:11px;padding:4px 10px;border-radius:6px;text-decoration:none">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                @endif
                @if(Auth::user()->isSuperAdmin())
                <span class="badge badge-danger" style="font-size:10px">SUPER</span>
                @endif
                <span style="font-size:13px;color:var(--text-muted)">{{ Auth::user()->name }}</span>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2d3e50&color=fff&font-size=0.33&bold=true"
                     style="width:32px;height:32px;border-radius:50%">
            </div>
        </header>

        {{-- CONTENT --}}
        <main class="page-content">
            @if(session('success'))
            <div class="flash flash-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="flash flash-error">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>

    </div>
</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('open');
}
</script>
@stack('scripts')
@vite(['resources/js/app.js'])
</body>
</html>
