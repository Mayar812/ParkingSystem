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
    /* Bottom row: Quick Actions 40%, banner 60%; the banner is as tall as the Quick Actions block */
    .bottom { display: grid; grid-template-columns: 2fr 3fr; gap: 24px; align-items: stretch; }
    .quick h2 { font-size: 20px; font-weight: 700; line-height: 1.2; color: var(--navy); margin: 0 0 16px; }
    /* Buttons stacked on every screen size, full width of the column */
    .actions { display: flex; flex-direction: column; gap: 12px; }
    .action { position: relative; display: flex; align-items: center; justify-content: center;
              width: 100%; height: 48px; padding: 0 52px; border-radius: 999px; white-space: nowrap;
              font-size: 15px; font-weight: 600; text-decoration: none; }
    /* Icon 20px from the left edge; the text stays centred */
    .action svg { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); }
    .action-red { background: var(--primary); color: var(--white); }
    .action-red:hover { background: var(--primary-hover); }
    .action-white { background: var(--card); color: var(--navy); border: 1.5px solid var(--input-border); }
    .action-white:hover { border-color: var(--navy); }
    .actions .action, .actions .action:hover { box-shadow: none; }
    /* Compact banner: text on the left (max 55%), drawing bottom right */
    .info { position: relative; background: var(--info-bg); border-radius: 14px; padding: 20px 24px; overflow: hidden; }
    .info h3, .info p { position: relative; z-index: 1; max-width: 55%; }
    .info h3 { font-size: 16px; font-weight: 700; line-height: 1.3; margin: 0 0 6px; }
    .info p { font-size: 13.5px; font-weight: 400; line-height: 1.5; color: var(--text-muted); margin: 0;
              display: -webkit-box; -webkit-line-clamp: 3; line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    /* The drawing scales with the banner height */
    .info svg.art { position: absolute; right: 12px; bottom: 0; height: calc(100% - 12px); width: auto; aspect-ratio: 230 / 190; }
    /* Banner drawing in LIMU colours */
    .art .car { fill: var(--blue); }
    .art .sign { fill: var(--navy); }
    .art .cloud { fill: var(--navy-light); }
    .art .bush { fill: var(--success); }
    .art .bush.light { opacity: .8; }
    /* Phone-only pieces, hidden on desktop */
    .res-lot, .info-icon { display: none; }

    /* ================= Phone view (under 1000px) ================= */
    @media (max-width: 1000px) {
        .cards, .bottom { grid-template-columns: 1fr; }

        /* Title, subtitle, date chip under the subtitle */
        .head { flex-direction: column; align-items: flex-start; gap: 0; }
        .head .page-title { font-size: 22px; font-weight: 800; }
        .head .page-sub { font-size: 13px; color: var(--text-muted); margin: 0 0 12px; }
        .date-pill { gap: 6px; padding: 6px 12px; border-width: 1px; font-size: 12px; font-weight: 600; margin-bottom: 16px; }
        .date-pill svg { width: 14px; height: 14px; }

        .cards { gap: 12px; margin-bottom: 20px; }
        .cards .card { padding: 16px; }

        /* Available Spaces: icon left, label / number / caption stacked on the right */
        .card-avail { display: grid; grid-template-columns: 48px 1fr; column-gap: 14px; align-items: center; }
        .card-avail .card-bottom { display: contents; }
        .card-avail .icon-circle { grid-column: 1; grid-row: 1 / span 3; width: 48px; height: 48px; }
        .card-avail .icon-circle svg { width: 24px; height: 24px; }
        .card-avail .title, .card-avail .big, .card-avail .muted { grid-column: 2; }
        .card-avail .title { margin: 0; font-size: 12px; }
        .card-avail .big { font-size: 28px; font-weight: 800; line-height: 1.15; }
        .card-avail .muted { font-size: 12px; }

        /* My Reservation: icon + title + badge on top, space number + lot / deadline below */
        .card-res { display: grid; grid-template-columns: auto 1fr auto; column-gap: 12px; row-gap: 14px; align-items: center;
                    grid-template-areas: "icon title badge" "num num meta"; }
        .card-res .card-top, .card-res .card-bottom { display: contents; }
        .card-res .icon-circle { grid-area: icon; width: 40px; height: 40px; }
        .card-res .icon-circle svg { width: 20px; height: 20px; }
        .card-res .title { grid-area: title; margin: 0; font-size: 14px; font-weight: 600; }
        .card-res .badge { grid-area: badge; justify-self: end; padding: 4px 10px; font-size: 12px; }
        .card-res .big { grid-area: num; font-size: 28px; font-weight: 800; line-height: 1.15; }
        .card-res .res-meta { grid-area: meta; text-align: right; }
        .card-res .res-lot { display: block; font-size: 12px; color: var(--text-muted); }
        .card-res .res-meta .red, .card-res .res-meta .green-text { display: block; font-size: 13px; font-weight: 700; }
        .card-res .res-meta .muted { font-size: 12px; }

        /* Quick Actions: smaller title, 44px buttons without icons */
        .bottom { gap: 16px; }
        .quick h2 { font-size: 16px; margin-bottom: 12px; }
        .action { height: 44px; padding: 0 20px; }
        .action svg { display: none; }

        /* Banner becomes a compact info box */
        .info { display: flex; align-items: flex-start; gap: 10px; border-radius: 12px; padding: 12px 14px; }
        .info svg.art { display: none; }
        .info-icon { display: block; flex-shrink: 0; color: var(--navy); }
        .info h3, .info p { max-width: none; }
        .info h3 { font-size: 13px; font-weight: 700; margin: 0 0 2px; }
        .info p { display: block; font-size: 12px; -webkit-line-clamp: unset; line-clamp: none; }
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
    <div class="card card-avail">
        <div class="icon-circle icon-green">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11a2 2 0 0 1 2 2v5h-2v2h-3v-2H8v2H5v-2H3v-5a2 2 0 0 1 2-2zm2.1 0h9.8l-1.1-3.5H8.2zM6.5 16a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm11 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/></svg>
        </div>
        <div class="title green">Available Spaces Now</div>
        <div class="card-bottom">
            <span class="big">{{ $availableCount }}</span>
            <span class="muted">Free spaces for today</span>
        </div>
    </div>

    <div class="card card-res">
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
                <div class="res-meta">
                    <span class="res-lot">{{ $reservation->space->lot->lot_name }}</span>
                    @if ($reservation->status === 'Confirmed')
                        <span class="red">Check in by {{ $reservation->check_in_deadline->format('g:i A') }}</span>
                    @else
                        <span class="green-text">Checked in at {{ $reservation->checked_in_at->format('g:i A') }}</span>
                    @endif
                </div>
            @else
                <span class="big">—</span>
                <div class="res-meta">
                    <span class="muted">No reservation yet</span>
                </div>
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
            <a href="{{ route('student.reservation') }}" class="action action-white">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                My Reservation
            </a>
        </div>
    </div>

    <div class="info">
        <svg class="info-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M12 11v6M12 7.5v.01"/></svg>
        <div class="info-text">
            <h3>Same-Day Reservations Only</h3>
            <p>Reserve a space for today, and check in within 15 minutes, or your reservation will expire.</p>
        </div>
        <svg class="art" viewBox="0 0 230 190" aria-hidden="true">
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