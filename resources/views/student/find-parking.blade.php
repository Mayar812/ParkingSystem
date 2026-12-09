@extends('student.layout')

@section('title', 'Find Parking')

@section('page')
<style>
    .search-box { position: relative; margin-bottom: 22px; }
    .search-box svg { position: absolute; left: 24px; top: 50%; transform: translateY(-50%); color: #0c2a4a; }
    .search-box input { width: 100%; height: 60px; padding: 0 24px 0 66px; border: 2px solid #e1e6ec;
                        border-radius: 30px; font-family: inherit; font-size: 18px; color: #0c2a4a; outline: none; background: #fff; }
    .search-box input:focus { border-color: #0e3466; }

    .chips { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 24px; }
    .chip { padding: 12px 26px; border-radius: 26px; background: #e9edf2; border: 2px solid #dde3ea;
            color: #0c2a4a; text-decoration: none; font-weight: 600; font-size: 16px; }
    .chip.active { background: #0e3466; border-color: #0e3466; color: #fff; }

    .grid-2 { display: grid; grid-template-columns: 1.3fr 1fr; gap: 28px; align-items: start; }
    .map { border-radius: 14px; overflow: hidden; background: #e4ecdc; }
    .map svg { display: block; width: 100%; height: auto; }

    .lots h2 { font-size: 22px; margin: 0 0 14px; }
    table { width: 100%; border-collapse: collapse; font-size: 17px; }
    th { background: #edf0f4; color: #5b6878; font-weight: 500; text-align: left; padding: 14px 16px; }
    td { padding: 16px; border-bottom: 1px solid #e1e6ec; background: #fff; }
    td.lot { font-weight: 700; }
    td.num { font-weight: 700; }
    .dot { display: inline-block; width: 12px; height: 12px; border-radius: 50%; margin-right: 8px; }
    .st-green { color: #1e8c4a; } .st-green .dot { background: #1e8c4a; }
    .st-amber { color: #b7860b; } .st-amber .dot { background: #b7860b; }
    .st-red   { color: #c0123c; } .st-red .dot { background: #c0123c; }

    .results { margin-top: 30px; }
    .results h2 { font-size: 22px; margin: 0 0 14px; }
    .space-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 14px; }
    .space-card .num { font-size: 24px; font-weight: 700; }
    .space-card .lot-name { color: #5b6878; font-size: 14px; margin: 2px 0 12px; }
    .badge { display: inline-block; padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: 600; }
    .badge.Available { background: #e3f3e8; color: #1e8c4a; }
    .badge.Reserved { background: #fbf0d8; color: #b7860b; }
    .badge.Unavailable { background: #fdecef; color: #c0123c; }
    .empty { text-align: center; color: #5b6878; padding: 26px; }

    @media (max-width: 1000px) { .grid-2 { grid-template-columns: 1fr; } }
</style>

<h1 class="page-title">Find Parking</h1>
<p class="page-sub">Search for an available parking space or lot for today.</p>

{{-- Search by space number or lot name (FR-03) --}}
<form method="GET" action="{{ route('student.find-parking') }}" class="search-box">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m20 20-4.8-4.8"/></svg>
    <input type="text" name="search" value="{{ $search }}" placeholder="Search by space number or lot name...">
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
            <rect x="282" y="120" width="26" height="26" rx="6" fill="#1565c0"/>
            <text x="295" y="140" text-anchor="middle" font-size="18" font-weight="bold" fill="#fff">P</text>

            @foreach ($lots as $lot)
                @if (isset($pins[$lot->lot_name]))
                    @php
                        [$x, $y] = $pins[$lot->lot_name];
                        $low = $statusOf($lot)[1] !== 'st-green';
                    @endphp
                    <a href="{{ route('student.find-parking', ['search' => $lot->lot_name]) }}">
                        <g class="pin">
                            <rect x="{{ $x }}" y="{{ $y }}" width="140" height="58" rx="8"
                                  fill="{{ $low ? '#fde7ea' : '#eef8f0' }}" stroke="{{ $low ? '#f3a6b4' : '#a8d8b4' }}" stroke-width="2"/>
                            <path d="M{{ $x + 26 }} {{ $y + 46 }} c-10 -12 -14 -18 -14 -24 a14 14 0 0 1 28 0 c0 6 -4 12 -14 24z"
                                  fill="{{ $low ? '#e8194b' : '#1e8c4a' }}"/>
                            <circle cx="{{ $x + 26 }}" cy="{{ $y + 22 }}" r="5" fill="#fff"/>
                            <text x="{{ $x + 48 }}" y="{{ $y + 26 }}" font-size="19" font-weight="bold" fill="#0c2a4a">{{ $lot->lot_name }}</text>
                            <text x="{{ $x + 48 }}" y="{{ $y + 46 }}" font-size="14" font-weight="600" fill="#0c2a4a">{{ $lot->available }} Available</text>
                        </g>
                    </a>
                @endif
            @endforeach
        </svg>
    </div>

    {{-- Lots with today's availability (FR-02) --}}
    <div class="lots">
        <h2>Available Lots (Today)</h2>
        <table>
            <tr><th>Lot</th><th>Total</th><th>Available</th><th>Status</th></tr>
            @forelse ($lots as $lot)
                @php [$label, $class] = $statusOf($lot); @endphp
                <tr>
                    <td class="lot">{{ $lot->lot_name }}</td>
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
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endif
@endsection