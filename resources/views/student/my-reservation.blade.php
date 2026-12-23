@extends('student.layout')

@section('title', 'My Reservation')

@section('page')
<style>
    /* LIMU Design System: colours come from public/css/limu.css */
    .mr-title { font-size: 28px; font-weight: 800; margin: 0 0 6px; color: var(--text); }
    .mr-sub { color: var(--text-muted); font-size: 18px; margin: 0 0 22px; }
    .mr-box { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 28px 30px;
              box-shadow: var(--shadow-card); margin-bottom: 22px; }
    .mr-top { display: grid; grid-template-columns: auto 1fr 320px; gap: 30px; align-items: start; }
    .mr-car { width: 92px; height: 92px; border-radius: 12px; background: var(--success); color: var(--white);
              display: flex; align-items: center; justify-content: center; }
    .mr-head { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; margin-bottom: 10px; }
    .mr-head h2 { font-size: 20px; font-weight: 700; margin: 0; color: var(--text); }
    /* Status badge: same colours as the Student Dashboard */
    .badge { padding: 6px 16px; border-radius: 999px; font-weight: 600; font-size: 15px; }
    .badge-confirmed { background: var(--success-bg); color: var(--success); }
    .badge-checked { background: var(--navy-light); color: var(--navy); }
    .mr-row { display: grid; grid-template-columns: 30px 150px 1fr; align-items: center; padding: 9px 0; font-size: 16px; }
    .mr-row svg { color: var(--text-muted); }
    .mr-row span { color: var(--text-muted); }
    .mr-row strong { color: var(--text); }

    .mr-timer { border-radius: 14px; padding: 22px; text-align: center; }
    .mr-timer.pink { background: var(--error-bg); }
    .mr-timer.green { background: var(--success-bg); }
    .mr-timer .when { display: flex; align-items: center; justify-content: center; gap: 10px; font-size: 16px; font-weight: 600; margin-bottom: 10px; }
    .mr-timer.pink .when { color: var(--error); }
    .mr-timer.green .when { color: var(--success); }
    .clock { display: flex; justify-content: center; align-items: flex-start; gap: 10px; }
    .clock .num { font-size: 48px; font-weight: 800; color: var(--text); line-height: 1; }
    .clock .lbl { font-size: 14px; color: var(--text-muted); margin-top: 6px; }
    .clock .colon { font-size: 44px; font-weight: 800; line-height: 1; color: var(--text); }
    .parked { font-size: 40px; font-weight: 800; color: var(--text); margin: 6px 0; }
    .mr-timer small { display: block; margin-top: 14px; font-size: 13px; color: var(--text-muted); }

    .mr-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 30px; }
    .mr-actions.one { grid-template-columns: 1fr; }
    .mr-actions form { margin: 0; }
    .btn-red, .btn-outline { width: 100%; height: 56px; border-radius: 999px; cursor: pointer; font-family: inherit;
                             font-size: 18px; font-weight: 600; display: flex; align-items: center; justify-content: center;
                             gap: 12px; transition: all .2s ease; }
    .btn-red { background: var(--primary); color: var(--white); border: 0; box-shadow: 0 6px 16px rgba(var(--primary-rgb), .25); }
    .btn-red:hover { background: var(--primary-hover); transform: translateY(-2px); }
    .btn-outline { background: var(--card); color: var(--error); border: 1.5px solid var(--error); }
    .btn-outline:hover { background: var(--error-bg); }
    .btn-red:focus-visible, .btn-outline:focus-visible { outline: none; box-shadow: 0 0 0 4px var(--focus-ring); }

    .mr-important { display: flex; align-items: center; gap: 22px; background: var(--info-bg); border-radius: 12px; padding: 20px 30px; }
    .mr-important svg { flex-shrink: 0; color: var(--navy); }
    .mr-important strong { display: block; font-size: 17px; color: var(--text); margin-bottom: 4px; }
    .mr-important span { color: var(--text); font-size: 15px; }

    .msg { padding: 14px 18px; border-radius: 12px; margin-bottom: 18px; font-size: 15px; }
    .msg-success { background: var(--success-bg); color: var(--success); }
    .msg-error { background: var(--error-bg); color: var(--error); }

    .mr-empty { text-align: center; padding: 46px 26px; }
    .mr-empty h2 { font-size: 20px; font-weight: 700; margin: 0 0 10px; color: var(--text); }
    .mr-empty p { color: var(--text-muted); font-size: 16px; margin: 0 0 24px; }
    .mr-empty a { display: inline-block; padding: 14px 40px; border-radius: 999px; text-decoration: none;
                  background: var(--primary); color: var(--white); font-weight: 600; font-size: 16px; transition: background .2s ease; }
    .mr-empty a:hover { background: var(--primary-hover); }

    @media (max-width: 1100px) {
        .mr-top { grid-template-columns: 1fr; }
        .mr-actions { grid-template-columns: 1fr; gap: 16px; }
        .mr-row { grid-template-columns: 30px 130px 1fr; }
    }

    /* ================= Phone view (under 1000px), same sizes as the Dashboard ================= */
    @media (max-width: 1000px) {
        .mr-title { font-size: 22px; }
        .mr-sub { font-size: 13px; margin-bottom: 14px; }
        .mr-box { padding: 16px; }
        .mr-top { gap: 16px; }
        .mr-car { width: 56px; height: 56px; }
        .mr-car svg { width: 30px; height: 30px; }
        .mr-head h2 { font-size: 16px; }
        .badge { font-size: 12px; padding: 4px 10px; }
        .mr-row { font-size: 14px; padding: 6px 0; }
        .clock .num { font-size: 40px; }
        .clock .colon { font-size: 36px; }
        .parked { font-size: 32px; }
        .mr-actions { margin-top: 20px; }
        .btn-red, .btn-outline { height: 48px; font-size: 16px; }
        .mr-important { gap: 12px; padding: 12px 14px; }
        .mr-important svg { width: 22px; height: 22px; }
        .mr-important strong { font-size: 14px; }
        .mr-important span { font-size: 13px; }
        .mr-empty { padding: 28px 16px; }
    }
</style>

<h1 class="mr-title">My Reservation</h1>
<p class="mr-sub">View your current parking reservation for today.</p>

@if (session('success'))
    <div class="msg msg-success">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="msg msg-error">{{ $errors->first() }}</div>
@endif

@if ($reservation)
    @php $checkedIn = $reservation->status === 'Checked In'; @endphp

    <div class="mr-box">
        <div class="mr-top">
            <div class="mr-car">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="currentColor"><path d="M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11a2 2 0 0 1 2 2v5h-2v2h-3v-2H8v2H5v-2H3v-5a2 2 0 0 1 2-2zm2.1 0h9.8l-1.1-3.5H8.2zM6.5 16a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm11 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/></svg>
            </div>

            {{-- Reservation details (FR-07, FR-11) --}}
            <div>
                <div class="mr-head">
                    <h2>Current Reservation</h2>
                    <span class="badge {{ $checkedIn ? 'badge-checked' : 'badge-confirmed' }}">{{ $reservation->status }}</span>
                </div>
                <div class="mr-row">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>
                    <span>Parking Space:</span><strong>{{ $reservation->space->space_number }}</strong>
                </div>
                <div class="mr-row">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11a2 2 0 0 1 2 2v5h-2v2h-3v-2H8v2H5v-2H3v-5a2 2 0 0 1 2-2zm2.1 0h9.8l-1.1-3.5H8.2z"/></svg>
                    <span>Parking Lot:</span><strong>{{ $reservation->space->lot->lot_name }}</strong>
                </div>
                <div class="mr-row">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                    <span>Date:</span><strong>Today ({{ $reservation->reservation_date->format('D, M j, Y') }})</strong>
                </div>
                <div class="mr-row">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 7v5l3 2"/></svg>
                    <span>Reserved At:</span><strong>{{ $reservation->reserved_at->format('g:i A') }}</strong>
                </div>
            </div>

            {{-- Right box: countdown (FR-09) or parked --}}
            @if ($checkedIn)
                <div class="mr-timer green">
                    <div class="when">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 7v5l3 2"/></svg>
                        Checked in at {{ $reservation->checked_in_at->format('g:i A') }}
                    </div>
                    <div class="parked">Parked</div>
                    <small>Check out when you leave.</small>
                </div>
            @else
                <div class="mr-timer pink">
                    <div class="when">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 7v5l3 2"/></svg>
                        Check in by {{ $reservation->check_in_deadline->format('g:i A') }}
                    </div>
                    <div class="clock">
                        <div><div class="num" id="cd-min">{{ str_pad(intdiv($secondsLeft, 60), 2, '0', STR_PAD_LEFT) }}</div><div class="lbl">Minutes</div></div>
                        <div class="colon">:</div>
                        <div><div class="num" id="cd-sec">{{ str_pad($secondsLeft % 60, 2, '0', STR_PAD_LEFT) }}</div><div class="lbl">Seconds</div></div>
                    </div>
                    <small>Reservation expires if not checked in.</small>
                </div>
            @endif
        </div>

        {{-- Buttons --}}
        @if ($checkedIn)
            <div class="mr-actions one">
                <form method="POST" action="{{ route('student.check-out', $reservation) }}">
                    @csrf
                    <button type="submit" class="btn-red">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="m8 12 3 3 5-6"/></svg>
                        Check Out
                    </button>
                </form>
            </div>
        @else
            <div class="mr-actions">
                <form method="POST" action="{{ route('student.check-in', $reservation) }}">
                    @csrf
                    <button type="submit" class="btn-red">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="m8 12 3 3 5-6"/></svg>
                        Check In
                    </button>
                </form>
                <form method="POST" action="{{ route('student.cancel', $reservation) }}"
                      onsubmit="return confirm('Cancel your reservation for {{ $reservation->space->space_number }}?');">
                    @csrf
                    <button type="submit" class="btn-outline">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="m9 9 6 6M15 9l-6 6"/></svg>
                        Cancel Reservation
                    </button>
                </form>
            </div>
        @endif
    </div>

    <div class="mr-important">
        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 11v6M12 7.5v.5"/></svg>
        <div>
            <strong>Important</strong>
            <span>
                {{ $checkedIn
                    ? 'Check out when you leave so others can use the space. You can then reserve again.'
                    : 'Reservations expire if you do not check in within 15 minutes of reserving.' }}
            </span>
        </div>
    </div>

    @unless ($checkedIn)
        <script>
            // Countdown to the check-in deadline (seconds come from the server)
            let left = {{ $secondsLeft }};
            const minEl = document.getElementById('cd-min');
            const secEl = document.getElementById('cd-sec');
            const timer = setInterval(() => {
                left--;
                if (left <= 0) {
                    clearInterval(timer);
                    minEl.textContent = '00';
                    secEl.textContent = '00';
                    setTimeout(() => location.reload(), 1500);   // the server marks it Expired
                    return;
                }
                minEl.textContent = String(Math.floor(left / 60)).padStart(2, '0');
                secEl.textContent = String(left % 60).padStart(2, '0');
            }, 1000);
        </script>
    @endunless
@else
    {{-- No active reservation --}}
    <div class="mr-box mr-empty">
        @if ($last && $last->status === 'Expired')
            <h2>Your reservation expired</h2>
            <p>Space {{ $last->space->space_number }} was not checked in by {{ $last->check_in_deadline->format('g:i A') }}, so it was released for other students.</p>
        @elseif ($last && $last->status === 'Completed')
            <h2>You checked out</h2>
            <p>Space {{ $last->space->space_number }} was completed at {{ $last->checked_out_at?->format('g:i A') }}. You can reserve again.</p>
        @elseif ($last && $last->status === 'Cancelled')
            <h2>Reservation cancelled</h2>
            <p>You cancelled space {{ $last->space->space_number }}. You can reserve another space.</p>
        @else
            <h2>No reservation today</h2>
            <p>You don't have a parking reservation yet.</p>
        @endif
        <a href="{{ route('student.find-parking') }}">Find Parking</a>
    </div>

    <div class="mr-important">
        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 11v6M12 7.5v.5"/></svg>
        <div>
            <strong>Important</strong>
            <span>Reservations are for today only, and you can hold one reservation at a time.</span>
        </div>
    </div>
@endif
@endsection