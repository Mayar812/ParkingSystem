@extends('student.layout')

@section('title', 'Find Parking')

@section('page')
<style>
    .search-box { position: relative; margin-bottom: 22px; }
    .search-box svg { position: absolute; left: 24px; top: 50%; transform: translateY(-50%); color: var(--text); }
    .search-box input { width: 100%; height: 60px; padding: 0 24px 0 66px; border: 1.5px solid var(--input-border);
                        border-radius: 30px; font-family: inherit; font-size: 18px; color: var(--text); outline: none; background: var(--card); }
    .search-box input:focus { border-color: var(--navy); box-shadow: 0 0 0 4px var(--focus-ring); }

    .chips { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 24px; }
    .chip { padding: 12px 26px; border-radius: 26px; background: var(--card); border: 1.5px solid var(--border);
            color: var(--text); text-decoration: none; font-weight: 600; font-size: 16px; }
    .chip.active { background: var(--navy); border-color: var(--navy); color: var(--white); }

    .grid-2 { display: grid; grid-template-columns: 1.3fr 1fr; gap: 28px; align-items: start; }
    .grid-2 > * { min-width: 0; }
    .map { border-radius: 14px; overflow: hidden; background: #e4ecdc; }
    .map svg { display: block; width: 100%; height: auto; }
    .map .parking-sign { fill: var(--blue); }

    /* Map pins: green when available, red when low or full */
    .pin-box { fill: var(--success-bg); stroke: var(--success); stroke-opacity: .4; }
    .pin-icon { fill: var(--success); }
    .pin.low .pin-box { fill: var(--error-bg); stroke: var(--error); }
    .pin.low .pin-icon { fill: var(--error); }
    .pin-dot { fill: var(--white); }
    .pin-text { fill: var(--text); }

    .lots h2 { font-size: 22px; margin: 0 0 14px; }
    table { width: 100%; border-collapse: collapse; font-size: 17px; }
    th { background: var(--bg); color: var(--text-muted); font-weight: 500; text-align: left; padding: 14px 16px; }
    td { padding: 16px; border-bottom: 1px solid var(--border); background: var(--card); }
    td.lot { font-weight: 700; }
    td.num { font-weight: 700; }
    .dot { display: inline-block; width: 12px; height: 12px; border-radius: 50%; margin-right: 8px; }
    .st-green { color: var(--success); } .st-green .dot { background: var(--success); }
    .st-amber { color: var(--warning); } .st-amber .dot { background: var(--warning); }
    .st-red   { color: var(--error); }   .st-red .dot { background: var(--error); }

    /* Lot name opens the Reserve page with that lot selected */
    .fp-lot { color: inherit; text-decoration: none; }
    .fp-lot:hover { color: var(--navy); text-decoration: underline; }

    .results { margin-top: 30px; }
    .results h2 { font-size: 22px; margin: 0 0 14px; }
    .space-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 14px; }
    .space-card .num { font-size: 24px; font-weight: 700; }
    .space-card .lot-name { color: var(--text-muted); font-size: 14px; margin: 2px 0 12px; }
    .badge { display: inline-block; padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: 600; }
    .badge.Available { background: var(--success-bg); color: var(--success); }
    .badge.Reserved { background: var(--warning-bg); color: var(--warning); }
    .badge.Unavailable { background: var(--error-bg); color: var(--error); }
    .empty { text-align: center; color: var(--text-muted); padding: 26px; }

    /* Reserve button on available spaces (FR-04) */
    .fp-reserve { display: block; margin-top: 12px; padding: 10px; border-radius: 999px; text-align: center;
                  background: var(--primary); color: var(--white); text-decoration: none; font-weight: 600; font-size: 14px;
                  transition: background .2s ease; }
    .fp-reserve:hover { background: var(--primary-hover); }

    @media (max-width: 1000px) { .grid-2 { grid-template-columns: 1fr; } }

    /* Phone-only pieces, hidden on desktop */
    .map-pins, .lot-list { display: none; }

    /* ================= Phone view (under 1000px) ================= */
    @media (max-width: 1000px) {
        .page-title { font-size: 22px; font-weight: 800; }
        .page-sub { font-size: 13px; color: var(--text-muted); margin-bottom: 14px; }

        /* Search: 44px pill */
        .search-box { margin-bottom: 12px; }
        .search-box svg { left: 16px; width: 18px; height: 18px; }
        .search-box input { height: 44px; padding: 0 16px 0 42px; border-radius: 22px; font-size: 14px; }

        /* Chips: one row that scrolls sideways */
        .chips { flex-wrap: nowrap; gap: 8px; overflow-x: auto; margin: 0 -20px 14px; padding: 0 20px;
                 scrollbar-width: none; -webkit-overflow-scrolling: touch; }
        .chips::-webkit-scrollbar { display: none; }
        .chip { flex-shrink: 0; white-space: nowrap; padding: 8px 14px; border: 1px solid var(--border); border-radius: 999px;
                background: var(--card); color: var(--navy); font-size: 12.5px; font-weight: 600; }
        .chip.active { background: var(--navy); border-color: var(--navy); color: var(--white); }

        .grid-2 { gap: 16px; }

        /* Map: HTML pins over the drawing, sized in real pixels */
        .map { position: relative; border-radius: 16px; }
        .map .svg-pin { display: none; }
        .map-pins { display: block; position: absolute; inset: 0; }
        .map-pin { position: absolute; display: flex; align-items: center; gap: 5px; padding: 4px 8px 4px 6px;
                   background: var(--card); border: 1px solid var(--border); border-radius: 8px;
                   box-shadow: var(--shadow-card); color: var(--text); text-decoration: none; white-space: nowrap; }
        .map .map-pin-icon { flex-shrink: 0; width: 14px; height: 18px; color: var(--success); }
        .map-pin-icon circle { fill: var(--white); }
        .map-pin strong { display: block; font-size: 12px; font-weight: 700; line-height: 1.2; }
        .map-pin small { display: block; font-size: 10px; line-height: 1.2; }
        .map-pin.low { background: var(--error-bg); border-color: rgba(var(--primary-rgb), .3); }
        .map .map-pin.low .map-pin-icon { color: var(--error); }

        /* Lots: list card instead of the table */
        .lots { display: none; }
        .lot-list { display: block; padding: 0; border-radius: 16px; overflow: hidden; }
        .lot-list h2 { margin: 0; padding: 14px 16px; font-size: 14px; font-weight: 700; border-bottom: 1px solid var(--border); }
        .lot-row { display: flex; align-items: center; justify-content: space-between; gap: 12px;
                   padding: 12px 16px; border-bottom: 1px solid var(--border); }
        .lot-row:last-child { border-bottom: 0; }
        .lot-row strong { display: block; font-size: 14px; font-weight: 700; }
        .lot-row span { display: block; font-size: 12px; color: var(--text-muted); }
        .lot-row .lot-badge { flex-shrink: 0; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600;
                              background: var(--success-bg); color: var(--success); }
        .lot-row .lot-badge.low { background: var(--warning-bg); color: var(--warning); }
        .lot-list .empty { margin: 0; font-size: 13px; }

        .fp-reserve { padding: 8px; font-size: 13px; }
    }
</style>

<h1 class="page-title">Find Parking</h1>
<p class="page-sub">Search for an available parking space or lot for today.</p>

{{-- Search by space number or lot name (FR-03) --}}
<form method="GET" action="{{ route('student.find-parking') }}" class="search-box">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m20 20-4.8-4.8"/></svg>
    <input type="text" name="search" value="{{ $search }}" placeholder="Search by space number or lot name..."
           data-desktop-placeholder="Search by space number or lot name..." data-phone-placeholder="Space number or lot name...">
    @if ($campus) <input type="hidden" name="campus" value="{{ $campus }}"> @endif
</form>

{{-- Campus filter --}}
<div class="chips">
    <a href="{{ route('student.find-parking', array_filter(['search' => $search])) }}" class="chip {{ ! $campus ? 'active' : '' }}">All Lots</a>
    @foreach ($campuses as $c)
        <a href="{{ route('student.find-parking', array_filter(['campus' => $c, 'search' => $search])) }}"
           class="chip {{ $campus === $c ? 'active' : '' }}">{{ $c }}</a>
    @endforeach
</div>

@php
    // Where each lot's pin sits on the campus map
    $pins = ['Lot A' => [70, 60], 'Lot B' => [45, 200], 'Lot C' => [400, 100], 'Lot D' => [380, 225]];

    $statusOf = function ($lot) {
        if ($lot->available == 0) return ['Full', 'st-red'];
        if ($lot->total > 0 && $lot->available / $lot->total < 0.3) return ['Low Availability', 'st-amber'];
        return ['Available', 'st-green'];
    };

    // Phone view: lots that match the search (by lot name, or a matching space in the lot)
    $needle = mb_strtolower($search);
    $phoneLots = $search === '' ? $lots : $lots->filter(fn ($lot) =>
        str_contains(mb_strtolower($lot->lot_name), $needle) || $spaces->contains('lot_id', $lot->lot_id));

    // Phone view: "Low availability" when under 20% of the spaces are free
    $isLow = fn ($lot) => $lot->total == 0 || $lot->available / $lot->total < 0.2;
@endphp

<div class="grid-2">
    {{-- Campus map (static drawing, live numbers) --}}
    <div class="map card" style="padding:0">
        <svg viewBox="0 0 580 330">
            <rect width="580" height="330" fill="#e4ecdc"/>
            <rect x="20" y="20" width="120" height="70" rx="8" fill="#cfe0bd"/>
            <rect x="430" y="210" width="130" height="90" rx="8" fill="#cfe0bd"/>
            <rect x="60" y="250" width="110" height="60" rx="8" fill="#cfe0bd"/>
            <path d="M0 110 L580 70" stroke="#fff" stroke-width="22"/>
            <path d="M0 210 L580 180" stroke="#fff" stroke-width="18"/>
            <path d="M190 0 L250 330" stroke="#fff" stroke-width="18"/>
            <path d="M380 0 L350 330" stroke="#fff" stroke-width="16"/>
            <path d="M240 40 h70 v20 h20 v50 h-90 z" fill="#c7d3e3"/>
            <text x="285" y="85" text-anchor="middle" font-size="16" fill="#4a5a70">Library</text>
            <path d="M225 170 h60 v-20 h40 v60 h-20 v30 h-80 z" fill="#c7d3e3"/>
            <text x="270" y="200" text-anchor="middle" font-size="15" fill="#4a5a70">Main</text>
            <text x="270" y="218" text-anchor="middle" font-size="15" fill="#4a5a70">Building</text>
            <rect x="282" y="120" width="26" height="26" rx="6" class="parking-sign"/>
            <text x="295" y="140" text-anchor="middle" font-size="18" font-weight="bold" class="pin-dot">P</text>

            @foreach ($lots as $lot)
                @if (isset($pins[$lot->lot_name]))
                    @php
                        [$x, $y] = $pins[$lot->lot_name];
                        $low = $statusOf($lot)[1] !== 'st-green';
                    @endphp
                    <a href="{{ route('student.find-parking', ['search' => $lot->lot_name]) }}" class="svg-pin">
                        <g class="pin {{ $low ? 'low' : '' }}">
                            <rect x="{{ $x }}" y="{{ $y }}" width="140" height="58" rx="8" class="pin-box" stroke-width="2"/>
                            <path d="M{{ $x + 26 }} {{ $y + 46 }} c-10 -12 -14 -18 -14 -24 a14 14 0 0 1 28 0 c0 6 -4 12 -14 24z"
                                  class="pin-icon"/>
                            <circle cx="{{ $x + 26 }}" cy="{{ $y + 22 }}" r="5" class="pin-dot"/>
                            <text x="{{ $x + 48 }}" y="{{ $y + 26 }}" font-size="19" font-weight="bold" class="pin-text">{{ $lot->lot_name }}</text>
                            <text x="{{ $x + 48 }}" y="{{ $y + 46 }}" font-size="14" font-weight="600" class="pin-text">{{ $lot->available }} Available</text>
                        </g>
                    </a>
                @endif
            @endforeach
        </svg>

        {{-- Phone view: pins as small labels over the map (filtered by campus and search) --}}
        <div class="map-pins">
            @foreach ($phoneLots as $lot)
                @if (isset($pins[$lot->lot_name]))
                    @php [$x, $y] = $pins[$lot->lot_name]; @endphp
                    <a href="{{ route('student.find-parking', array_filter(['campus' => $campus, 'search' => $lot->lot_name])) }}"
                       class="map-pin {{ $isLow($lot) ? 'low' : '' }}"
                       style="left: {{ round($x / 580 * 100, 2) }}%; top: {{ round($y / 330 * 100, 2) }}%;">
                        <svg class="map-pin-icon" width="14" height="18" viewBox="0 0 24 30" fill="currentColor" aria-hidden="true">
                            <path d="M12 0C5.4 0 0 5.2 0 11.7 0 20.5 12 30 12 30s12-9.5 12-18.3C24 5.2 18.6 0 12 0z"/><circle cx="12" cy="11.5" r="4.5"/>
                        </svg>
                        <span>
                            <strong>{{ $lot->lot_name }}</strong>
                            <small>{{ $lot->available }} Available</small>
                        </span>
                    </a>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Lots with today's availability (FR-02) --}}
    <div class="lots">
        <h2>Available Lots (Today)</h2>
        <div class="table-scroll">
        <table>
            <tr><th>Lot</th><th>Total</th><th>Available</th><th>Status</th></tr>
            @forelse ($lots as $lot)
                @php [$label, $class] = $statusOf($lot); @endphp
                <tr>
                    <td class="lot"><a href="{{ route('student.reserve', ['lot' => $lot->lot_id]) }}" class="fp-lot">{{ $lot->lot_name }}</a></td>
                    <td>{{ $lot->total }}</td>
                    <td class="num">{{ $lot->available }}</td>
                    <td class="{{ $class }}"><span class="dot"></span>{{ $label }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">No lots found.</td></tr>
            @endforelse
        </table>
        </div>
    </div>

    {{-- Phone view: lots as a list card (filtered by campus and search) --}}
    <div class="lot-list card">
        <h2>Available Lots (Today)</h2>
        @forelse ($phoneLots as $lot)
            <div class="lot-row">
                <div>
                    <strong><a href="{{ route('student.reserve', ['lot' => $lot->lot_id]) }}" class="fp-lot">{{ $lot->lot_name }}</a></strong>
                    <span>{{ $lot->available }} of {{ $lot->total }} spaces free</span>
                </div>
                @if ($isLow($lot))
                    <span class="lot-badge low">Low availability</span>
                @else
                    <span class="lot-badge">Available</span>
                @endif
            </div>
        @empty
            <p class="empty">No lots found.</p>
        @endforelse
    </div>
</div>

{{-- Search results --}}
@if ($search !== '')
    <div class="results">
        <h2>Results for "{{ $search }}"</h2>
        @if ($spaces->isEmpty())
            <div class="card empty">Parking space not found.</div>
        @else
            <div class="space-grid">
                @foreach ($spaces as $space)
                    <div class="card space-card">
                        <div class="num">{{ $space->space_number }}</div>
                        <div class="lot-name">{{ $space->lot->lot_name }} · {{ $space->lot->campus }}</div>
                        <span class="badge {{ $space->status }}">{{ $space->status }}</span>
                        @if ($space->status === 'Available')
                            <a href="{{ route('student.reserve', ['space' => $space->space_id]) }}" class="fp-reserve">Reserve</a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endif

<script>
    // Shorter search placeholder on phones
    (function () {
        const input = document.querySelector('.search-box input[name="search"]');
        const phone = window.matchMedia('(max-width: 1000px)');
        function setPlaceholder() {
            input.placeholder = phone.matches ? input.dataset.phonePlaceholder : input.dataset.desktopPlaceholder;
        }
        setPlaceholder();
        phone.addEventListener('change', setPlaceholder);
    })();
</script>
@endsection