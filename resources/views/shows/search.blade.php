@extends('layouts.app')

@section('title', 'Búsqueda')

@php
    // Géneros únicos disponibles en los resultados.
    $availableGenres   = collect($results)->pluck('show.genres')->flatten()->unique()->filter()->values();
    $availableStatuses = ['Running' => 'En curso', 'Ended' => 'Finalizada', 'In Development' => 'En desarrollo'];
    $availableNetworks = collect($results)->pluck('show.network.name')->unique()->filter()->values();
@endphp

@section('content')
<div class="container-fluid px-4 py-4">

    <h1 class="fw-bold mb-1">
        Resultados para: <span class="text-accent">"{{ $query }}"</span>
    </h1>
    <p class="text-muted-sf small mb-4">
        {{ count($results) }} resultado(s) encontrado(s) · desde TVMaze API
    </p>

    <div class="row g-4">

        {{-- ── Sidebar filtros ── --}}
        <div class="col-lg-3">
            <form method="GET" action="{{ route('shows.search') }}" class="panel-sf p-3" id="filterForm">
                <input type="hidden" name="q" value="{{ $query }}">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-white mb-0">Filtros</h6>
                    <a href="{{ route('shows.search', ['q' => $query]) }}" class="btn btn-outline-sf btn-sm py-0 px-2 btn-pill">
                        Limpiar
                    </a>
                </div>

                {{-- Géneros --}}
                <h6 class="text-muted-sf small mt-3 mb-2" style="letter-spacing:.05em;">GÉNERO</h6>
                @foreach ($availableGenres->take(8) as $g)
                    <div class="form-check mb-1">
                        <input type="checkbox" name="genres[]" value="{{ $g }}"
                               id="g-{{ $loop->index }}"
                               class="form-check-input"
                               @checked(in_array($g, $genres))
                               onchange="document.getElementById('filterForm').submit()">
                        <label for="g-{{ $loop->index }}" class="form-check-label text-muted-sf small">{{ $g }}</label>
                    </div>
                @endforeach

                {{-- Estado --}}
                <h6 class="text-muted-sf small mt-4 mb-2" style="letter-spacing:.05em;">ESTADO</h6>
                <div class="form-check mb-1">
                    <input type="radio" name="statuses[]" value="" id="st-all"
                           class="form-check-input"
                           @checked(empty($statuses))
                           onchange="document.getElementById('filterForm').submit()">
                    <label for="st-all" class="form-check-label text-muted-sf small">Todos</label>
                </div>
                @foreach ($availableStatuses as $val => $label)
                    <div class="form-check mb-1">
                        <input type="radio" name="statuses[]" value="{{ $val }}"
                               id="st-{{ $loop->index }}"
                               class="form-check-input"
                               @checked(in_array($val, $statuses))
                               onchange="document.getElementById('filterForm').submit()">
                        <label for="st-{{ $loop->index }}" class="form-check-label text-muted-sf small">{{ $label }}</label>
                    </div>
                @endforeach

                {{-- Red de TV --}}
                @if ($availableNetworks->isNotEmpty())
                    <h6 class="text-muted-sf small mt-4 mb-2" style="letter-spacing:.05em;">RED DE TV</h6>
                    @foreach ($availableNetworks->take(6) as $n)
                        <div class="form-check mb-1">
                            <input type="checkbox" name="networks[]" value="{{ $n }}"
                                   id="n-{{ $loop->index }}"
                                   class="form-check-input"
                                   @checked(in_array($n, $networks))
                                   onchange="document.getElementById('filterForm').submit()">
                            <label for="n-{{ $loop->index }}" class="form-check-label text-muted-sf small">{{ $n }}</label>
                        </div>
                    @endforeach
                @endif

                {{-- Rating --}}
                <h6 class="text-muted-sf small mt-4 mb-2" style="letter-spacing:.05em;">RATING MÍNIMO</h6>
                <input type="range" name="min_rating" min="0" max="10" step="0.5"
                       value="{{ $minRating }}"
                       class="form-range"
                       oninput="document.getElementById('ratingLabel').textContent = this.value"
                       onchange="document.getElementById('filterForm').submit()">
                <small class="text-muted-sf">Mínimo: <span id="ratingLabel">{{ $minRating }}</span> <i class="bi bi-star-fill text-accent"></i></small>
            </form>
        </div>

        {{-- ── Resultados ── --}}
        <div class="col-lg-9">
            @if (!$query)
                <div class="panel-sf p-5 text-center text-muted-sf">
                    <i class="bi bi-search fs-1 text-accent mb-2 d-block"></i>
                    Escribe algo en el buscador para encontrar series.
                </div>
            @elseif (empty($results))
                <div class="panel-sf p-5 text-center text-muted-sf">
                    <i class="bi bi-emoji-frown fs-1 text-accent mb-2 d-block"></i>
                    No se encontraron series para "<strong class="text-accent">{{ $query }}</strong>".
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach ($results as $item)
                        @php $s = $item['show']; @endphp
                        <div class="panel-sf p-3 d-flex gap-3">
                            <a href="{{ route('shows.show', $s['id']) }}" style="width:120px;flex-shrink:0;">
                                @if (!empty($s['image']['medium']))
                                    <img src="{{ $s['image']['medium'] }}" alt="{{ $s['name'] }}"
                                         class="rounded" style="width:100%;aspect-ratio:2/3;object-fit:cover;">
                                @else
                                    <div class="poster-placeholder rounded" style="font-size:2rem;"><i class="bi bi-tv"></i></div>
                                @endif
                            </a>

                            <div class="flex-grow-1">
                                <h5 class="text-white mb-2">
                                    <a href="{{ route('shows.show', $s['id']) }}" class="text-white text-decoration-none">
                                        {{ $s['name'] }}
                                    </a>
                                </h5>
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    @if (!empty($s['status']))
                                        <span class="badge {{ ($s['status'] ?? '') === 'Ended' ? 'status-ended' : 'status-ongoing' }} px-3 py-1">
                                            {{ $availableStatuses[$s['status']] ?? $s['status'] }}
                                        </span>
                                    @endif
                                    @if (!empty($s['rating']['average']))
                                        <span class="rating-pill"><i class="bi bi-star-fill"></i> {{ number_format($s['rating']['average'], 1) }}</span>
                                    @endif
                                </div>
                                <p class="text-muted-sf small mb-2">
                                    {{ implode(', ', $s['genres'] ?? []) ?: 'Sin género' }}
                                    @if (!empty($s['network']['name'])) · {{ $s['network']['name'] }} @endif
                                    @if (!empty($s['premiered'])) · {{ substr($s['premiered'], 0, 4) }}@if (!empty($s['ended'])) –{{ substr($s['ended'], 0, 4) }}@endif @endif
                                </p>
                                <p class="text-muted-sf small mb-0">
                                    {!! \Illuminate\Support\Str::limit(strip_tags($s['summary'] ?? ''), 180) !!}
                                </p>
                            </div>

                            <div class="d-flex flex-column gap-2 justify-content-start" style="min-width:140px;">
                                <a href="{{ route('shows.show', $s['id']) }}" class="btn btn-accent btn-sm btn-pill">
                                    Ver detalles →
                                </a>
                                @auth
                                    <form action="{{ route('favorites.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="show_id" value="{{ $s['id'] }}">
                                        <button type="submit" class="btn btn-outline-sf btn-sm btn-pill w-100"
                                                @disabled(Auth::user()->hasFavorite($s['id']))>
                                            <i class="bi bi-plus"></i> Mi Lista
                                        </button>
                                    </form>
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pie con info de la consulta --}}
                <div class="panel-sf p-3 mt-3 text-muted-sf small">
                    <i class="bi bi-arrow-return-right text-accent"></i>
                    Datos obtenidos desde TVMaze API ·
                    <code class="text-accent-2">GET api.tvmaze.com/search/shows?q={{ urlencode($query) }}</code>
                    · Respuesta: {{ count($results) }} resultados
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
