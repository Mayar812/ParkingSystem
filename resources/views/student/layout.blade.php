@extends('layout')

@section('content')
<style>
    :root { --header-h: 72px; --sidebar-w: 260px; }

    /* ---------- Sidebar: full height on the left ---------- */
    .sidebar { position: fixed; top: 0; bottom: 0; left: 0; z-index: 30; width: var(--sidebar-w);
               display: flex; flex-direction: column;
               background: linear-gradient(180deg, var(--navy) 0%, var(--navy-dark) 100%); color: var(--white);
               transition: width .25s ease; }

    /* Logo area at the top of the sidebar */
    .sidebar-brand { height: var(--header-h); flex-shrink: 0; display: flex; align-items: center; gap: 8px;
                     padding: 0 20px; border-bottom: 1px solid rgba(255, 255, 255, .1); }
    .brand-logo { display: block; height: 40px; overflow: hidden; }
    .brand-logo img { display: block; height: 40px; width: auto; max-width: none; filter: brightness(0) invert(1); }
    .sidebar-close { display: none; }

    .nav { flex: 1; overflow-y: auto; padding: 24px 18px; }
    .nav a { display: flex; align-items: center; gap: 16px; padding: 14px 22px; margin-bottom: 6px;
             color: var(--nav-text); text-decoration: none; font-size: 18px; border-radius: 10px; }
    .nav a:hover { background: var(--nav-hover); }
    .nav a.active { background: var(--navy-active); color: var(--white); font-weight: 700; }

    /* ---------- Everything to the right of the sidebar ---------- */
    .page { margin-left: var(--sidebar-w); min-width: 0; min-height: 100vh; transition: margin-left .25s ease; }

    /* White header bar */
    .topbar { position: sticky; top: 0; z-index: 40; height: var(--header-h);
              display: flex; align-items: center; gap: 12px; padding: 0 32px;
              background: var(--card); border-bottom: 1px solid var(--border); }
    /* Current page name in the header, phones only */
    .phone-title { display: none; }
    /* ☰: collapses the sidebar on desktop, opens it on phones */
    .menu-toggle { display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; flex-shrink: 0;
                   background: none; border: 0; border-radius: 12px; color: var(--text); cursor: pointer; }
    .menu-toggle:hover { background: var(--bg); }

    /* User chip + dropdown (right side of the header) */
    .user-menu { position: relative; margin-left: auto; }
    .user-chip { display: flex; align-items: center; gap: 12px; padding: 6px 10px 6px 6px;
                 background: none; border: 0; border-radius: 12px; cursor: pointer;
                 font-family: inherit; color: var(--text); text-align: left; }
    .user-chip:hover { background: var(--bg); }
    .avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--navy); flex-shrink: 0;
              display: flex; align-items: center; justify-content: center;
              color: var(--white); font-size: 14px; font-weight: 700; line-height: 1; letter-spacing: .5px; }
    .user-chip .who strong { display: block; font-size: 14px; font-weight: 600; line-height: 1.3; }
    .user-chip .who small { display: block; font-size: 12px; color: var(--text-muted); line-height: 1.3; }
    .user-chip .chevron { color: var(--text-muted); transition: transform .2s ease; }
    .user-chip[aria-expanded="true"] .chevron { transform: rotate(180deg); }

    .dropdown { position: absolute; right: 0; top: calc(100% + 8px); width: 260px; max-width: calc(100vw - 32px); padding: 6px;
                background: var(--card); border: 1px solid var(--border); border-radius: 12px;
                box-shadow: var(--shadow-card); }
    .dropdown-head { display: flex; align-items: center; gap: 12px; padding: 10px 12px 12px;
                     margin-bottom: 6px; border-bottom: 1px solid var(--border); }
    .dropdown-head strong { display: block; font-size: 15px; }
    .dropdown-head .email { display: block; font-size: 13px; color: var(--text-muted); overflow-wrap: anywhere; }
    .dropdown form { margin: 0; }
    .dropdown a, .dropdown button { display: flex; align-items: center; gap: 10px; width: 100%; padding: 10px 12px;
                                    background: none; border: 0; border-radius: 8px; cursor: pointer; text-align: left;
                                    font-family: inherit; font-size: 15px; color: var(--text); text-decoration: none; }
    .dropdown a:hover { background: var(--bg); }
    .dropdown .divider { height: 1px; margin: 6px 0; background: var(--border); }
    .dropdown .logout-item { color: var(--error); }
    .dropdown .logout-item:hover { background: var(--error-bg); }

    /* Content: max 1200px, centred in the space next to the sidebar (open or collapsed) */
    .main { width: 100%; max-width: 1200px; margin: 0 auto; padding: 28px 32px 40px; min-width: 0; }
    .page-title { font-size: 36px; font-weight: 700; margin: 0 0 6px; color: var(--text); }
    .page-sub { color: var(--text-muted); font-size: 18px; margin: 0 0 24px; }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 22px 26px;
            box-shadow: var(--shadow-card); }

    /* ---------- Desktop: ☰ collapses the sidebar to 72px, icons only ---------- */
    @media (min-width: 1001px) {
        .backdrop { display: none; }
        .sidebar-collapsed { --sidebar-w: 72px; }
        .sidebar-collapsed .sidebar-brand { justify-content: center; padding: 0; }
        /* Show only the LIMU emblem (the triangle is the left 79 of the logo's 300 pixels) */
        .sidebar-collapsed .brand-logo { width: calc(40px * 79 / 64); }
        .sidebar-collapsed .nav { padding: 24px 12px; overflow: visible; }
        .sidebar-collapsed .nav a { position: relative; justify-content: center; gap: 0; padding: 14px 0; }
        .sidebar-collapsed .nav a:hover:not(.active) { padding-left: 0; }

        /* Tooltip with the page name next to each icon */
        .sidebar-collapsed .nav a::after {
            content: attr(data-tip); position: absolute; left: calc(100% + 14px); top: 50%; z-index: 50;
            transform: translate(-4px, -50%); opacity: 0; pointer-events: none; white-space: nowrap;
            padding: 6px 12px; border-radius: 8px; background: var(--navy-dark); color: var(--white);
            font-size: 13px; font-weight: 600; box-shadow: var(--shadow-card);
            transition: opacity .15s ease, transform .15s ease;
        }
        .sidebar-collapsed .nav a:hover::after,
        .sidebar-collapsed .nav a:focus-visible::after { opacity: 1; transform: translate(0, -50%); }
        /* Hide the words but keep them for screen readers */
        .sidebar-collapsed .nav .label { position: absolute; width: 1px; height: 1px; overflow: hidden;
                                         clip: rect(0 0 0 0); white-space: nowrap; }
    }

    /* ---------- Below 1000px: sidebar hidden, ☰ slides it in ---------- */
    @media (max-width: 1000px) {
        .page { margin-left: 0; }
        .topbar { padding: 0 16px; }
        .phone-title { display: block; flex: 1; min-width: 0; margin: 0;
                       font-size: 17px; font-weight: 700; color: var(--navy);
                       white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        /* Only the avatar on the right */
        .user-chip { padding: 4px; border-radius: 50%; }
        .user-chip .who, .user-chip .chevron { display: none; }

        .sidebar { z-index: 60; width: 280px; max-width: 85vw;
                   transform: translateX(-100%); visibility: hidden;
                   transition: transform .25s ease, visibility .25s; }
        .sidebar.open { transform: none; visibility: visible; }
        .sidebar-brand { justify-content: space-between; padding: 0 12px 0 20px; }
        .sidebar-close { display: flex; align-items: center; justify-content: center; width: 40px; height: 40px;
                         background: none; border: 0; border-radius: 12px; color: var(--white); cursor: pointer; }
        .sidebar-close:hover { background: var(--nav-hover); }
        .backdrop { position: fixed; inset: 0; z-index: 50; background: rgba(var(--navy-rgb), .4); }
        .main { padding: 20px; }
    }

    /* ---------- Hover effects: only links and buttons move ---------- */
    .action, .chip, .nav a, tr td, .search-box input {
        transition: all .2s ease;
    }

    /* Sidebar links slide a little */
    .nav a:hover:not(.active) { padding-left: 28px; }

    /* Big buttons on the dashboard */
    .action:hover { transform: translateY(-2px); }
    .action-red:hover { box-shadow: 0 10px 22px rgba(var(--primary-rgb), .35); }
    .action-white:hover { box-shadow: 0 8px 18px rgba(var(--navy-rgb), .10); }

    /* Campus filter chips */
    .chip:hover:not(.active) { background: var(--navy-light); border-color: var(--navy); }

    /* Search box */
    .search-box input:hover { border-color: var(--text-muted); }

    /* Lots table rows: light background only */
    tr:hover td { background: var(--bg); }

    /* Map pins (links) */
    .pin { cursor: pointer; transition: transform .2s ease; transform-box: fill-box; transform-origin: center; }
    .pin:hover { transform: scale(1.08); }
    .pin:hover rect { stroke-width: 3; }
</style>

@php
    $authUser = auth()->user();
    // "Ahmed Ali" → initials "AA"
    $nameParts = preg_split('/\s+/', trim($authUser->full_name));
    $initials = mb_strtoupper(mb_substr($nameParts[0], 0, 1) . (count($nameParts) > 1 ? mb_substr(end($nameParts), 0, 1) : ''));

    // Students and administrators share this layout; the role picks the sidebar links
    $isAdmin = $authUser->role === 'Administrator';
    $homeRoute = $isAdmin ? 'admin.dashboard' : 'student.dashboard';

    // Page name for the phone header (same words as the sidebar links)
    $pageName = match (true) {
        request()->routeIs('student.dashboard') => 'Dashboard',
        request()->routeIs('student.find-parking') => 'Find Parking',
        request()->routeIs('student.reserve') => 'Reserve Parking',
        request()->routeIs('student.reservation') => 'My Reservation',
        request()->routeIs('student.profile') => 'My Profile',
        request()->routeIs('admin.dashboard') => 'Parking Spaces',
        request()->routeIs('admin.reservations') => 'Reservations',
        request()->routeIs('admin.statistics') => 'Statistics',
        default => trim($__env->yieldContent('title')),
    };
@endphp

{{-- Apply the saved "collapsed sidebar" choice before the page draws, so it doesn't flicker --}}
<script>
    try { if (localStorage.getItem('sidebar-collapsed') === '1') document.documentElement.classList.add('sidebar-collapsed'); } catch (e) {}
</script>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route($homeRoute) }}" class="brand-logo">
            <img src="{{ asset('images/limu-logo.png') }}" alt="Libyan International University">
        </a>
        <button type="button" class="sidebar-close" aria-label="Close menu">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
    </div>

    <nav class="nav">
        @if ($isAdmin)
        <a href="{{ route('admin.dashboard') }}" data-tip="Parking Spaces" class="{{ request()->routeIs('admin.dashboard', 'admin.spaces.*') ? 'active' : '' }}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9.5 17V7h3.5a3 3 0 0 1 0 6H9.5"/></svg>
            <span class="label">Parking Spaces</span>
        </a>
        <a href="{{ route('admin.reservations') }}" data-tip="Reservations" class="{{ request()->routeIs('admin.reservations') ? 'active' : '' }}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h8M8 17.5h5"/></svg>
            <span class="label">Reservations</span>
        </a>
        <a href="{{ route('admin.statistics') }}" data-tip="Statistics" class="{{ request()->routeIs('admin.statistics') ? 'active' : '' }}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M4 20h16M7 16v-5M12 16V6M17 16v-8"/></svg>
            <span class="label">Statistics</span>
        </a>
        @else
        <a href="{{ route('student.dashboard') }}" data-tip="Dashboard" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V21h-6v-6H9v6H3z"/></svg>
            <span class="label">Dashboard</span>
        </a>
        <a href="{{ route('student.find-parking') }}" data-tip="Find Parking" class="{{ request()->routeIs('student.find-parking', 'student.reserve') ? 'active' : '' }}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m20 20-4.8-4.8"/></svg>
            <span class="label">Find Parking</span>
        </a>
        <a href="{{ route('student.reservation') }}" data-tip="My Reservation" class="{{ request()->routeIs('student.reservation') ? 'active' : '' }}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
            <span class="label">My Reservation</span>
        </a>
        @endif
    </nav>
</aside>

<div class="backdrop" hidden></div>

<div class="page">
    <header class="topbar">
        <button type="button" class="menu-toggle" aria-controls="sidebar" aria-expanded="false" aria-label="Open menu">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <span class="phone-title">{{ $pageName }}</span>

        <div class="user-menu">
            <button type="button" class="user-chip" aria-haspopup="true" aria-expanded="false" aria-controls="user-dropdown"
                    aria-label="Account menu for {{ $authUser->full_name }}">
                <span class="avatar" aria-hidden="true">{{ $initials }}</span>
                <span class="who">
                    <strong>{{ $authUser->full_name }}</strong>
                    <small>{{ $authUser->role }}</small>
                </span>
                <svg class="chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
            </button>

            <div class="dropdown" id="user-dropdown" hidden>
                <div class="dropdown-head">
                    <span class="avatar" aria-hidden="true">{{ $initials }}</span>
                    <div>
                        <strong>{{ $authUser->full_name }}</strong>
                        <span class="email">{{ $authUser->email }}</span>
                    </div>
                </div>
                @unless ($isAdmin)
                <a href="{{ route('student.profile') }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-4.4 0-8 2.2-8 5v3h16v-3c0-2.8-3.6-5-8-5z"/></svg>
                    My Profile
                </a>
                <div class="divider" role="separator"></div>
                @endunless
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4H5v16h4M14 8l4 4-4 4M18 12H9"/></svg>
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="main">
        @yield('page')
    </main>
</div>

<script>
    (function () {
        const sidebar  = document.getElementById('sidebar');
        const menuBtn  = document.querySelector('.menu-toggle');
        const closeBtn = document.querySelector('.sidebar-close');
        const backdrop = document.querySelector('.backdrop');
        const chip     = document.querySelector('.user-chip');
        const dropdown = document.getElementById('user-dropdown');
        const root     = document.documentElement;
        const phone    = window.matchMedia('(max-width: 1000px)');

        // Keep the ☰ button's label in step with what it will do
        function syncMenuButton() {
            if (phone.matches) {
                const open = sidebar.classList.contains('open');
                menuBtn.setAttribute('aria-expanded', open);
                menuBtn.setAttribute('aria-label', 'Open menu');
            } else {
                const expanded = !root.classList.contains('sidebar-collapsed');
                menuBtn.setAttribute('aria-expanded', expanded);
                menuBtn.setAttribute('aria-label', expanded ? 'Collapse sidebar' : 'Expand sidebar');
            }
        }

        // Phones: ☰ slides the sidebar in; ✕, the dark area or Esc closes it
        function setSidebar(open) {
            const wasOpen = sidebar.classList.contains('open');
            sidebar.classList.toggle('open', open);
            backdrop.hidden = !open;
            syncMenuButton();
            if (open && !wasOpen) closeBtn.focus();
            if (!open && wasOpen && phone.matches) menuBtn.focus();
        }

        // Desktop: ☰ collapses the sidebar to icons (remembered in this browser)
        function setCollapsed(collapsed) {
            root.classList.toggle('sidebar-collapsed', collapsed);
            try { localStorage.setItem('sidebar-collapsed', collapsed ? '1' : '0'); } catch (e) {}
            syncMenuButton();
        }

        // User chip opens My Profile / Log Out
        function setDropdown(open) {
            dropdown.hidden = !open;
            chip.setAttribute('aria-expanded', open);
        }

        menuBtn.addEventListener('click', function () {
            if (phone.matches) setSidebar(!sidebar.classList.contains('open'));
            else setCollapsed(!root.classList.contains('sidebar-collapsed'));
        });
        closeBtn.addEventListener('click', function () { setSidebar(false); });
        backdrop.addEventListener('click', function () { setSidebar(false); });

        // Switching between phone and desktop size: close the slide-in menu
        phone.addEventListener('change', function () { setSidebar(false); });
        syncMenuButton();

        chip.addEventListener('click', function (e) {
            e.stopPropagation();
            setDropdown(dropdown.hidden);
        });

        // Click anywhere else, or press Esc, to close
        document.addEventListener('click', function (e) {
            if (!dropdown.hidden && !dropdown.contains(e.target)) setDropdown(false);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { setDropdown(false); setSidebar(false); }
        });
    })();
</script>
@endsection