@extends('layouts.app')

@section('title', $show['name'] ?? 'Detalle')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- Breadcrumb --}}
    <nav class="mb-3">
        <a href="{{ route('shows.index') }}" class="text-muted-sf text-decoration-none">Catálogo</a>
        @if (!empty($show['genres'][0]))
            <span class="text-muted-sf mx-2">/</span>
            <a href="{{ route('shows.index', ['genre' => $show['genres'][0]]) }}" class="text-muted-sf text-decoration-none">
                {{ $show['genres'][0] }}
            </a>
        @endif
        <span class="text-muted-sf mx-2">/</span>
        <span class="text-accent">{{ $show['name'] }}</span>
    </nav>

    <div class="row g-4">

        {{-- ── Columna izquierda: poster + acciones ── --}}
        <div class="col-md-3">
            @if (!empty($show['image']['original']))
                <img src="{{ $show['image']['original'] }}"
                     alt="{{ $show['name'] }}"
                     class="img-fluid rounded shadow border border-sf w-100 mb-3"
                     style="aspect-ratio:2/3;object-fit:cover;">
            @else
                <div class="poster-placeholder rounded mb-3"><i class="bi bi-tv"></i></div>
            @endif

            <div class="d-grid gap-2">
                @auth
                    <form action="{{ route('favorites.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="show_id" value="{{ $show['id'] }}">
                        <button class="btn btn-accent btn-pill w-100" type="submit"
                                @disabled(Auth::user()->hasFavorite($show['id']))>
                            <i class="bi {{ Auth::user()->hasFavorite($show['id']) ? 'bi-bookmark-heart-fill' : 'bi-plus' }}"></i>
                            {{ Auth::user()->hasFavorite($show['id']) ? 'En Mi Lista' : 'Agregar a Mi Lista' }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-accent btn-pill w-100">
                        <i class="bi bi-plus"></i> Agregar a Mi Lista
                    </a>
                @endauth

                <button class="btn btn-outline-sf btn-pill"
                        onclick="navigator.clipboard.writeText(window.location.href); this.innerText='Enlace copiado ✓'">
                    <i class="bi bi-share"></i> Compartir serie
                </button>

                <a href="{{ $show['url'] ?? 'https://www.tvmaze.com' }}" target="_blank"
                   class="btn btn-outline-sf btn-pill btn-sm">
                    <i class="bi bi-box-arrow-up-right"></i> Fuente: TVMaze API
                </a>
            </div>
        </div>

        {{-- ── Columna central: info ── --}}
        <div class="col-md-4">
            <h1 class="display-5 fw-bold mb-2">{{ $show['name'] }}</h1>

            <div class="d-flex flex-wrap gap-2 mb-3">
                @foreach ($show['genres'] ?? [] as $g)
                    <span class="badge-genre">{{ $g }}</span>
                @endforeach
                @if (!empty($show['status']))
                    <span class="badge {{ $show['status'] === 'Ended' ? 'status-ended' : 'status-ongoing' }} px-3 py-1">
                        {{ $show['status'] === 'Ended' ? 'Finalizada' : 'En curso' }}
                    </span>
                @endif
            </div>

            @if (!empty($show['rating']['average']))
                <div class="mb-3">
                    <span class="display-4 fw-bold text-accent">{{ number_format($show['rating']['average'], 1) }}</span>
                    <span class="text-muted-sf fs-5">/ 10</span>
                    <div class="text-muted-sf small">Rating según TVMaze</div>
                </div>
            @endif

            <table class="table table-borderless table-sm mb-3">
                <tbody>
                    <tr>
                        <td class="text-muted-sf small ps-0" style="width:120px;">Red de TV:</td>
                        <td class="text-white small">{{ $show['network']['name'] ?? $show['webChannel']['name'] ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted-sf small ps-0">Años:</td>
                        <td class="text-white small">
                            {{ !empty($show['premiered']) ? substr($show['premiered'], 0, 4) : '—' }}
                            @if (!empty($show['ended'])) – {{ substr($show['ended'], 0, 4) }}@endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted-sf small ps-0">Temporadas:</td>
                        <td class="text-white small">{{ count($seasons) }} temporada(s)</td>
                    </tr>
                    <tr>
                        <td class="text-muted-sf small ps-0">Episodios:</td>
                        <td class="text-white small">{{ count($show['_embedded']['episodes'] ?? []) }} episodios</td>
                    </tr>
                    <tr>
                        <td class="text-muted-sf small ps-0">País:</td>
                        <td class="text-white small">{{ $show['network']['country']['name'] ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted-sf small ps-0">Idioma:</td>
                        <td class="text-white small">{{ $show['language'] ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted-sf small ps-0">Duración:</td>
                        <td class="text-white small">~{{ $show['runtime'] ?? '—' }} min por episodio</td>
                    </tr>
                </tbody>
            </table>

            <h5 class="text-white mt-4 mb-2">Sinopsis</h5>
            <div class="summary text-muted-sf small">
                {!! $show['summary'] ?? '<p>Sin descripción disponible.</p>' !!}
            </div>
        </div>

        {{-- ── Columna derecha: tabs Episodios / Elenco ── --}}
        <div class="col-md-5">
            <ul class="nav nav-pills nav-fill mb-3 gap-2" id="showTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active w-100" id="tab-eps" data-bs-toggle="pill" data-bs-target="#pane-eps" type="button">
                        <i class="bi bi-list-ol me-1"></i> Episodios
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link w-100" id="tab-cast" data-bs-toggle="pill" data-bs-target="#pane-cast" type="button">
                        <i class="bi bi-people-fill me-1"></i> Elenco
                    </button>
                </li>
            </ul>

            <div class="tab-content panel-sf p-3">

                {{-- Episodios --}}
                <div class="tab-pane fade show active" id="pane-eps">
                    @if (empty($seasons))
                        <p class="text-muted-sf">No hay episodios disponibles.</p>
                    @else
                        {{-- Selector temporadas --}}
                        <div class="d-flex gap-2 mb-3 flex-wrap">
                            @foreach (array_keys($seasons) as $idx => $sn)
                                <button class="page-btn {{ $idx === 0 ? 'active' : '' }}"
                                        data-season="{{ $sn }}"
                                        onclick="document.querySelectorAll('[data-season]').forEach(b=>b.classList.remove('active'));this.classList.add('active');document.querySelectorAll('[data-season-pane]').forEach(p=>p.style.display='none');document.querySelector('[data-season-pane=\'{{ $sn }}\']').style.display='';">
                                    T{{ $sn }}
                                </button>
                            @endforeach
                        </div>

                        @foreach ($seasons as $sn => $eps)
                            <div data-season-pane="{{ $sn }}" style="{{ $loop->first ? '' : 'display:none;' }}">
                                <div class="table-responsive" style="max-height:480px;overflow-y:auto;">
                                    <table class="table table-borderless table-sm mb-0">
                                        <thead class="sticky-top" style="background:var(--sf-surface);">
                                            <tr class="text-muted-sf small" style="letter-spacing:.05em;">
                                                <th class="pe-2">#</th>
                                                <th>TÍTULO</th>
                                                <th>FECHA</th>
                                                <th>DUR</th>
                                                <th>RATING</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($eps as $ep)
                                                <tr class="border-top border-sf">
                                                    <td class="text-muted-sf small">{{ str_pad($ep['number'] ?? 0, 2, '0', STR_PAD_LEFT) }}</td>
                                                    <td>
                                                        <strong class="text-white small d-block">{{ $ep['name'] }}</strong>
                                                        <small class="text-muted-sf">{!! \Illuminate\Support\Str::limit(strip_tags($ep['summary'] ?? ''), 70) !!}</small>
                                                    </td>
                                                    <td class="text-muted-sf small text-nowrap">
                                                        {{ !empty($ep['airdate']) ? \Carbon\Carbon::parse($ep['airdate'])->isoFormat('DD MMM YYYY') : '—' }}
                                                    </td>
                                                    <td class="text-muted-sf small">{{ $ep['runtime'] ?? '—' }} min</td>
                                                    <td class="text-white small">
                                                        {{ !empty($ep['rating']['average']) ? number_format($ep['rating']['average'], 1) : '—' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                {{-- Elenco --}}
                <div class="tab-pane fade" id="pane-cast">
                    @php $cast = $show['_embedded']['cast'] ?? []; @endphp
                    @if (empty($cast))
                        <p class="text-muted-sf">No hay información de elenco.</p>
                    @else
                        <div class="row row-cols-2 row-cols-md-3 g-3">
                            @foreach (array_slice($cast, 0, 12) as $entry)
                                @php
                                    $person = $entry['person'] ?? [];
                                    $char   = $entry['character'] ?? [];
                                    $initials = collect(explode(' ', $person['name'] ?? ''))->map(fn($p)=>substr($p,0,1))->take(2)->implode('');
                                @endphp
                                <div class="col text-center">
                                    @if (!empty($person['image']['medium']))
                                        <img src="{{ $person['image']['medium'] }}"
                                             alt="{{ $person['name'] }}"
                                             class="rounded-circle mb-2 border border-sf"
                                             style="width:64px;height:64px;object-fit:cover;">
                                    @else
                                        <span class="avatar-circle md mb-2">{{ strtoupper($initials) }}</span>
                                    @endif
                                    <div class="small text-white text-truncate">{{ $person['name'] ?? '' }}</div>
                                    <div class="small text-muted-sf text-truncate">{{ $char['name'] ?? '' }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Footer técnico --}}
            <div class="panel-sf p-2 mt-3 text-muted-sf" style="font-size:.7rem;">
                <i class="bi bi-arrow-return-right text-accent"></i>
                TVMaze: <code class="text-accent-2">GET /shows/{{ $show['id'] }}?embed[]=cast&embed[]=episodes</code>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .nav-pills .nav-link {
        background: var(--sf-surface);
        color: var(--sf-text);
        border-radius: 8px;
        font-weight: 500;
    }
    .nav-pills .nav-link.active {
        background: var(--sf-accent) !important;
        color: #1A0D2E !important;
    }
</style>
@endpush
@endsection
