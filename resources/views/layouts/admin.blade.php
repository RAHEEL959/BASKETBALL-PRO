<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - NBA League</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --orange: #f47c20; --dark: #0d0d0d; --dark2: #1a1a1a; --sidebar-w: 230px; }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; }
        body { background: #0d0d0d; color: #fff; font-family: 'Segoe UI', sans-serif; margin: 0; overflow-x: hidden; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            background: #111;
            border-right: 2px solid var(--orange);
            min-height: 100vh;
            padding: 1.2rem 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform .28s ease;
            overflow-y: auto;
        }
        .sidebar .brand { padding: 0 1.2rem 1.2rem; border-bottom: 1px solid #2a2a2a; margin-bottom: .8rem; }
        .sidebar .brand h4 { color: var(--orange); font-weight: 800; text-transform: uppercase; margin: 0; font-size: 1rem; }
        .sidebar a {
            display: flex; align-items: center; gap: .75rem;
            padding: .7rem 1.2rem; color: #bbb; text-decoration: none;
            font-weight: 600; font-size: .88rem;
            transition: all .2s; border-left: 3px solid transparent;
        }
        .sidebar a:hover, .sidebar a.active { color: var(--orange); background: rgba(244,124,32,.08); border-left-color: var(--orange); }
        .sidebar a i { width: 16px; text-align: center; }
        .sidebar-logout-form { margin-top: auto; padding-top: .5rem; border-top: 1px solid #222; }
        .sidebar-logout-form button { background: none; border: none; width: 100%; text-align: left; cursor: pointer; }
        .sidebar-logout-form a { color: #e55 !important; }
        .sidebar-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.6);
            z-index: 1039;
        }
        .sidebar-overlay.show { display: block; }

        /* ── MAIN CONTENT ── */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .top-bar {
            background: #111;
            border-bottom: 1px solid #222;
            padding: .85rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky; top: 0; z-index: 100;
        }
        .top-bar h2 { font-weight: 800; text-transform: uppercase; font-size: 1.1rem; color: #fff; margin: 0; }
        .hamburger-btn { display: none; background: none; border: none; color: var(--orange); font-size: 1.3rem; cursor: pointer; padding: 0; }
        .main-content { padding: 1.5rem; flex: 1; }

        /* ── COMPONENTS ── */
        .admin-card { background: var(--dark2); border: 1px solid #2a2a2a; border-radius: 12px; padding: 1.2rem; overflow-x: auto; }
        .table-dark { --bs-table-bg: #1a1a1a; --bs-table-border-color: #2a2a2a; }
        .table-dark th { color: var(--orange); border-color: #2a2a2a; font-size: .82rem; text-transform: uppercase; letter-spacing: .5px; }
        .table-dark td { vertical-align: middle; font-size: .88rem; }
        .form-control, .form-select, .form-control:focus, .form-select:focus { background: #111; border: 1px solid #3a3a3a; color: #fff; border-radius: 8px; }
        .form-control:focus, .form-select:focus { border-color: var(--orange); box-shadow: 0 0 0 .2rem rgba(244,124,32,.2); }
        .form-label { color: #bbb; font-weight: 600; font-size: .88rem; }
        .form-select option { background: #111; }
        .alert-success { background: #1a3a1a; border-color: #2d6a2d; color: #6fcf6f; }
        .alert-danger  { background: #3a1a1a; border-color: #6a2d2d; color: #cf6f6f; }
        .stat-card { background: var(--dark2); border: 1px solid #2a2a2a; border-radius: 12px; padding: 1.2rem; text-align: center; border-top: 3px solid var(--orange); }
        .stat-card .num { font-size: 2.2rem; font-weight: 900; color: var(--orange); }
        .stat-card .label { color: #888; text-transform: uppercase; font-size: .75rem; letter-spacing: 1px; }

        /* ── RESPONSIVE ── */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .hamburger-btn { display: block; }
            .main-content { padding: 1rem; }
            .top-bar { padding: .75rem 1rem; }
            .stat-card .num { font-size: 1.8rem; }
            .table-dark th, .table-dark td { font-size: .78rem; white-space: nowrap; }
        }
        @media (max-width: 575.98px) {
            .main-content { padding: .75rem; }
            .admin-card { padding: .75rem; border-radius: 10px; }
            .stat-card { padding: 1rem .75rem; }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="sidebar" id="adminSidebar">
    <div class="brand">
        <h4><i class="fas fa-basketball-ball me-2"></i>NBA Admin</h4>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <a href="{{ route('admin.schedules.index') }}" class="{{ request()->routeIs('admin.schedules*') ? 'active' : '' }}">
        <i class="fas fa-calendar-alt"></i> Schedules
    </a>
    <a href="{{ route('admin.players.index') }}" class="{{ request()->routeIs('admin.players*') ? 'active' : '' }}">
        <i class="fas fa-running"></i> Players
    </a>
    <a href="{{ route('admin.gallery.index') }}" class="{{ request()->routeIs('admin.gallery*') ? 'active' : '' }}">
        <i class="fas fa-images"></i> Gallery
    </a>
    <a href="{{ route('admin.contacts.index') }}" class="{{ request()->routeIs('admin.contacts*') ? 'active' : '' }}">
        <i class="fas fa-envelope"></i> Messages
    </a>
    <a href="{{ route('admin.volunteers.index') }}" class="{{ request()->routeIs('admin.volunteers*') ? 'active' : '' }}">
        <i class="fas fa-hand-paper"></i> Volunteers
    </a>
    <a href="{{ route('home') }}" target="_blank">
        <i class="fas fa-external-link-alt"></i> View Site
    </a>
    <div class="sidebar-logout-form">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit">
                <a href="#" onclick="this.closest('form').submit(); return false;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </button>
        </form>
    </div>
</div>

<div class="main-wrapper">
    <div class="top-bar">
        <div class="d-flex align-items-center gap-3">
            <button class="hamburger-btn" id="sidebarToggle" aria-label="Toggle sidebar">
                <i class="fas fa-bars"></i>
            </button>
            <h2>@yield('page-title', 'Dashboard')</h2>
        </div>
        <span style="color:#888;font-size:.82rem"><i class="fas fa-user-circle me-1" style="color:var(--orange)"></i>NBA Admin</span>
    </div>
    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3">
                {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar  = document.getElementById('adminSidebar');
    const overlay  = document.getElementById('sidebarOverlay');
    const toggle   = document.getElementById('sidebarToggle');
    function openSidebar()  { sidebar.classList.add('open');  overlay.classList.add('show'); }
    function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('show'); }
    toggle.addEventListener('click', () => sidebar.classList.contains('open') ? closeSidebar() : openSidebar());
    overlay.addEventListener('click', closeSidebar);
</script>
</body>
</html>
