@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<div class="container-fluid px-4 py-5 hero-gradient">

    <div class="row align-items-start">
        <div class="col-lg-8">
            <h1 class="display-3 fw-bold mb-3" style="letter-spacing:-.03em;">
                Descubre, busca e<br>
                <span class="text-accent">infórmate sobre TV.</span>
            </h1>
            <p class="text-muted-sf fs-5 mb-4" style="max-width: 580px;">
                Consulta fichas completas de series: sinopsis, elenco, temporadas,
                episodios y calificaciones. Datos actualizados desde TVMaze.
            </p>

            <form action="{{ route('shows.search') }}" method="GET" class="d-flex gap-2 mb-4" style="max-width: 620px;">
                <div class="search-wrap flex-grow-1">
                    <input class="form-control form-control-lg search-bar" type="search" name="q"
                           placeholder='Buscar una serie o programa... ej. "Breaking Bad"'>
                </div>
                <button class="btn btn-accent btn-pill px-4" type="submit">
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="d-flex flex-wrap align-items-center gap-2 mb-5">
                <span class="text-muted-sf small me-2">Explorar por género:</span>
                @foreach ($genres as $g)
                    <a href="{{ route('shows.index', ['genre' => $g]) }}" class="chip-genre">{{ str_replace('-', ' ', $g) }}</a>
                @endforeach
            </div>

            <h5 class="text-muted-sf mb-3">Series populares en TVMaze</h5>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 mb-4">
                @foreach ($popular as $show)
                    <div class="col">
                        <a href="{{ route('shows.show', $show['id']) }}" class="text-decoration-none">
                            <div class="card-sf">
                                @if (!empty($show['image']['medium']))
                                    <img src="{{ $show['image']['medium'] }}" alt="{{ $show['name'] }}" class="card-img-sf">
                                @else
                                    <div class="poster-placeholder"><i class="bi bi-tv"></i></div>
                                @endif
                                <div class="p-2">
                                    <strong class="d-block text-white small text-truncate">{{ $show['name'] }}</strong>
                                    <div class="small text-muted-sf text-truncate">
                                        {{ implode(' · ', array_slice($show['genres'] ?? [], 0, 2)) ?: 'Sin género' }}
                                    </div>
                                    <div class="mt-2 d-flex align-items-center gap-2 small">
                                        @if (!empty($show['rating']['average']))
                                            <span class="rating-pill"><i class="bi bi-star-fill"></i> {{ number_format($show['rating']['average'], 1) }}</span>
                                        @endif
                                        <span class="text-muted-sf text-truncate">
                                            {{ $show['network']['name'] ?? '—' }}@if (!empty($show['premiered'])) · {{ substr($show['premiered'], 0, 4) }}@endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="panel-sf p-4">
                <h6 class="text-white mb-3">
                    <i class="bi bi-info-circle text-accent"></i> Sobre esta plataforma
                </h6>
                <p class="text-muted-sf small">
                    StreamFlix es un catálogo de consulta de series de televisión construido sobre
                    la API pública de TVMaze.
                </p>

                <h6 class="text-white mt-4 mb-2 small">¿Qué puedes hacer?</h6>
                <ul class="list-unstyled text-muted-sf small mb-4">
                    <li class="mb-1"><span class="text-accent">→</span> Buscar cualquier serie por nombre</li>
                    <li class="mb-1"><span class="text-accent">→</span> Ver ficha completa: episodios, elenco</li>
                    <li class="mb-1"><span class="text-accent">→</span> Filtrar por género o red de TV</li>
                    <li class="mb-1"><span class="text-accent">→</span> Guardar favoritos (requiere cuenta)</li>
                </ul>

                <h6 class="text-white small mb-2">Fuente de datos</h6>
                <div class="d-flex align-items-center gap-2 mb-4">
                    <span class="badge badge-genre py-2 px-3">
                        <i class="bi bi-database text-accent me-1"></i> TVMaze API
                    </span>
                    <small class="text-muted-sf">api.tvmaze.com</small>
                </div>

                <a href="{{ route('register') }}" class="btn btn-accent btn-pill w-100">
                    Crear cuenta gratis
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
