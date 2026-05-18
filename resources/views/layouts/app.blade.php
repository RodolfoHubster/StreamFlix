<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'StreamFlix') — Catálogo de Series y TV</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --sf-bg:        #1A0D2E;
            --sf-bg-alt:    #150A26;
            --sf-surface:   #2D1A4E;
            --sf-surface2:  #3D2266;
            --sf-primary:   #4A2B7D;
            --sf-medium:    #7B52B5;
            --sf-accent:    #C084FC;
            --sf-accent-2:  #A78BC4;
            --sf-text:      #F3E8FF;
            --sf-muted:     #A78BC4;
            --sf-success:   #4ADE80;
            --sf-warning:   #FBBF24;
            --sf-danger:    #F87171;
        }

        * { font-family: 'Inter', 'Segoe UI', sans-serif; }
        body {
            background-color: var(--sf-bg);
            color: var(--sf-text);
            min-height: 100vh;
            font-feature-settings: 'cv11';
        }

        /* ── NAVBAR ── */
        .navbar-sf {
            background-color: var(--sf-bg);
            border-bottom: 1px solid var(--sf-primary);
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -.02em;
        }
        .navbar-brand .logo-stream { color: var(--sf-accent); }
        .navbar-brand .logo-flix   { color: #fff; }

        .nav-link {
            color: var(--sf-muted) !important;
            font-weight: 500;
            font-size: .95rem;
            padding: .4rem .85rem !important;
            border-radius: 6px;
            position: relative;
        }
        .nav-link:hover { color: var(--sf-text) !important; }
        .nav-link.active {
            color: var(--sf-text) !important;
        }
        .nav-link.active::after {
            content: '';
            position: absolute;
            left: .85rem; right: .85rem; bottom: -.55rem;
            height: 2px;
            background: var(--sf-accent);
            border-radius: 2px;
        }

        .search-bar {
            background: var(--sf-surface);
            border: 1px solid var(--sf-primary);
            color: var(--sf-text);
            border-radius: 20px;
            padding-left: 36px;
        }
        .search-bar::placeholder { color: var(--sf-muted); }
        .search-bar:focus {
            background: var(--sf-surface);
            border-color: var(--sf-accent);
            color: var(--sf-text);
            box-shadow: 0 0 0 0.15rem rgba(192,132,252,.18);
        }
        .search-wrap { position: relative; }
        .search-wrap::before {
            content: "";
            position: absolute;
            left: 14px; top: 50%; transform: translateY(-50%);
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--sf-accent);
            box-shadow: 0 0 0 4px rgba(192,132,252,.18);
            pointer-events: none;
        }

        .btn-pill {
            border-radius: 20px;
            font-weight: 600;
            padding: .4rem 1.1rem;
            font-size: .9rem;
        }
        .btn-accent {
            background: var(--sf-accent);
            color: #1A0D2E;
            border: none;
        }
        .btn-accent:hover { background: var(--sf-medium); color: #fff; }
        .btn-outline-sf {
            border: 1px solid var(--sf-medium);
            color: var(--sf-text);
            background: transparent;
        }
        .btn-outline-sf:hover { background: var(--sf-surface2); color: var(--sf-text); border-color: var(--sf-accent); }

        /* Avatar circular */
        .avatar-circle {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--sf-surface2);
            border: 2px solid var(--sf-medium);
            color: var(--sf-accent);
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .85rem;
        }
        .avatar-circle.lg { width: 130px; height: 130px; font-size: 2.5rem; border-width: 3px; }
        .avatar-circle.md { width: 64px; height: 64px; font-size: 1.25rem; }

        /* ── CARDS ── */
        .card-sf {
            background: var(--sf-surface);
            border: 1px solid var(--sf-primary);
            border-radius: 12px;
            transition: transform .2s, box-shadow .2s, border-color .2s;
            overflow: hidden;
        }
        .card-sf:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(192,132,252,.18);
            border-color: var(--sf-medium);
        }
        .card-img-sf {
            width: 100%;
            aspect-ratio: 2 / 3;
            object-fit: cover;
            background: var(--sf-surface2);
        }
        .poster-placeholder {
            background: var(--sf-surface2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sf-medium);
            font-size: 3rem;
            aspect-ratio: 2 / 3;
        }
        .poster-placeholder i { filter: drop-shadow(0 4px 6px rgba(0,0,0,.3)); }

        .rating-pill {
            background: var(--sf-accent);
            color: #1A0D2E;
            font-weight: 700;
            border-radius: 16px;
            padding: 2px 10px;
            font-size: .75rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .badge-genre {
            background: var(--sf-surface2);
            color: var(--sf-muted);
            border: 1px solid var(--sf-primary);
            font-weight: 500;
            font-size: .7rem;
            padding: 3px 9px;
            border-radius: 16px;
        }
        .chip-genre {
            background: transparent;
            color: var(--sf-text);
            border: 1px solid var(--sf-medium);
            border-radius: 20px;
            padding: .35rem 1rem;
            font-size: .85rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all .15s;
        }
        .chip-genre:hover, .chip-genre.active {
            background: var(--sf-surface2);
            border-color: var(--sf-accent);
            color: var(--sf-accent);
        }

        /* ── FORMS ── */
        .form-control-sf, .form-select-sf {
            background: var(--sf-surface);
            border: 1px solid var(--sf-primary);
            color: var(--sf-text);
        }
        .form-control-sf:focus, .form-select-sf:focus {
            background: var(--sf-surface);
            border-color: var(--sf-accent);
            color: var(--sf-text);
            box-shadow: 0 0 0 0.15rem rgba(192,132,252,.18);
        }
        .form-select-sf option { background: var(--sf-surface); color: var(--sf-text); }
        .form-check-input {
            background-color: var(--sf-surface);
            border-color: var(--sf-medium);
        }
        .form-check-input:checked {
            background-color: var(--sf-accent);
            border-color: var(--sf-accent);
        }
        .form-check-input:focus {
            border-color: var(--sf-accent);
            box-shadow: 0 0 0 0.15rem rgba(192,132,252,.18);
        }
        .form-range::-webkit-slider-thumb { background: var(--sf-accent); }
        .form-range::-moz-range-thumb     { background: var(--sf-accent); }
        .form-range::-webkit-slider-runnable-track { background: var(--sf-surface2); }
        .form-range::-moz-range-track             { background: var(--sf-surface2); }

        /* ── TABLAS — override Bootstrap para tema oscuro ── */
        .table {
            --bs-table-color:           var(--sf-text);
            --bs-table-bg:              transparent;
            --bs-table-border-color:    var(--sf-primary);
            --bs-table-striped-bg:      var(--sf-surface2);
            --bs-table-striped-color:   var(--sf-text);
            --bs-table-hover-bg:        var(--sf-surface2);
            --bs-table-hover-color:     var(--sf-accent);
            color: var(--sf-text);
            border-color: var(--sf-primary);
        }
        .table > :not(caption) > * > * {
            background-color: transparent !important;
            color: var(--sf-text);
            border-color: var(--sf-primary);
        }
        .table thead th { color: var(--sf-muted); font-weight: 600; }

        /* ── ALERTS ── */
        .alert-success {
            background: rgba(74,222,128,.08);
            border: 1px solid rgba(74,222,128,.3);
            color: var(--sf-success);
        }
        .alert-warning {
            background: rgba(251,191,36,.08);
            border: 1px solid rgba(251,191,36,.3);
            color: var(--sf-warning);
        }
        .alert-info {
            background: var(--sf-surface);
            border: 1px solid var(--sf-primary);
            color: var(--sf-text);
        }
        .btn-close {
            filter: invert(.85) sepia(.4) saturate(3) hue-rotate(240deg);
        }

        /* ── PANELS ── */
        .panel-sf {
            background: var(--sf-surface);
            border: 1px solid var(--sf-primary);
            border-radius: 12px;
        }
        .panel-header {
            border-bottom: 1px solid var(--sf-primary);
            padding: 1rem 1.25rem;
        }

        /* ── FOOTER ── */
        .footer-sf {
            background: var(--sf-bg);
            border-top: 1px solid var(--sf-primary);
            color: var(--sf-muted);
            font-size: .85rem;
        }

        /* ── DROPDOWN ── */
        .dropdown-menu-sf {
            background: var(--sf-surface);
            border: 1px solid var(--sf-primary);
            border-radius: 10px;
            padding: .35rem;
            min-width: 200px;
        }
        .dropdown-menu-sf .dropdown-item {
            color: var(--sf-text);
            border-radius: 6px;
            padding: .5rem .85rem;
            font-size: .9rem;
        }
        .dropdown-menu-sf .dropdown-item:hover,
        .dropdown-menu-sf .dropdown-item:focus {
            background: var(--sf-surface2);
            color: var(--sf-accent);
        }

        /* ── UTILS ── */
        .text-accent    { color: var(--sf-accent) !important; }
        .text-accent-2  { color: var(--sf-accent-2) !important; }
        .text-muted-sf  { color: var(--sf-muted) !important; }
        .bg-surface     { background-color: var(--sf-surface) !important; }
        .bg-surface2    { background-color: var(--sf-surface2) !important; }
        .border-sf      { border-color: var(--sf-primary) !important; }
        a { color: var(--sf-accent); text-decoration: none; }
        a:hover { color: var(--sf-medium); }
        .hero-gradient {
            background: linear-gradient(135deg, var(--sf-bg) 0%, var(--sf-surface) 100%);
        }
        .summary p { margin-bottom: .5rem; }

        /* Status badge */
        .status-ended    { background: rgba(255,255,255,.05); color: var(--sf-muted); border: 1px solid var(--sf-primary); }
        .status-ongoing  { background: rgba(74,222,128,.12); color: var(--sf-success); border: 1px solid rgba(74,222,128,.3); }

        /* Pagination */
        .page-btn {
            background: var(--sf-surface);
            border: 1px solid var(--sf-primary);
            color: var(--sf-text);
            border-radius: 8px;
            padding: .4rem .8rem;
            font-size: .85rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .page-btn:hover { background: var(--sf-surface2); color: var(--sf-accent); }
        .page-btn.active {
            background: var(--sf-accent);
            color: #1A0D2E;
            border-color: var(--sf-accent);
            font-weight: 700;
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ══ NAVBAR ══ --}}
<nav class="navbar navbar-expand-lg navbar-sf sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand text-decoration-none" href="{{ route('home') }}">
            <span class="logo-stream">Stream</span><span class="logo-flix">Flix</span>
            @guest <small class="text-muted-sf fw-normal fs-6 ms-1">Catálogo de Series y TV</small> @endguest
        </a>

        <button class="navbar-toggler border-sf" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-accent"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">

            @auth
                {{-- Menú central — solo logueado --}}
                <ul class="navbar-nav mx-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('shows.index') && !request('genre') && !request('network') ? 'active' : '' }}"
                           href="{{ route('shows.index') }}">Catálogo</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request('genre') ? 'active' : '' }}"
                           href="#" data-bs-toggle="dropdown">Géneros</a>
                        <ul class="dropdown-menu dropdown-menu-sf">
                            @foreach (['Drama','Comedy','Thriller','Science-Fiction','Horror','Action','Crime','Mystery'] as $g)
                                <li><a class="dropdown-item" href="{{ route('shows.index', ['genre' => $g]) }}">{{ $g }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request('network') ? 'active' : '' }}"
                           href="#" data-bs-toggle="dropdown">Redes de TV</a>
                        <ul class="dropdown-menu dropdown-menu-sf">
                            @foreach (['HBO','Netflix','AMC','FX','Showtime','BBC One','CBS','NBC'] as $n)
                                <li><a class="dropdown-item" href="{{ route('shows.index', ['network' => $n]) }}">{{ $n }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                </ul>

                {{-- Buscador central --}}
                <form class="search-wrap me-3" action="{{ route('shows.search') }}" method="GET" style="width:280px;">
                    <input class="form-control search-bar" type="search" name="q"
                           placeholder="Buscar series..."
                           value="{{ request('q') }}">
                </form>

                {{-- Avatar dropdown --}}
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <span class="text-accent fw-semibold">{{ Auth::user()->name }}</span>
                            <span class="avatar-circle">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-sf">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i>Mi panel</a></li>
                            <li><a class="dropdown-item" href="{{ route('favorites.index') }}">
                                <i class="bi bi-bookmark-heart me-2"></i>Mi Lista</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item" type="submit">
                                        <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>

            @else
                {{-- Layout invitado: solo botones a la derecha --}}
                <div class="ms-auto d-flex align-items-center gap-2">
                    <a href="{{ route('login') }}" class="btn btn-pill btn-outline-sf">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn btn-pill btn-accent">Registrarse</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

{{-- Flash --}}
@if (session('status'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

<main>@yield('content')</main>

<footer class="footer-sf text-center py-3 mt-5">
    <div class="container">
        StreamFlix Lite &copy; {{ date('Y') }}
        <span class="mx-2">•</span> Catálogo de series
        <span class="mx-2">•</span> Powered by <a href="https://www.tvmaze.com/api" target="_blank">TVMaze REST API</a>
        <span class="mx-2">•</span> Laravel + Bootstrap
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
