@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
<div class="container-fluid px-4 py-4">

    <h1 class="fw-bold mb-1">
        Catálogo de Series
        @if ($genre)
            <small class="text-accent fs-5">— {{ str_replace('-', ' ', $genre) }}</small>
        @endif
        @if ($network)
            <small class="text-accent fs-5">— {{ $network }}</small>
        @endif
    </h1>
    <p class="text-muted-sf small mb-4">
        Mostrando {{ count($shows) }} resultado(s) — datos desde TVMaze API
    </p>

    {{-- Barra de filtros --}}
    <form method="GET" action="{{ route('shows.index') }}" class="panel-sf p-3 mb-4 d-flex flex-wrap align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <small class="text-muted-sf">Ordenar:</small>
            <select name="sort" class="form-select form-select-sm form-select-sf" onchange="this.form.submit()">
                <option value="rating" @selected($sort === 'rating')>Más populares</option>
                <option value="name"   @selected($sort === 'name')>Nombre</option>
                <option value="newest" @selected($sort === 'newest')>Más recientes</option>
            </select>
        </div>

        <div class="d-flex align-items-center gap-2">
            <small class="text-muted-sf">Género:</small>
            <select name="genre" class="form-select form-select-sm form-select-sf" onchange="this.form.submit()">
                <option value="">Todos</option>
                @foreach (['Drama','Comedy','Thriller','Science-Fiction','Horror','Action','Crime','Mystery','Romance','Family'] as $g)
                    <option value="{{ $g }}" @selected($genre === $g)>{{ $g }}</option>
                @endforeach
            </select>
        </div>

        <div class="d-flex align-items-center gap-2">
            <small class="text-muted-sf">Estado:</small>
            <select name="status" class="form-select form-select-sm form-select-sf" onchange="this.form.submit()">
                <option value="">Todos</option>
                <option value="Running" @selected($status === 'Running')>En curso</option>
                <option value="Ended"   @selected($status === 'Ended')>Finalizadas</option>
            </select>
        </div>

        <div class="d-flex align-items-center gap-2">
            <small class="text-muted-sf">Red:</small>
            <select name="network" class="form-select form-select-sm form-select-sf" onchange="this.form.submit()">
                <option value="">Todas</option>
                @foreach (['HBO','Netflix','AMC','FX','Showtime','BBC One','CBS','NBC'] as $n)
                    <option value="{{ $n }}" @selected($network === $n)>{{ $n }}</option>
                @endforeach
            </select>
        </div>

        <a href="{{ route('shows.index') }}" class="btn btn-outline-sf btn-sm ms-auto btn-pill">
            <i class="bi bi-x-circle"></i> Limpiar
        </a>
    </form>

    {{-- Grid --}}
    @if (empty($shows))
        <div class="panel-sf p-5 text-center text-muted-sf">
            <i class="bi bi-search fs-1 text-accent mb-2 d-block"></i>
            No se encontraron series con los filtros seleccionados.
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 row-cols-xl-8 g-3">
            @foreach ($shows as $show)
                @include('shows._card', ['show' => $show])
            @endforeach
        </div>

        {{-- Paginación numerada --}}
        <nav class="mt-4 d-flex justify-content-start align-items-center gap-2 flex-wrap">
            @if ($page > 1)
                <a class="page-btn" href="{{ route('shows.index', array_merge(request()->query(), ['page' => $page - 1])) }}">
                    ← Anterior
                </a>
            @endif

            @for ($p = max(1, $page - 1); $p <= $page + 1; $p++)
                <a class="page-btn {{ $p === $page ? 'active' : '' }}"
                   href="{{ route('shows.index', array_merge(request()->query(), ['page' => $p])) }}">
                    {{ $p }}
                </a>
            @endfor

            <span class="text-muted-sf small mx-2">…</span>

            <a class="page-btn" href="{{ route('shows.index', array_merge(request()->query(), ['page' => $page + 1])) }}">
                Siguiente →
            </a>
        </nav>
    @endif
</div>
@endsection
