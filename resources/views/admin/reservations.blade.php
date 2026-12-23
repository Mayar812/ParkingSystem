@extends('student.layout')

@section('title', 'Reservations')

@section('page')
@include('admin._header', ['tab' => 'reservations'])
<style>
    .chips { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
    .chip { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 999px;
            background: var(--card); border: 1.5px solid var(--border); color: var(--text); text-decoration: none;
            font-weight: 600; font-size: 14px; white-space: nowrap; transition: all .2s ease; }
    .chip:hover:not(.active) { background: var(--navy-light); border-color: var(--navy); }
    .chip.active { background: var(--navy); border-color: var(--navy); color: var(--white); }
    .chip .n { font-size: 12px; opacity: .75; }
    .time-late { color: var(--error); font-weight: 600; }

    @media (max-width: 1000px) {
        .chips { flex-wrap: nowrap; overflow-x: auto; margin: 0 -20px 12px; padding: 0 20px; scrollbar-width: none; }
        .chips::-webkit-scrollbar { display: none; }
        .chip { padding: 6px 12px; font-size: 12.5px; }
    }
</style>

{{-- Filter by status (with today's count) --}}
<div class="chips">
    <a href="{{ route('admin.reservations', array_filter(['search' => $search])) }}" class="chip {{ ! $status ? 'active' : '' }}">
        All <span class="n">{{ $counts->sum() }}</span>
    </a>
    @foreach (\App\Models\Reservation::STATUSES as $s)
        <a href="{{ route('admin.reservations', array_filter(['status' => $s, 'search' => $search])) }}" class="chip {{ $status === $s ? 'active' : '' }}">
            {{ $s }} <span class="n">{{ $counts->get($s, 0) }}</span>
        </a>
    @endforeach
</div>

<div class="toolbar">
    <form method="GET" action="{{ route('admin.reservations') }}" class="filters">
        <input type="search" name="search" value="{{ $search }}" class="field search"
               placeholder="Search student or space..." aria-label="Search student or space">
        @if ($status) <input type="hidden" name="status" value="{{ $status }}"> @endif
    </form>
</div>

<div class="card table-card">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Space</th>
                    <th>Reserved At</th>
                    <th>Check-in Deadline</th>
                    <th>Checked In</th>
                    <th>Checked Out</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reservations as $r)
                    <tr>
                        <td class="strong">{{ $r->student->full_name }}<span class="sub" style="font-weight:400">{{ $r->student->email }}</span></td>
                        <td class="strong">{{ $r->space->space_number }}<span class="sub" style="font-weight:400">{{ $r->space->lot->lot_name }}</span></td>
                        <td>{{ $r->reserved_at->format('g:i A') }}</td>
                        <td class="{{ $r->status === 'Expired' ? 'time-late' : '' }}">{{ $r->check_in_deadline?->format('g:i A') ?? '-' }}</td>
                        <td>{{ $r->checked_in_at?->format('g:i A') ?? '-' }}</td>
                        <td>{{ $r->checked_out_at?->format('g:i A') ?? ($r->cancelled_at ? 'Cancelled ' . $r->cancelled_at->format('g:i A') : '-') }}</td>
                        <td><span class="badge b-{{ str_replace(' ', '-', $r->status) }}">{{ $r->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">
                        {{ $search !== '' || $status ? 'No reservations match these filters.' : 'No reservations yet today.' }}
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('admin._pager', ['paginator' => $reservations])
</div>
@endsection
