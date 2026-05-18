@php
    /** @var array $show */
    $id      = $show['id'] ?? null;
    $name    = $show['name'] ?? 'Sin título';
    $image   = $show['image']['medium'] ?? null;
    $rating  = $show['rating']['average'] ?? null;
    $genres  = $show['genres'] ?? [];
    $network = $show['network']['name'] ?? null;
    $year    = !empty($show['premiered']) ? substr($show['premiered'], 0, 4) : null;
@endphp
<div class="col">
    <div class="card-sf h-100 position-relative">
        @auth
            <form action="{{ route('favorites.store') }}" method="POST"
                  class="position-absolute top-0 end-0 m-2" style="z-index:2;">
                @csrf
                <input type="hidden" name="show_id" value="{{ $id }}">
                <button type="submit"
                        class="btn btn-sm btn-accent rounded-circle p-0 d-flex align-items-center justify-content-center"
                        style="width:32px;height:32px;"
                        @disabled(Auth::user()->hasFavorite($id))
                        title="Añadir a Mi Lista">
                    <i class="bi {{ Auth::user()->hasFavorite($id) ? 'bi-bookmark-heart-fill' : 'bi-bookmark-plus' }}"></i>
                </button>
            </form>
        @endauth

        <a href="{{ route('shows.show', $id) }}" class="text-decoration-none">
            @if ($image)
                <img src="{{ $image }}" alt="{{ $name }}" class="card-img-sf">
            @else
                <div class="poster-placeholder"><i class="bi bi-tv"></i></div>
            @endif
        </a>

        <div class="p-2">
            <a href="{{ route('shows.show', $id) }}" class="text-decoration-none">
                <strong class="d-block text-white text-truncate" style="font-size:.9rem;">{{ $name }}</strong>
            </a>
            <div class="text-muted-sf text-truncate" style="font-size:.75rem;">
                {{ implode(' · ', array_slice($genres, 0, 2)) ?: '—' }}
            </div>
            <div class="mt-2 d-flex align-items-center gap-2" style="font-size:.7rem;">
                @if ($rating)
                    <span class="rating-pill"><i class="bi bi-star-fill"></i> {{ number_format($rating, 1) }}</span>
                @endif
                <span class="text-muted-sf text-truncate">
                    {{ $network ?? '—' }}@if ($year) · {{ $year }}@endif
                </span>
            </div>
        </div>
    </div>
</div>
