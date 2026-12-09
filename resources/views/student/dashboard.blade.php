@extends('student.layout')

@section('title', 'Student Dashboard')

@section('page')
<style>
    .head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; }
    .head .page-title { font-size: 28px; font-weight: 800; }
    .date-pill { display: flex; align-items: center; gap: 12px; background: var(--card); border: 1.5px solid var(--border);
                 border-radius: 30px; padding: 14px 24px; font-weight: 600; font-size: 16px; white-space: nowrap; }
    .cards { display: grid; grid-template-columns: 1fr 1fr; gap: 26px; margin-bottom: 34px; }
    .card-top { display: flex; justify-content: space-between; align-items: flex-start; }
    .icon-circle { width: 58px; height: 58px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
    .icon-green { background: var(--success-bg); color: var(--success); }
    .icon-amber { background: var(--warning-bg); color: var(--warning); }
    .card .title { font-size: 14px; margin: 14px 0 4px; }
    .card .title.green { color: var(--success); }
    .card-bottom { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; flex-wrap: wrap; }
    .big { font-size: 46px; font-weight: 700; color: var(--text); }
    .muted { color: var(--text-muted); font-size: 18px; }
    .red { color: var(--error); font-size: 18px; font-weight: 500; }
    .green-text { color: var(--success); font-size: 18px; font-weight: 500; }
    .badge { padding: 7px 16px; border-radius: 20px; font-weight: 600; font-size: 17px; }
    .badge-confirmed { background: var(--success-bg); color: var(--success); }
    .badge-checked { background: var(--navy-light); color: var(--navy); }
    /* Bottom row: Quick Actions box and banner start at the same top and have the same height */
    .bottom { display: grid; grid-template-columns: 1fr 1.05fr; gap: 26px; align-items: stretch; }
    .quick { display: flex; flex-direction: column; background: var(--card); border: 1px solid var(--border);
             border-radius: 14px; padding: 28px 30px; box-shadow: var(--shadow-card); }
    .quick h2 { font-size: 20px; font-weight: 700; margin: 0 0 16px; }
    .actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: auto; }
    .action { flex: 1 1 180px; display: flex; align-items: center; justify-content: center; gap: 10px;
              height: 48px; padding: 0 18px; border-radius: 24px; white-space: nowrap;
              font-size: 15px; font-weight: 600; text-decoration: none; }
    .action-red { background: var(--primary); color: var(--white); box-shadow: 0 6px 16px rgba(var(--primary-rgb), .25); }
    .action-red:hover { background: var(--primary-hover); }
    .action-white { background: var(--card); color: var(--text); border: 1.5px solid var(--border); }
    .action-white:hover { border-color: var(--navy); }
    .info { position: relative; background: var(--info-bg); border-radius: 14px; padding: 28px 30px; min-height: 240px; overflow: hidden; }
    .info h3 { font-size: 21px; margin: 0 0 14px; }
    .info p { font-size: 17px; line-height: 1.6; color: var(--text-muted); margin: 0; max-width: 300px; }
    .info svg.art { position: absolute; right: 12px; bottom: 0; }
    /* Banner drawing in LIMU colours */
    .art .car { fill: var(--blue); }
    .art .sign { fill: var(--navy); }
    .art .cloud { fill: var(--navy-light); }
    .art .bush { fill: var(--success); }
    .art .bush.light { opacity: .8; }
    @media (max-width: 1000px) {
        .cards, .bottom { grid-template-columns: 1fr; }
        .info svg.art { opacity: .35; }
    }
    /* Phones: 16px between the date chip and the first card */
    @media (max-width: 1000px) {
        .date-pill { margin-bottom: 16px; }
    }
    /* Phones: Quick Action buttons stacked */
    @media (max-width: 600px) {
        .actions { flex-direction: column; }
        .action { flex: none; }
    }
</style>

<div class="head">
    <div>
        <h1 class="page-title">{{ $greeting }}, {{ $firstName }}</h1>
        <p class="page-sub">Here's your parking overview for today.</p>
    </div>
    <div class="date-pill">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
        Today: {{ now()->format('D, M j, Y') }}
    </div>
</div>

<div class="cards">
    <div class="card">
        <div class="icon-circle icon-green">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11a2 2 0 0 1 2 2v5h-2v2h-3v-2H8v2H5v-2H3v-5a2 2 0 0 1 2-2zm2.1 0h9.8l-1.1-3.5H8.2zM6.5 16a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm11 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/></svg>
        </div>
        <div class="title green">Available Spaces Now</div>
        <div class="card-bottom">
            <span class="big">{{ $availableCount }}</span>
            <span class="muted">Free spaces for today</span>
        </div>
    </div>

    <div class="card">
        <div class="card-top">
            <div class="icon-circle icon-amber">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
            </div>
            @if ($reservation)
                <span class="badge {{ $reservation->status === 'Confirmed' ? 'badge-confirmed' : 'badge-checked' }}">{{ $reservation->status }}</span>
            @endif
        </div>
        <div class="title">My Reservation Today</div>
        <div class="card-bottom">
            @if ($reservation)
                <span class="big">{{ $reservation->space->space_number }}</span>
                @if ($reservation->status === 'Confirmed')
                    <span class="red">Check in by {{ $reservation->check_in_deadline->format('g:i A') }}</span>
                @else
                    <span class="green-text">Checked in at {{ $reservation->checked_in_at->format('g:i A') }}</span>
                @endif
            @else
                <span class="big">—</span>
                <span class="muted">No reservation yet</span>
            @endif
        </div>
    </div>
</div>

<div class="bottom">
    <div class="quick">
        <h2>Quick Actions</h2>
        <div class="actions">
            <a href="{{ route('student.find-parking') }}" class="action action-red">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m20 20-4.8-4.8"/></svg>
                Find Parking
            </a>
            <a href="#" class="action action-white">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                My Reservation
            </a>
        </div>
    </div>

    <div class="info">
        <h3>Same-Day Reservations Only</h3>
        <p>Reserve a space for today, and check in within 15 minutes, or your reservation will expire.</p>
        <svg class="art" width="230" height="190" viewBox="0 0 230 190">
            <ellipse cx="160" cy="58" rx="26" ry="10" class="cloud"/><ellipse cx="140" cy="62" rx="16" ry="8" class="cloud"/>
            <circle cx="40" cy="168" r="22" class="bush"/><circle cx="62" cy="160" r="18" class="bush light"/>
            <circle cx="212" cy="140" r="18" class="bush light"/><circle cx="200" cy="160" r="20" class="bush"/>
            <rect x="192" y="40" width="6" height="140" fill="#2d3e50"/>
            <rect x="170" y="10" width="50" height="50" rx="6" class="sign"/>
            <text x="195" y="48" text-anchor="middle" font-weight="bold" font-size="34" fill="#fff">P</text>
            <path d="M70 128 L86 98 Q90 90 100 90 L150 90 Q160 90 164 98 L180 128 Q186 130 186 138 L186 165 L64 165 L64 138 Q64 130 70 128 Z" class="car"/>
            <path d="M86 126 L97 102 Q99 98 104 98 L146 98 Q151 98 153 102 L164 126 Z" fill="#1f4f9a"/>
            <ellipse cx="84" cy="144" rx="9" ry="6" fill="#ffe27a"/><ellipse cx="166" cy="144" rx="9" ry="6" fill="#ffe27a"/>
            <rect x="104" y="146" width="42" height="7" rx="3" fill="#1f4f9a"/>
            <rect x="68" y="162" width="20" height="18" rx="4" fill="#1d2b3a"/><rect x="162" y="162" width="20" height="18" rx="4" fill="#1d2b3a"/>
            <rect x="0" y="178" width="230" height="12" class="bush"/>
        </svg>
    </div>
</div>
@endsection