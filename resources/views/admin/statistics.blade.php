@extends('student.layout')

@section('title', 'Parking Statistics')

@section('page')
@include('admin._header', ['tab' => 'statistics'])
@php
    $peak = max(1, $perHour->max());
    $peakHour = $perHour->max() > 0 ? $perHour->search($perHour->max()) : null;
    $hourLabel = fn ($h) => \Illuminate\Support\Carbon::today()->setHour($h)->format('g A');
@endphp
<style>
    .kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; margin-bottom: 24px; }
    .kpi { padding: 20px; }
    .kpi small { display: block; font-size: 14px; color: var(--text-muted); }
    .kpi strong { display: block; font-size: 30px; font-weight: 800; line-height: 1.25; }
    .kpi span { display: block; font-size: 13px; color: var(--text-muted); }

    .stats-grid { display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr); gap: 24px; margin-bottom: 24px; align-items: start; }
    .panel { padding: 20px; }
    .panel h2 { font-size: 18px; font-weight: 700; margin: 0 0 4px; }
    .panel .caption { font-size: 13px; color: var(--text-muted); margin: 0 0 16px; }

    /* Reservations per hour: one series, navy bars, 4px rounded tops, 2px gaps */
    .bars { display: flex; align-items: stretch; gap: 2px; height: 200px; border-bottom: 1px solid var(--input-border); }
    .bar-col { position: relative; flex: 1; display: flex; flex-direction: column; justify-content: flex-end; min-width: 0;
               cursor: default; outline: none; }
    .bar { width: 64%; margin: 0 auto; background: var(--navy); border-radius: 4px 4px 0 0; min-height: 0; transition: background .15s ease; }
    .bar-col:hover .bar, .bar-col:focus-visible .bar { background: var(--navy-active); }
    .bar-col:hover, .bar-col:focus-visible { background: var(--bg); border-radius: 4px 4px 0 0; }
    .bar-value { font-size: 12px; font-weight: 700; text-align: center; margin-bottom: 4px; color: var(--text); }
    /* Tooltip on hover / keyboard focus */
    .bar-col::after { content: attr(data-tip); position: absolute; bottom: calc(100% - 28px); left: 50%; z-index: 5;
                      transform: translate(-50%, -4px); opacity: 0; pointer-events: none; white-space: nowrap;
                      padding: 6px 10px; border-radius: 8px; background: var(--navy-dark); color: var(--white);
                      font-size: 12px; font-weight: 600; box-shadow: var(--shadow-card); transition: opacity .15s ease; }
    .bar-col:hover::after, .bar-col:focus-visible::after { opacity: 1; }
    .bar-axis { display: flex; gap: 2px; margin-top: 6px; }
    .bar-axis span { flex: 1; min-width: 0; text-align: center; font-size: 11px; color: var(--text-muted); white-space: nowrap; }
    .bar-axis span.skip { visibility: hidden; }

    details.table-view { margin-top: 14px; font-size: 14px; }
    details.table-view summary { cursor: pointer; color: var(--navy); font-weight: 600; }
    details.table-view table { margin-top: 10px; }

    /* Status breakdown: label, count, thin bar */
    .status-list { list-style: none; margin: 0; padding: 0; }
    .status-list li { display: grid; grid-template-columns: 110px 1fr 36px; align-items: center; gap: 12px; padding: 10px 0;
                      border-bottom: 1px solid var(--border); }
    .status-list li:last-child { border-bottom: 0; }
    .track { display: block; height: 8px; background: var(--bg); border-radius: 999px; overflow: hidden; }
    .fill { height: 100%; background: var(--navy); border-radius: 999px; }
    .status-list .count { text-align: right; font-weight: 700; }

    /* Per-lot occupancy meter */
    .meter { display: flex; align-items: center; gap: 10px; min-width: 140px; }
    .meter .track { flex: 1; }
    .meter b { font-size: 13px; width: 38px; text-align: right; }

    @media (max-width: 1000px) {
        .kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 16px; }
        .kpi { padding: 14px; }
        .kpi small { font-size: 12px; }
        .kpi strong { font-size: 22px; }
        .stats-grid { grid-template-columns: 1fr; gap: 16px; margin-bottom: 16px; }
        .panel { padding: 16px; }
        .bars { height: 160px; }
        .bar-value { font-size: 10px; }
        .bar-axis span { font-size: 10px; }
        .bar-axis span.odd { visibility: hidden; }
    }
</style>

{{-- Headline numbers for today (FR-16) --}}
<div class="kpis">
    <div class="card kpi">
        <small>Reservations Today</small>
        <strong>{{ $todayTotal }}</strong>
        <span>all statuses</span>
    </div>
    <div class="card kpi">
        <small>Occupancy Now</small>
        <strong>{{ $occupancy }}%</strong>
        <span>{{ $stats['reserved'] }} of {{ $stats['total'] - $stats['unavailable'] }} usable spaces</span>
    </div>
    <div class="card kpi">
        <small>Check-in Rate</small>
        <strong>{{ $checkInRate === null ? '-' : $checkInRate . '%' }}</strong>
        <span>checked in within 15 min</span>
    </div>
    <div class="card kpi">
        <small>Expired Today</small>
        <strong>{{ $byStatus['Expired'] }}</strong>
        <span>not checked in on time</span>
    </div>
</div>

<div class="stats-grid">
    <section class="card panel">
        <h2>Reservations per Hour (Today)</h2>
        <p class="caption">Number of reservations made in each hour{{ $peakHour !== null ? ' · busiest: ' . $hourLabel($peakHour) : '' }}</p>

        <div class="bars" role="img" aria-label="Bar chart of reservations per hour today. The table below has the same numbers.">
            @foreach ($perHour as $h => $n)
                <div class="bar-col" tabindex="0" data-tip="{{ $hourLabel($h) }}: {{ $n }} {{ Str::plural('reservation', $n) }}">
                    @if ($h === $peakHour) <div class="bar-value">{{ $n }}</div> @endif
                    <div class="bar" style="height: {{ round($n / $peak * 85, 1) }}%"></div>
                </div>
            @endforeach
        </div>
        <div class="bar-axis" aria-hidden="true">
            @foreach ($perHour as $h => $n)
                <span class="{{ $loop->index % 2 ? 'odd' : '' }}">{{ $hourLabel($h) }}</span>
            @endforeach
        </div>

        <details class="table-view">
            <summary>Show as table</summary>
            <div class="table-scroll">
                <table>
                    <thead><tr><th>Hour</th><th>Reservations</th></tr></thead>
                    <tbody>
                        @foreach ($perHour as $h => $n)
                            <tr><td>{{ $hourLabel($h) }}</td><td>{{ $n }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    </section>

    <section class="card panel">
        <h2>Reservations by Status</h2>
        <p class="caption">Today, {{ $todayTotal }} in total</p>
        <ul class="status-list">
            @foreach ($byStatus as $s => $n)
                <li>
                    <span><span class="badge b-{{ str_replace(' ', '-', $s) }}">{{ $s }}</span></span>
                    <span class="track" aria-hidden="true"><span class="fill" style="display:block;width: {{ $todayTotal ? round($n / $todayTotal * 100) : 0 }}%"></span></span>
                    <span class="count">{{ $n }}</span>
                </li>
            @endforeach
        </ul>
    </section>
</div>

<section class="card table-card">
    <div class="panel" style="padding-bottom:12px">
        <h2>Lots Right Now</h2>
        <p class="caption" style="margin:0">Occupancy = reserved ÷ usable spaces (total minus unavailable)</p>
    </div>
    <div class="table-scroll">
        <table>
            <thead>
                <tr><th>Lot</th><th>Total</th><th>Available</th><th>Reserved</th><th>Unavailable</th><th>Occupancy</th></tr>
            </thead>
            <tbody>
                @forelse ($lots as $lot)
                    @php
                        $usable = $lot->total - $lot->unavailable;
                        $pct = $usable ? round($lot->reserved / $usable * 100) : 0;
                    @endphp
                    <tr>
                        <td class="strong">{{ $lot->lot_name }}<span class="sub" style="font-weight:400">{{ $lot->campus }}</span></td>
                        <td>{{ $lot->total }}</td>
                        <td>{{ $lot->available }}</td>
                        <td>{{ $lot->reserved }}</td>
                        <td>{{ $lot->unavailable }}</td>
                        <td>
                            <div class="meter">
                                <span class="track" aria-hidden="true"><span class="fill" style="display:block;width: {{ $pct }}%"></span></span>
                                <b>{{ $pct }}%</b>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">No parking lots yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
