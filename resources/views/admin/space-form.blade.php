@extends('student.layout')

@php $editing = $space->exists; @endphp

@section('title', $editing ? 'Edit Parking Space' : 'Add Parking Space')

@section('page')
@include('admin._styles')
<style>
    .back { display: inline-flex; align-items: center; gap: 6px; color: var(--text-muted); font-weight: 600; font-size: 14px;
            text-decoration: none; margin-bottom: 12px; }
    .back:hover { color: var(--navy); }
    .form-grid { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr); gap: 24px; align-items: start; }
    .form-card { padding: 24px; }
    .form-card h2 { font-size: 20px; font-weight: 700; margin: 0 0 20px; }
    .group { margin-bottom: 20px; }
    .group label, .group .label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; }
    .group .field { width: 100%; }
    .group .hint { font-size: 13px; color: var(--text-muted); margin: 6px 0 0 4px; }
    .group .error { font-size: 13px; color: var(--error); margin: 6px 0 0 4px; }
    .field.invalid { border-color: var(--error); }

    /* Available / Unavailable choice */
    .choice { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .choice label { display: flex; align-items: center; gap: 10px; margin: 0; padding: 12px 16px; cursor: pointer;
                    border: 1.5px solid var(--input-border); border-radius: 999px; font-weight: 600; transition: all .2s ease; }
    .choice input { accent-color: var(--navy); width: 18px; height: 18px; margin: 0; }
    .choice label:has(input:checked) { border-color: var(--navy); background: var(--navy-light); }
    .choice label:has(input:disabled) { opacity: .5; cursor: not-allowed; }

    .form-actions { display: flex; gap: 12px; justify-content: flex-end; padding-top: 4px; }

    .info-box { background: var(--info-bg); border-radius: 16px; padding: 18px 20px; }
    .info-box h3 { display: flex; align-items: center; gap: 8px; font-size: 15px; font-weight: 700; color: var(--info); margin: 0 0 8px; }
    .info-box ul { margin: 0; padding-left: 18px; font-size: 14px; line-height: 1.6; color: var(--text); }
    .warn-box { background: var(--warning-bg); color: var(--warning); border-radius: 12px; padding: 12px 16px; font-size: 14px;
                font-weight: 600; margin-bottom: 20px; }

    @media (max-width: 1000px) {
        .form-grid { grid-template-columns: 1fr; gap: 16px; }
        .form-card { padding: 16px; }
        .page-title { font-size: 22px; font-weight: 800; }
        .page-sub { font-size: 13px; margin-bottom: 16px; }
        .form-actions .btn { flex: 1; }
    }
    @media (max-width: 420px) { .choice { grid-template-columns: 1fr; } }
</style>

<a href="{{ route('admin.dashboard') }}" class="back">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg>
    Back to Parking Spaces
</a>
<h1 class="page-title" style="font-size:28px;font-weight:800">{{ $editing ? 'Edit Parking Space ' . $space->space_number : 'Add Parking Space' }}</h1>
<p class="page-sub">{{ $editing ? 'Change the space number, lot or status.' : 'Create a new parking space that students can reserve.' }}</p>

<div class="form-grid">
    <form method="POST" action="{{ $editing ? route('admin.spaces.update', $space) : route('admin.spaces.store') }}" class="card form-card" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif

        <h2>Space Details</h2>

        @if ($hasActive)
            <div class="warn-box">A student has an active reservation on this space, so it cannot be marked unavailable right now.</div>
        @endif

        <div class="group">
            <label for="space_number">Space Number</label>
            <input type="text" id="space_number" name="space_number" maxlength="10" required autocomplete="off"
                   value="{{ old('space_number', $space->space_number) }}" placeholder="e.g. A-81"
                   class="field @error('space_number') invalid @enderror" @error('space_number') aria-invalid="true" aria-describedby="space_number-error" @enderror>
            @error('space_number')
                <p class="error" id="space_number-error">{{ $message }}</p>
            @else
                <p class="hint">Lot letter, a dash and a number, for example A-81.</p>
            @enderror
        </div>

        <div class="group">
            <label for="lot_id">Parking Lot</label>
            <select id="lot_id" name="lot_id" required class="field @error('lot_id') invalid @enderror">
                <option value="" disabled @selected(! old('lot_id', $space->lot_id))>Select a parking lot</option>
                @foreach ($lots as $lot)
                    <option value="{{ $lot->lot_id }}" @selected((int) old('lot_id', $space->lot_id) === $lot->lot_id)>
                        {{ $lot->lot_name }} ({{ $lot->campus }})
                    </option>
                @endforeach
            </select>
            @error('lot_id') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="group">
            <span class="label" id="status-label">Status</span>
            @php $unavailable = (bool) old('is_unavailable', $space->is_unavailable); @endphp
            <div class="choice" role="radiogroup" aria-labelledby="status-label">
                <label><input type="radio" name="is_unavailable" value="0" @checked(! $unavailable)> Available</label>
                <label><input type="radio" name="is_unavailable" value="1" @checked($unavailable) @disabled($hasActive && ! $space->is_unavailable)> Unavailable</label>
            </div>
            @error('is_unavailable') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-white">Cancel</a>
            <button type="submit" class="btn btn-red">{{ $editing ? 'Save Changes' : 'Add Space' }}</button>
        </div>
    </form>

    <aside class="info-box">
        <h3>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.5v.01"/></svg>
            Good to know
        </h3>
        <ul>
            <li>Space numbers must be unique.</li>
            <li>Unavailable spaces cannot be reserved by students.</li>
            <li>A space with an active reservation cannot be removed or marked unavailable.</li>
            <li>A space with past reservations is marked unavailable instead of being removed, so its history is kept.</li>
        </ul>
    </aside>
</div>
@endsection
