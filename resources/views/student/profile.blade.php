@extends('student.layout')

@section('title', 'My Profile')

@section('page')
<style>
    .pf-title { font-size: 36px; font-weight: 700; margin: 0 0 6px; color: var(--on-surface, #003049); }
    .pf-sub { color: #5b6878; font-size: 18px; margin: 0 0 22px; }
    .pf-box { background: #fff; border: 1px solid #e1e6ec; border-radius: 14px; padding: 30px;
              box-shadow: 0 4px 14px rgba(0,48,73,.06); max-width: 760px; }
    .pf-head { display: flex; align-items: center; gap: 22px; margin-bottom: 26px; }
    .pf-avatar { width: 84px; height: 84px; border-radius: 50%; background: #d9e4f0; color: var(--secondary, #0B335F);
                 display: flex; align-items: center; justify-content: center; }
    .pf-head h2 { margin: 0 0 4px; font-size: 26px; color: var(--on-surface, #003049); }
    .pf-head span { color: #5b6878; font-size: 17px; }
    .pf-row { display: grid; grid-template-columns: 180px 1fr; padding: 14px 0; border-top: 1px solid #e1e6ec; font-size: 18px; }
    .pf-row span { color: #5b6878; }
    .pf-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-top: 24px; }
    .pf-stat { background: #f5f6f8; border-radius: 12px; padding: 18px; text-align: center; }
    .pf-stat b { display: block; font-size: 30px; color: var(--on-surface, #003049); }
    .pf-stat small { color: #5b6878; font-size: 15px; }
    @media (max-width: 700px) { .pf-row { grid-template-columns: 1fr; } .pf-stats { grid-template-columns: 1fr; } }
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