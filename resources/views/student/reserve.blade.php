@extends('student.layout')

@section('title', 'Reserve Parking Space')

@section('page')
<style>
    .rp-title { font-size: 36px; font-weight: 700; margin: 0 0 6px; color: var(--on-surface, #003049); }
    .rp-sub { color: #5b6878; font-size: 18px; margin: 0 0 22px; }
    .rp-grid { display: grid; grid-template-columns: 1.15fr 1fr; gap: 26px; align-items: start; }
    .rp-box { background: #fff; border: 1px solid #e1e6ec; border-radius: 14px; padding: 26px;
              box-shadow: 0 4px 14px rgba(0,48,73,.06); }
    .rp-label { display: block; font-size: 19px; font-weight: 600; margin: 0 0 10px; color: var(--on-surface, #003049); }
    .rp-select { width: 100%; height: 58px; padding: 0 52px 0 22px; margin-bottom: 24px; cursor: pointer;
                 border: 2px solid #e1e6ec; border-radius: 29px; font-family: inherit; font-size: 18px;
                 color: var(--on-surface, #003049); appearance: none; -webkit-appearance: none;
                 background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='%23003049' stroke-width='3' stroke-linecap='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right 22px center; }
    .rp-select:hover, .rp-select:focus { border-color: var(--secondary, #0B335F); outline: none; }

    .rp-info { display: flex; gap: 14px; background: #dbe6f1; border-radius: 12px; padding: 20px 22px; margin-bottom: 24px; }
    .rp-info strong { display: block; font-size: 19px; margin-bottom: 8px; color: var(--on-surface, #003049); }
    .rp-info ul { margin: 0; padding-left: 18px; color: #2f4256; font-size: 16px; line-height: 1.6; }

    .rp-btn { width: 100%; height: 64px; border: 0; border-radius: 32px; cursor: pointer;
              background: var(--primary, #EC1847); color: #fff; font-family: inherit; font-size: 20px; font-weight: 600;
              box-shadow: 0 6px 16px rgba(236,24,71,.25); transition: all .2s; }
    .rp-btn:hover { filter: brightness(.93); transform: translateY(-2px); }
    .rp-btn:disabled { background: #c9d3dc; box-shadow: none; cursor: not-allowed; transform: none; }

    .rp-side h2 { font-size: 24px; margin: 0 0 18px; color: var(--on-surface, #003049); }
    .rp-bay { border-radius: 12px; overflow: hidden; margin-bottom: 18px; }
    .rp-bay svg { display: block; width: 100%; height: auto; }
    .rp-row { display: flex; align-items: center; gap: 16px; padding: 12px 4px; font-size: 18px; color: var(--on-surface, #003049); }
    .rp-row svg { flex-shrink: 0; color: #5b6878; }
    .rp-ok { color: var(--success, #1E8E4F); }
    .rp-bad { color: var(--primary, #EC1847); }
    .rp-note { color: #5b6878; font-size: 15px; margin: 12px 4px 0; }

    .msg { padding: 14px 18px; border-radius: 12px; margin-bottom: 18px; font-size: 16px; }
    .msg-error { background: #fdecef; color: #c0123c; }
    .rp-active { text-align: center; padding: 40px 26px; }
    .rp-active h2 { margin: 0 0 10px; color: var(--on-surface, #003049); }
    .rp-active p { color: #5b6878; font-size: 17px; margin: 0 0 24px; }
    .rp-link { display: inline-block; padding: 16px 36px; border-radius: 30px; text-decoration: none;
               background: var(--primary, #EC1847); color: #fff; font-weight: 600; font-size: 18px; }

    @media (max-width: 1000px) { .rp-grid { grid-template-columns: 1fr; } }
</style>

<h1 class="rp-title">Reserve Parking Space</h1>
<p class="rp-sub">Reserve an available parking space for today only.</p>

@if ($errors->any())
    <div class="msg msg-error">{{ $errors->first() }}</div>
@endif

@if ($active)
    {{-- FR-18: one active reservation per student --}}
    <div class="rp-box rp-active">
        <h2>You already have a reservation today</h2>
        <p>Space <strong>{{ $active->space->space_number }}</strong> ({{ $active->space->lot->lot_name }}) is {{ strtolower($active->status) }}.
           Check out or cancel it before reserving another space.</p>
        <a href="{{ route('student.reservation') }}" class="rp-link">Go to My Reservation</a>
    </div>
@else
<div class="rp-grid">
    {{-- Left: choose lot and space --}}
    <div class="rp-box">
        <form method="GET" action="{{ route('student.reserve') }}">
            <label class="rp-label" for="lot">Select Parking Lot</label>
            <select class="rp-select" id="lot" name="lot" onchange="this.form.submit()">
                @foreach ($lots as $lot)
                    <option value="{{ $lot->lot_id }}" @selected($lot->lot_id == $lotId)>{{ $lot->lot_name }}</option>
                @endforeach
            </select>

            <label class="rp-label" for="space">Select Parking Space</label>
            <select class="rp-select" id="space" name="space" onchange="this.form.submit()">
                @forelse ($spaces as $space)
                    <option value="{{ $space->space_id }}" @selected($selected && $space->space_id == $selected->space_id)>
                        {{ $space->space_number }}   (Available)
                    </option>
                @empty
                    <option value="">No available spaces in this lot</option>
                @endforelse
            </select>
        </form>

        <div class="rp-info">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#0B335F" stroke-width="2.4" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 7v10"/></svg>
            <div>
                <strong>Same-Day Reservation Only</strong>
                <ul>
                    <li>Reservation is for today only.</li>
                    <li>Check in within 15 minutes of reserving, or your reservation expires automatically.</li>
                </ul>
            </div>
        </div>

        <form method="POST" action="{{ route('student.reserve.store') }}">
            @csrf
            <input type="hidden" name="space_id" value="{{ $selected?->space_id }}">
            <button type="submit" class="rp-btn" @disabled(! $selected || $status !== 'Available')>Reserve Space</button>
        </form>
    </div>

    {{-- Right: selected space --}}
    <div>
        <div class="rp-box rp-side">
            <h2>Selected Space</h2>

            @if ($selected)
                <div class="rp-bay">
                    <svg viewBox="0 0 400 180">
                        <defs>
                            <linearGradient id="asphalt" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0" stop-color="#6f7378"/><stop offset="1" stop-color="#4d5156"/>
                            </linearGradient>
                        </defs>
                        <rect width="400" height="180" fill="url(#asphalt)"/>
                        <rect width="400" height="34" fill="#6aa84f"/>
                        <rect y="34" width="400" height="6" fill="#c9c9c9"/>
                        <polygon points="70,40 84,40 30,180 8,180" fill="#f4f4f4"/>
                        <polygon points="316,40 330,40 392,180 370,180" fill="#f4f4f4"/>
                        <text x="200" y="150" text-anchor="middle" font-family="Arial" font-weight="bold"
                              font-size="56" fill="#f4f4f4" opacity=".92">{{ $selected->space_number }}</text>
                    </svg>
                </div>

                <div class="rp-row">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>
                    {{ $selected->lot->lot_name }}
                </div>
                <div class="rp-row">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11a2 2 0 0 1 2 2v5h-2v2h-3v-2H8v2H5v-2H3v-5a2 2 0 0 1 2-2zm2.1 0h9.8l-1.1-3.5H8.2z"/></svg>
                    Space: {{ $selected->space_number }}
                </div>
                <div class="rp-row">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                    Today ({{ now()->format('D, M j, Y') }})
                </div>
                <div class="rp-row {{ $status === 'Available' ? 'rp-ok' : 'rp-bad' }}">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 7v10"/></svg>
                    Status: {{ $status }}
                </div>
            @else
                <p class="rp-note">No space selected. Choose a lot that has free spaces.</p>
            @endif
        </div>
        <p class="rp-note">Date and time are recorded automatically. No double booking.</p>
    </div>
</div>
@endif
@endsection