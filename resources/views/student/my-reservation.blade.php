@extends('student.layout')

@section('title', 'My Reservation')

@section('page')
<style>
    .mr-title { font-size: 36px; font-weight: 700; margin: 0 0 6px; color: var(--on-surface, #003049); }
    .mr-sub { color: #5b6878; font-size: 18px; margin: 0 0 22px; }
    .mr-box { background: #fff; border: 1px solid #e1e6ec; border-radius: 14px; padding: 28px 30px;
              box-shadow: 0 4px 14px rgba(0,48,73,.06); margin-bottom: 22px; }
    .mr-top { display: grid; grid-template-columns: auto 1fr 320px; gap: 30px; align-items: start; }
    .mr-car { width: 92px; height: 92px; border-radius: 12px; background: var(--success, #1E8E4F); color: #fff;
              display: flex; align-items: center; justify-content: center; }
    .mr-head { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; margin-bottom: 10px; }
    .mr-head h2 { font-size: 24px; margin: 0; color: var(--on-surface, #003049); }
    .badge { padding: 6px 16px; border-radius: 20px; font-weight: 600; font-size: 17px; background: #e3f3e8; color: var(--success, #1E8E4F); }
    .mr-row { display: grid; grid-template-columns: 30px 150px 1fr; align-items: center; padding: 9px 0; font-size: 18px; }
    .mr-row svg { color: #5b6878; }
    .mr-row span { color: #5b6878; }
    .mr-row strong { color: var(--on-surface, #003049); }

    .mr-timer { border-radius: 14px; padding: 22px; text-align: center; }
    .mr-timer.pink { background: #fde7ea; }
    .mr-timer.green { background: #e3f3e8; }
    .mr-timer .when { display: flex; align-items: center; justify-content: center; gap: 10px; font-size: 17px; font-weight: 500; margin-bottom: 10px; }
    .mr-timer.pink .when { color: #9b0f2e; }
    .mr-timer.green .when { color: var(--success, #1E8E4F); }
    .clock { display: flex; justify-content: center; align-items: flex-start; gap: 10px; }
    .clock .num { font-size: 48px; font-weight: 800; color: #111; line-height: 1; }
    .clock .lbl { font-size: 16px; color: var(--on-surface, #003049); margin-top: 6px; }
    .clock .colon { font-size: 44px; font-weight: 800; line-height: 1; }
    .parked { font-size: 44px; font-weight: 800; color: var(--on-surface, #003049); margin: 6px 0; }
    .mr-timer small { display: block; margin-top: 14px; font-size: 14px; color: #6b4a52; }
    .mr-timer.green small { color: #2f5d40; }

    .mr-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 30px; }
    .mr-actions.one { grid-template-columns: 1fr; }
    .mr-actions form { margin: 0; }
    .btn-red, .btn-outline { width: 100%; height: 66px; border-radius: 33px; cursor: pointer; font-family: inherit;
                             font-size: 21px; font-weight: 600; display: flex; align-items: center; justify-content: center;
                             gap: 14px; transition: all .2s; }
    .btn-red { background: var(--primary, #EC1847); color: #fff; border: 0; box-shadow: 0 6px 16px rgba(236,24,71,.25); }
    .btn-red:hover { filter: brightness(.93); transform: translateY(-2px); }
    .btn-outline { background: #fff; color: var(--primary, #EC1847); border: 2px solid var(--primary, #EC1847); }
    .btn-outline:hover { background: #fdecef; }

    .mr-important { display: flex; align-items: center; gap: 22px; background: #dbe6f1; border-radius: 12px; padding: 20px 30px; }
    .mr-important strong { display: block; font-size: 20px; color: var(--on-surface, #003049); margin-bottom: 4px; }
    .mr-important span { color: #2f4256; font-size: 17px; }

    .msg { padding: 14px 18px; border-radius: 12px; margin-bottom: 18px; font-size: 16px; }
    .msg-success { background: #e3f3e8; color: var(--success, #1E8E4F); }
    .msg-error { background: #fdecef; color: #c0123c; }

    .mr-empty { text-align: center; padding: 46px 26px; }
    .mr-empty h2 { margin: 0 0 10px; color: var(--on-surface, #003049); }
    .mr-empty p { color: #5b6878; font-size: 17px; margin: 0 0 24px; }
    .mr-empty a { display: inline-block; padding: 16px 40px; border-radius: 30px; text-decoration: none;
                  background: var(--primary, #EC1847); color: #fff; font-weight: 600; font-size: 18px; }

    @media (max-width: 1100px) {
        .mr-top { grid-template-columns: 1fr; }
        .mr-actions { grid-template-columns: 1fr; gap: 16px; }
        .mr-row { grid-template-columns: 30px 130px 1fr; font-size: 16px; }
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
                    <span class="badge">{{ $reservation->status }}</span>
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
        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#0B335F" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 11v6M12 7.5v.5"/></svg>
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
        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#0B335F" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 11v6M12 7.5v.5"/></svg>
        <div>
            <strong>Important</strong>
            <span>Reservations are for today only, and you can hold one reservation at a time.</span>
        </div>
    </div>
@endif
@endsection