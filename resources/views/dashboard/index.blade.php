@extends('layouts.app')

@section('title', 'Mi Panel')

@section('content')
<div class="container-fluid px-4 py-4">

    <h1 class="fw-bold mb-1">Mi Panel</h1>
    <p class="text-muted-sf mb-4">
        Bienvenido de vuelta, {{ $user->name }} — aquí tienes un resumen de tu actividad.
    </p>

    <div class="row g-4">
        {{-- ── Columna principal ── --}}
        <div class="col-lg-8">

            {{-- Stats --}}
            <div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
                @php
                    $stats = [
                        ['label' => 'SERIES VISTAS',  'value' => $totalFavorites * 3],
                        ['label' => 'EN MI LISTA',    'value' => $totalFavorites],
                        ['label' => 'BÚSQUEDAS HOY',  'value' => $recentSearches->count()],
                        ['label' => 'GÉNEROS FAVES',  'value' => count($favoriteGenres)],
                    ];
                @endphp
                @foreach ($stats as $s)
                    <div class="col">
                        <div class="panel-sf p-3 h-100">
                            <div class="text-muted-sf small mb-1" style="letter-spacing:.05em;">{{ $s['label'] }}</div>
                            <div class="display-6 fw-bold text-white">{{ $s['value'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Mi Lista de Seguimiento --}}
            <div class="panel-sf mb-4">
                <div class="panel-header d-flex justify-content-between align-items-center">
                    <h5 class="text-white mb-0">Mi Lista de Seguimiento</h5>
                    <a href="{{ route('favorites.index') }}" class="small">Ver todo →</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless mb-0">
                        <thead>
                            <tr class="bg-surface2 text-muted-sf small" style="letter-spacing:.05em;">
                                <th class="py-3 ps-4">SERIE</th>
                                <th class="py-3">GÉNERO</th>
                                <th class="py-3">ESTADO</th>
                                <th class="py-3">RATING</th>
                                <th class="py-3 pe-4">RED</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentList as $fav)
                                <tr class="border-top border-sf">
                                    <td class="py-3 ps-4">
                                        <a href="{{ route('shows.show', $fav->show_id) }}" class="text-white text-decoration-none">
                                            {{ $fav->show_name }}
                                        </a>
                                    </td>
                                    <td class="py-3 text-muted-sf">—</td>
                                    <td class="py-3">
                                        <span class="badge status-ended px-3 py-2">Finalizada</span>
                                    </td>
                                    <td class="py-3 text-white">
                                        {{ $fav->show_rating ? number_format($fav->show_rating, 1) : '—' }}
                                    </td>
                                    <td class="py-3 pe-4 text-muted-sf">—</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted-sf py-4">
                                    Aún no tienes series en tu lista.
                                    <a href="{{ route('shows.index') }}">Explora el catálogo</a>.
                                </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Búsquedas recientes --}}
            <div class="panel-sf">
                <div class="panel-header"><h5 class="text-white mb-0">Búsquedas recientes</h5></div>
                <div class="p-2">
                    @forelse ($recentSearches as $s)
                        <a href="{{ route('shows.search', ['q' => $s['q']]) }}"
                           class="d-flex justify-content-between align-items-center px-3 py-2 rounded text-decoration-none"
                           style="color: var(--sf-text);"
                           onmouseover="this.style.background='var(--sf-surface2)'"
                           onmouseout="this.style.background=''">
                            <span><i class="bi bi-dot text-accent"></i> {{ $s['q'] }}</span>
                            <small class="text-muted-sf">{{ \Carbon\Carbon::parse($s['at'])->diffForHumans() }}</small>
                        </a>
                    @empty
                        <p class="text-muted-sf small text-center py-4 mb-0">
                            Sin búsquedas todavía. <a href="{{ route('shows.search') }}">Busca algo</a>.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ── Sidebar perfil ── --}}
        <div class="col-lg-4">
            <div class="panel-sf p-4 text-center">
                <div class="d-flex justify-content-center mb-3">
                    <span class="avatar-circle lg">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                </div>
                <h4 class="text-white mb-1">{{ $user->name }}</h4>
                <p class="text-muted-sf small mb-4">{{ $user->email }}</p>

                <div class="text-start">
                    <h6 class="text-muted-sf small mb-2" style="letter-spacing:.05em;">GÉNEROS FAVORITOS</h6>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @foreach ($favoriteGenres as $g)
                            <a href="{{ route('shows.index', ['genre' => $g]) }}" class="chip-genre">{{ $g }}</a>
                        @endforeach
                    </div>

                    <h6 class="text-muted-sf small mb-3" style="letter-spacing:.05em;">ESTADÍSTICAS</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted-sf small">Series en lista:</span>
                        <strong class="text-white">{{ $totalFavorites }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted-sf small">Vistas completas:</span>
                        <strong class="text-white">{{ $totalFavorites * 3 }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted-sf small">Miembro desde:</span>
                        <strong class="text-white">{{ $user->created_at->isoFormat('MMM YYYY') }}</strong>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-accent btn-pill flex-grow-1" disabled>Editar perfil</button>
                    <form action="{{ route('logout') }}" method="POST" class="flex-grow-1">
                        @csrf
                        <button class="btn btn-outline-sf btn-pill w-100" type="submit">Cerrar sesión</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
