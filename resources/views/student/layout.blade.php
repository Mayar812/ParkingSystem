@extends('layout')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    body { background: #eef1f5; font-family: 'Plus Jakarta Sans', Arial, sans-serif; color: #0c2a4a; }
    .shell { display: grid; grid-template-columns: 300px 1fr; min-height: 100vh; }

    .sidebar { background: linear-gradient(180deg, #0e3466 0%, #0a1f3c 100%); color: #fff;
               padding: 26px 18px; display: flex; flex-direction: column; }
    .sidebar .brand { text-align: center; margin-bottom: 18px; }
    .sidebar .brand img { width: 220px; max-width: 100%; }
    .sidebar .brand div { font-size: 15px; margin-top: 8px; }
    .nav a { display: flex; align-items: center; gap: 16px; padding: 14px 22px; margin-bottom: 6px;
             color: rgba(255,255,255,.85); text-decoration: none; font-size: 18px; border-radius: 10px; }
    .nav a:hover { background: rgba(255,255,255,.08); }
    .nav a.active { background: rgba(255,255,255,.12); color: #fff; font-weight: 700; }
    .logout { margin-top: auto; }
    .logout button { display: flex; align-items: center; gap: 16px; width: 100%; padding: 14px 22px;
                     background: none; border: 0; color: rgba(255,255,255,.85); font-family: inherit;
                     font-size: 18px; cursor: pointer; border-radius: 10px; }
    .logout button:hover { background: rgba(255,255,255,.08); }

    .main { padding: 28px 40px 40px; }
    .page-title { font-size: 36px; font-weight: 700; margin: 0 0 6px; color: #0c2a4a; }
    .page-sub { color: #5b6878; font-size: 18px; margin: 0 0 24px; }
    .card { background: #fff; border: 1px solid #e1e6ec; border-radius: 14px; padding: 22px 26px;
            box-shadow: 0 4px 14px rgba(12,36,66,.06); }

    @media (max-width: 1000px) {
        .shell { grid-template-columns: 1fr; }
        .sidebar { padding: 18px; }
        .nav { display: flex; flex-wrap: wrap; }
        .logout { margin-top: 10px; }
        .main { padding: 20px; }
    }
        /* ---------- Hover effects (all student pages) ---------- */
    .card, .action, .chip, .nav a, .logout button, .date-pill, tr td, .search-box input {
        transition: all .2s ease;
    }
    /* Cards lift up */
    .card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(12,36,66,.12); border-color: #c9d6e3; }
    .map.card:hover { transform: none; }

    /* Sidebar links slide a little */
    .nav a:hover:not(.active) { padding-left: 28px; }

    /* Big buttons on the dashboard */
    .action:hover { transform: translateY(-2px); }
    .action-red:hover { box-shadow: 0 10px 22px rgba(232,25,75,.35); }
    .action-white:hover { box-shadow: 0 8px 18px rgba(12,36,66,.10); }

    /* Date pill */
    .date-pill:hover { border-color: #0e3466; }

    /* Campus filter chips */
    .chip:hover:not(.active) { background: #dbe6f1; border-color: #0e3466; }

    /* Search box */
    .search-box input:hover { border-color: #b8c6d6; }

    /* Lots table rows */
    tr:hover td { background: #f4f8fc; }
    tr:hover td.lot { color: #e8194b; }

    /* Map pins */
    .pin { cursor: pointer; transition: transform .2s ease; transform-box: fill-box; transform-origin: center; }
    .pin:hover { transform: scale(1.08); }
    .pin:hover rect { stroke-width: 3; }
</style>

<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/limu-logo.png') }}" alt="Libyan International University">
            <div>Parking Management System</div>
        </div>

        <nav class="nav">
            <a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V21h-6v-6H9v6H3z"/></svg>
                Dashboard
            </a>
            <a href="{{ route('student.find-parking') }}" class="{{ request()->routeIs('student.find-parking') ? 'active' : '' }}">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m20 20-4.8-4.8"/></svg>
                Find Parking
            </a>
            <a href="#">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                My Reservation
            </a>
            <a href="#">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-4.4 0-8 2.2-8 5v3h16v-3c0-2.8-3.6-5-8-5z"/></svg>
                Profile
            </a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4H5v16h4M14 8l4 4-4 4M18 12H9"/></svg>
                Log Out
            </button>
        </form>
    </aside>

    <main class="main">
        @yield('page')
    </main>
</div>
@endsection