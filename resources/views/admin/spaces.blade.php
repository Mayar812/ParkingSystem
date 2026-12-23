@extends('student.layout')

@section('title', 'Admin Dashboard')

@section('page')
@include('admin._header', ['tab' => 'spaces'])

<div class="toolbar">
    {{-- Filters: space number, lot, status --}}
    <form method="GET" action="{{ route('admin.dashboard') }}" class="filters" id="filter-form">
        <input type="search" name="search" value="{{ $search }}" class="field search"
               placeholder="Search space number..." aria-label="Search space number">
        <select name="lot" class="field" aria-label="Parking lot" onchange="this.form.submit()">
            <option value="">All Lots</option>
            @foreach ($lots as $lot)
                <option value="{{ $lot->lot_id }}" @selected($lotId === $lot->lot_id)>{{ $lot->lot_name }}</option>
            @endforeach
        </select>
        <select name="status" class="field" aria-label="Status" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            @foreach (['Available', 'Reserved', 'Unavailable'] as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </form>

    <div class="toolbar-actions">
        <button type="submit" form="remove-form" class="btn btn-outline-red" id="remove-btn" disabled>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
            Remove<span id="remove-count"></span>
        </button>
        <a href="{{ route('admin.spaces.create') }}" class="btn btn-red">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            Add Space
        </a>
    </div>
</div>

{{-- Remove form: the checkboxes in the table belong to it (FR-12, FR-13) --}}
<form method="POST" action="{{ route('admin.spaces.destroy') }}" id="remove-form">
    @csrf
    @method('DELETE')
    <input type="hidden" name="search" value="{{ $search }}">
    <input type="hidden" name="lot" value="{{ $lotId }}">
    <input type="hidden" name="status" value="{{ $status }}">
</form>

<div class="card table-card">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th style="width:48px"><input type="checkbox" class="check" id="check-all" aria-label="Select all spaces on this page"></th>
                    <th>Space Number</th>
                    <th>Parking Lot</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($spaces as $space)
                    @php
                        $state = $space->is_unavailable ? 'Unavailable' : ($space->is_reserved ? 'Reserved' : 'Available');
                    @endphp
                    <tr>
                        <td><input type="checkbox" class="check row-check" name="ids[]" value="{{ $space->space_id }}" form="remove-form"
                                   aria-label="Select {{ $space->space_number }}"></td>
                        <td class="strong">{{ $space->space_number }}</td>
                        <td>{{ $space->lot->lot_name }}<span class="sub">{{ $space->lot->campus }}</span></td>
                        <td><span class="st st-{{ $state }}">{{ $state }}</span></td>
                        <td>{{ $space->updated_at?->format('M j, g:i A') ?? '-' }}</td>
                        <td class="actions">
                            <a href="{{ route('admin.spaces.edit', $space) }}" class="btn btn-white btn-sm">Edit</a>
                            {{-- FR-14: Available ⇄ Unavailable (not while a student holds the space) --}}
                            <form method="POST" action="{{ route('admin.spaces.status', $space) }}">
                                @csrf
                                @method('PATCH')
                                @if ($space->is_unavailable)
                                    <button type="submit" class="btn btn-white btn-sm">Mark Available</button>
                                @else
                                    <button type="submit" class="btn btn-white btn-sm" @disabled($space->is_reserved)
                                            @if ($space->is_reserved) title="Reserved now: wait until the student checks out" @endif>Mark Unavailable</button>
                                @endif
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">No parking spaces match these filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('admin._pager', ['paginator' => $spaces])
</div>

<script>
    (function () {
        const all = document.getElementById('check-all');
        const rows = Array.from(document.querySelectorAll('.row-check'));
        const btn = document.getElementById('remove-btn');
        const count = document.getElementById('remove-count');

        function sync() {
            const n = rows.filter(r => r.checked).length;
            btn.disabled = n === 0;
            count.textContent = n ? ' (' + n + ')' : '';
            all.checked = n > 0 && n === rows.length;
            all.indeterminate = n > 0 && n < rows.length;
        }
        all.addEventListener('change', function () { rows.forEach(r => r.checked = all.checked); sync(); });
        rows.forEach(r => r.addEventListener('change', sync));
        sync();

        document.getElementById('remove-form').addEventListener('submit', function (e) {
            const n = rows.filter(r => r.checked).length;
            if (!confirm('Remove ' + n + ' space(s)? Spaces with past reservations will be marked unavailable instead.')) e.preventDefault();
        });
    })();
</script>
@endsection
