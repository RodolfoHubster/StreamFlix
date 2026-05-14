<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'StreamFlix') — Catálogo de Series</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --sf-bg:        #1A0D2E;
            --sf-surface:   #2D1A4E;
            --sf-surface2:  #3D2266;
            --sf-primary:   #4A2B7D;
            --sf-medium:    #7B52B5;
            --sf-accent:    #C084FC;
            --sf-text:      #F3E8FF;
            --sf-muted:     #A78BC4;
        }

        body {
            background-color: var(--sf-bg);
            color: var(--sf-text);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        .navbar-sf {
            background-color: var(--sf-bg);
            border-bottom: 1px solid var(--sf-primary);
        }
        .navbar-brand span.logo-color { color: var(--sf-accent); }
        .nav-link { color: var(--sf-muted) !important; }
        .nav-link:hover, .nav-link.active { color: var(--sf-text) !important; }

        /* Buscador navbar */
        .search-input {
            background: var(--sf-surface);
            border: 1px solid var(--sf-primary);
            color: var(--sf-text);
            border-radius: 20px;
        }
        .search-input::placeholder { color: var(--sf-muted); }
        .search-input:focus {
            background: var(--sf-surface);
            border-color: var(--sf-accent);
            color: var(--sf-text);
            box-shadow: 0 0 0 0.2rem rgba(192,132,252,.25);
        }
        .btn-search {
            background: var(--sf-accent);
            color: #1A0D2E;
            border: none;
            border-radius: 20px;
            font-weight: 600;
        }
        .btn-search:hover { background: var(--sf-medium); color: var(--sf-text); }

        /* ── CARDS ── */
        .card-sf {
            background: var(--sf-surface);
            border: 1px solid var(--sf-primary);
            border-radius: 10px;
            transition: transform .2s, box-shadow .2s;
            height: 100%;
        }
        .card-sf:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(192,132,252,.2);
        }
        .card-sf .badge-genre {
            background: var(--sf-surface2);
            color: var(--sf-muted);
            border: 1px solid var(--sf-primary);
            font-size: .75rem;
        }
        .rating-badge {
            background: var(--sf-accent);
            color: #1A0D2E;
            font-weight: 700;
            border-radius: 6px;
            padding: 2px 8px;
            font-size: .85rem;
        }

        /* ── FOOTER ── */
        .footer-sf {
            background: var(--sf-bg);
            border-top: 1px solid var(--sf-primary);
            color: var(--sf-muted);
            font-size: .85rem;
        }

        /* ── MISC ── */
        .text-accent  { color: var(--sf-accent) !important; }
        .text-muted-sf { color: var(--sf-muted) !important; }
        .bg-surface   { background-color: var(--sf-surface) !important; }
        .bg-surface2  { background-color: var(--sf-surface2) !important; }
        .border-sf    { border-color: var(--sf-primary) !important; }
        .btn-accent {
            background: var(--sf-accent);
            color: #1A0D2E;
            font-weight: 600;
            border: none;
        }
        .btn-accent:hover { background: var(--sf-medium); color: var(--sf-text); }
        .btn-outline-sf {
            border: 1px solid var(--sf-medium);
            color: var(--sf-text);
            background: transparent;
        }
        .btn-outline-sf:hover { background: var(--sf-surface2); color: var(--sf-text); }

        /* Poster placeholder */
        .poster-placeholder {
            background: var(--sf-surface2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sf-primary);
            font-size: 3rem;
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ══ NAVBAR ══ --}}
<nav class="navbar navbar-expand-lg navbar-sf sticky-top">
    <div class="container">
        <a class="navbar-brand fw-black fs-4 text-decoration-none" href="{{ route('home') }}">
            <span class="logo-color">Stream</span><span class="text-white">Flix</span>
        </a>

        <button class="navbar-toggler border-sf" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-accent"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto ms-3 gap-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('shows.index') ? 'active' : '' }}"
                       href="{{ route('shows.index') }}">Catálogo</a>
                </li>
            </ul>

            {{-- Buscador --}}
            <form class="d-flex gap-2" action="{{ route('shows.search') }}" method="GET">
                <input class="form-control search-input"
                       type="search"
                       name="q"
                       placeholder="Buscar series..."
                       value="{{ request('q') }}"
                       style="width: 240px;">
                <button class="btn btn-search px-3" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </div>
</nav>

{{-- ══ CONTENIDO PRINCIPAL ══ --}}
<main class="py-4">
    @yield('content')
</main>

{{-- ══ FOOTER ══ --}}
<footer class="footer-sf text-center py-3 mt-5">
    <div class="container">
        <span>StreamFlix Lite &copy; {{ date('Y') }}</span>
        <span class="mx-2">•</span>
        <span>Catálogo de Series</span>
        <span class="mx-2">•</span>
        <span>Powered by <a href="https://www.tvmaze.com/api" target="_blank" class="text-accent text-decoration-none">TVMaze API</a></span>
        <span class="mx-2">•</span>
        <span>Laravel + Bootstrap</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>