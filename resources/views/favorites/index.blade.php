@extends('layouts.app')

@section('title', 'Mi Lista')

@section('content')
<div class="container-fluid px-4 py-4">
    <h1 class="fw-bold mb-1">
        <i class="bi bi-bookmark-heart-fill text-accent"></i> Mi Lista
    </h1>
    <p class="text-muted-sf small mb-4">
        Las series que guardaste, {{ Auth::user()->name }} · {{ $favorites->total() }} en total
    </p>

    @if ($favorites->isEmpty())
        <div class="panel-sf p-5 text-center text-muted-sf">
            <i class="bi bi-bookmark fs-1 text-accent mb-2 d-block"></i>
            Aún no tienes favoritos. Explora el <a href="{{ route('shows.index') }}">catálogo</a>
            y agrega series con el botón <strong class="text-accent">+ Mi Lista</strong>.
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 row-cols-xl-8 g-3">
            @foreach ($favorites as $fav)
                <div class="col">
                    <div class="card-sf h-100 position-relative">
                        <form action="{{ route('favorites.destroy', $fav) }}" method="POST"
                              class="position-absolute top-0 end-0 m-2" style="z-index:2;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn btn-sm btn-outline-sf rounded-circle p-0 d-flex align-items-center justify-content-center"
                                    style="width:32px;height:32px;background:rgba(0,0,0,.6);border-color:transparent;"
                                    title="Quitar de Mi Lista">
                                <i class="bi bi-x-lg text-danger"></i>
                            </button>
                        </form>

                        <a href="{{ route('shows.show', $fav->show_id) }}" class="text-decoration-none">
                            @if ($fav->show_image)
                                <img src="{{ $fav->show_image }}" alt="{{ $fav->show_name }}" class="card-img-sf">
                            @else
                                <div class="poster-placeholder"><i class="bi bi-tv"></i></div>
                            @endif
                        </a>

                        <div class="p-2">
                            <a href="{{ route('shows.show', $fav->show_id) }}" class="text-decoration-none">
                                <strong class="d-block text-white text-truncate" style="font-size:.9rem;">{{ $fav->show_name }}</strong>
                            </a>
                            @if ($fav->show_rating)
                                <div class="mt-2">
                                    <span class="rating-pill"><i class="bi bi-star-fill"></i> {{ number_format($fav->show_rating, 1) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">{{ $favorites->links() }}</div>
    @endif
</div>
@endsection
