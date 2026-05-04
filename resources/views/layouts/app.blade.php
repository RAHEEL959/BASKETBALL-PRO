<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NBA League</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --orange: #f47c20; --dark: #0d0d0d; --dark2: #1a1a1a; }
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { background: var(--dark); color: #fff; font-family: 'Segoe UI', sans-serif; min-height: 100vh; overflow-x: hidden; }

        /* ── NAVBAR ── */
        nav.navbar {
            background: rgba(8,8,8,0.97) !important;
            border-bottom: 2px solid var(--orange);
            padding: .4rem 1rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-brand img { height: 44px; }
        .navbar-toggler { border: none; padding: .3rem .5rem; }
        .navbar-toggler:focus { box-shadow: none; }
        .navbar-toggler-icon-custom { color: var(--orange); font-size: 1.4rem; line-height: 1; }

        /* mobile menu dropdown */
        .navbar-collapse { background: rgba(8,8,8,0.99); }
        @media (max-width: 991.98px) {
            .navbar-collapse {
                position: absolute;
                top: 100%;
                left: 0; right: 0;
                border-top: 1px solid #222;
                border-bottom: 2px solid var(--orange);
                padding: .5rem 0;
            }
            .navbar-nav { padding: .25rem 0; }
            .nav-link { padding: .75rem 1.4rem !important; border-bottom: 1px solid #1a1a1a; }
            .nav-link:last-child { border-bottom: none; }
        }
        .nav-link {
            color: #fff !important;
            font-weight: 600;
            letter-spacing: .8px;
            text-transform: uppercase;
            font-size: .85rem;
            padding: .7rem 1rem !important;
            transition: color .2s;
        }
        .nav-link:hover, .nav-link.active { color: var(--orange) !important; }

        /* ── BUTTONS ── */
        .btn-orange { background: var(--orange); color: #000; font-weight: 700; border: none; border-radius: 30px; padding: .6rem 1.6rem; transition: all .2s; }
        .btn-orange:hover { background: #e06a10; color: #000; }
        .btn-outline-orange { border: 2px solid var(--orange); color: var(--orange); background: transparent; font-weight: 700; border-radius: 30px; padding: .6rem 1.6rem; transition: all .2s; }
        .btn-outline-orange:hover { background: var(--orange); color: #000; }

        /* ── SECTION TITLE ── */
        .section-title { font-size: clamp(1.4rem, 4vw, 2rem); font-weight: 800; text-transform: uppercase; color: #fff; position: relative; display: inline-block; margin-bottom: 1.5rem; }
        .section-title::after { content: ''; display: block; width: 50px; height: 4px; background: var(--orange); margin-top: 6px; border-radius: 2px; }

        /* ── PAGE HERO ── */
        .page-hero { background: linear-gradient(135deg, #0d0d0d 60%, #2a1000); padding: clamp(2rem, 5vw, 4rem) 0 1.5rem; border-bottom: 2px solid var(--orange); }

        /* ── CARDS ── */
        .card-dark { background: var(--dark2); border: 1px solid #333; border-radius: 12px; overflow: hidden; transition: transform .2s, border-color .2s; }
        .card-dark:hover { transform: translateY(-4px); border-color: var(--orange); }

        /* ── ALERTS ── */
        .alert-success { background: #1a3a1a; border-color: #2d6a2d; color: #6fcf6f; }
        .alert-danger  { background: #3a1a1a; border-color: #6a2d2d; color: #cf6f6f; }

        /* ── FOOTER ── */
        footer { background: #0a0a0a; border-top: 2px solid var(--orange); padding: 1.5rem 1rem; text-align: center; color: #888; font-size: .85rem; }
        footer span { color: var(--orange); }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-3">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="https://img.icons8.com/color/96/basketball--v1.png" alt="Logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon-custom"><i class="fas fa-bars"></i></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navMenu">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('schedule') ? 'active' : '' }}" href="{{ route('schedule') }}">Schedule</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('players') ? 'active' : '' }}" href="{{ route('players') }}">Players</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

@yield('content')

<footer>
    <p>&copy; {{ date('Y') }} <span>NBA League</span>. All rights reserved.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
