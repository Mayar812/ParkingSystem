@extends('student.layout')

@section('title', 'My Profile')

@section('page')
<style>
    /* LIMU Design System: colours come from public/css/limu.css */
    .pf-title { font-size: 28px; font-weight: 800; margin: 0 0 6px; color: var(--text); }
    .pf-sub { color: var(--text-muted); font-size: 18px; margin: 0 0 22px; }
    .pf-box { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 30px;
              box-shadow: var(--shadow-card); max-width: 760px; }
    .pf-head { display: flex; align-items: center; gap: 22px; margin-bottom: 26px; }
    .pf-avatar { width: 84px; height: 84px; border-radius: 50%; background: var(--navy-light); color: var(--navy); flex-shrink: 0;
                 display: flex; align-items: center; justify-content: center; }
    .pf-head h2 { margin: 0 0 4px; font-size: 20px; font-weight: 700; color: var(--text); }
    .pf-head span { color: var(--text-muted); font-size: 15px; }
    .pf-row { display: grid; grid-template-columns: 180px 1fr; padding: 14px 0; border-top: 1px solid var(--border); font-size: 16px; }
    .pf-row span { color: var(--text-muted); }
    .pf-row strong { color: var(--text); overflow-wrap: anywhere; }
    .pf-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-top: 24px; }
    .pf-stat { background: var(--bg); border-radius: 12px; padding: 18px; text-align: center; }
    .pf-stat b { display: block; font-size: 28px; font-weight: 800; color: var(--text); }
    .pf-stat small { color: var(--text-muted); font-size: 14px; }

    /* ================= Phone view (under 1000px), same sizes as the Dashboard ================= */
    @media (max-width: 1000px) {
        .pf-title { font-size: 22px; }
        .pf-sub { font-size: 13px; margin-bottom: 14px; }
        .pf-box { padding: 16px; }
        .pf-head { gap: 14px; margin-bottom: 16px; }
        .pf-avatar { width: 56px; height: 56px; }
        .pf-avatar svg { width: 28px; height: 28px; }
        .pf-head h2 { font-size: 16px; }
        .pf-row { font-size: 14px; padding: 10px 0; }
        .pf-stat { padding: 12px; }
        .pf-stat b { font-size: 22px; }
        .pf-stat small { font-size: 12px; }
    }
    @media (max-width: 700px) { .pf-row { grid-template-columns: 1fr; gap: 2px; } .pf-stats { grid-template-columns: 1fr; } }
</style>

<h1 class="pf-title">My Profile</h1>
<p class="pf-sub">Your account details.</p>

<div class="pf-box">
    <div class="pf-head">
        <div class="pf-avatar">
            <svg width="42" height="42" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-4.4 0-8 2.2-8 5v3h16v-3c0-2.8-3.6-5-8-5z"/></svg>
        </div>
        <div>
            <h2>{{ $user->full_name }}</h2>
            <span>{{ $user->role }}</span>
        </div>
    </div>

    <div class="pf-row"><span>Full name</span><strong>{{ $user->full_name }}</strong></div>
    <div class="pf-row"><span>University email</span><strong>{{ $user->email }}</strong></div>
    <div class="pf-row"><span>Role</span><strong>{{ $user->role }}</strong></div>
    <div class="pf-row"><span>Member since</span><strong>{{ \Illuminate\Support\Carbon::parse($user->created_at)->format('M j, Y') }}</strong></div>

    <div class="pf-stats">
        <div class="pf-stat"><b>{{ $counts['total'] }}</b><small>Total reservations</small></div>
        <div class="pf-stat"><b>{{ $counts['completed'] }}</b><small>Completed</small></div>
        <div class="pf-stat"><b>{{ $counts['expired'] }}</b><small>Expired</small></div>
    </div>
</div>
@endsection