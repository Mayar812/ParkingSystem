{{-- Admin dashboard header: title, today's date, messages, 4 stat cards and tabs (UI 07) --}}
@include('admin._styles')

<div class="head">
    <div>
        <h1 class="page-title">Admin Dashboard</h1>
        <p class="page-sub">Manage parking spaces and follow today's reservations.</p>
    </div>
    <div class="date-pill">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
        Today: {{ now()->format('D, M j, Y') }}
    </div>
</div>

@include('admin._alerts')

<div class="stat-cards">
    <div class="card stat">
        <span class="icon-circle ic-navy">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9.5 17V7h3.5a3 3 0 0 1 0 6H9.5"/></svg>
        </span>
        <div><small>Total Spaces</small><strong>{{ $stats['total'] }}</strong></div>
    </div>
    <div class="card stat">
        <span class="icon-circle ic-green">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
        </span>
        <div><small>Available</small><strong>{{ $stats['available'] }}</strong></div>
    </div>
    <div class="card stat">
        <span class="icon-circle ic-amber">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
        </span>
        <div><small>Reserved</small><strong>{{ $stats['reserved'] }}</strong></div>
    </div>
    <div class="card stat">
        <span class="icon-circle ic-red">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M5.6 5.6l12.8 12.8"/></svg>
        </span>
        <div><small>Unavailable</small><strong>{{ $stats['unavailable'] }}</strong></div>
    </div>
</div>

<nav class="tabs" aria-label="Admin sections">
    <a href="{{ route('admin.dashboard') }}" class="{{ $tab === 'spaces' ? 'active' : '' }}" @if ($tab === 'spaces') aria-current="page" @endif>Parking Spaces</a>
    <a href="{{ route('admin.reservations') }}" class="{{ $tab === 'reservations' ? 'active' : '' }}" @if ($tab === 'reservations') aria-current="page" @endif>Reservations</a>
    <a href="{{ route('admin.statistics') }}" class="{{ $tab === 'statistics' ? 'active' : '' }}" @if ($tab === 'statistics') aria-current="page" @endif>Parking Statistics</a>
</nav>
