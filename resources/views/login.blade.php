@extends('layout')

@section('title', 'Log in')

@section('content')
<style>
    .login-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }

    .login-card { width: 100%; max-width: 1180px; min-height: 560px; display: grid;
                  grid-template-columns: 1fr 1fr; border-radius: 22px; overflow: hidden;
                  box-shadow: 0 10px 40px rgba(var(--navy-rgb), .12); background: var(--card); }

    /* Left side: photo with dark blue overlay */
    .login-hero { position: relative; color: var(--white); padding: 36px 56px;
                  background: linear-gradient(180deg, rgba(var(--navy-rgb), .95) 0%, rgba(var(--navy-rgb), .75) 40%, rgba(var(--navy-rgb), 0) 70%),
                              url('{{ asset('images/parking.jpg') }}') center bottom / cover no-repeat, var(--navy); }
    .login-hero .logo { height: 60px; margin-bottom: 26px; }
    .login-hero h1 { color: var(--white); font-size: 42px; font-weight: 700; line-height: 1.25; margin: 0 0 14px; }
    .login-hero p { font-size: 22px; line-height: 1.45; margin: 0; max-width: 460px; }

    /* Right side: form */
    .login-form { display: flex; flex-direction: column; justify-content: center; padding: 48px 80px; }
    .login-form h2 { color: var(--text); font-size: 32px; font-weight: 700; margin: 0 0 8px; }
    .login-form .hint { color: var(--text-muted); font-size: 17px; margin: 0 0 26px; }

    .input-wrap { position: relative; margin-bottom: 18px; }
    .input-wrap .icon { position: absolute; left: 22px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
    .input-wrap input { width: 100%; height: 64px; padding: 0 60px 0 60px; font-family: inherit; font-size: 17px;
                        color: var(--text); background: var(--card); border: 1.5px solid var(--input-border); border-radius: 32px; outline: none; }
    .input-wrap input::placeholder { color: var(--text-muted); }
    .input-wrap input:focus { border-color: var(--navy); box-shadow: 0 0 0 4px var(--focus-ring); }
    .toggle-eye { position: absolute; right: 18px; top: 50%; transform: translateY(-50%);
                  background: none; border: 0; cursor: pointer; color: var(--text-muted); padding: 4px; }

    .btn-login { width: 100%; height: 66px; margin-top: 8px; border: 0; border-radius: 33px; cursor: pointer;
                 background: var(--primary); color: var(--white); font-family: inherit; font-size: 20px; font-weight: 600;
                 box-shadow: 0 6px 16px rgba(var(--primary-rgb), .25); }
    .btn-login:hover { background: var(--primary-hover); }

    .info-box { display: flex; align-items: center; gap: 20px; margin-top: 34px; padding: 24px 28px;
                background: var(--info-bg); border-radius: 12px; color: var(--text); }
    .info-box svg { flex-shrink: 0; color: var(--info); }
    .info-box strong { display: block; font-size: 19px; font-weight: 600; margin-bottom: 4px; }
    .info-box span { color: var(--text-muted); font-size: 15px; }

    .msg { padding: 12px 18px; border-radius: 12px; margin-bottom: 18px; font-size: 15px; }
    .msg-error { background: var(--error-bg); color: var(--error); }
    .msg-info { background: var(--info-bg); color: var(--text); }

    @media (max-width: 900px) {
        .login-card { grid-template-columns: 1fr; }
        .login-hero { min-height: 320px; padding: 28px; }
        .login-hero h1 { font-size: 30px; }
        .login-hero p { font-size: 17px; }
        .login-form { padding: 32px 24px; }
    }
</style>

<div class="login-page">
    <div class="login-card">

        <!-- Left: university photo, logo and title -->
        <div class="login-hero">
            <img src="{{ asset('images/limu-logo.png') }}" alt="Libyan International University" class="logo">
            <h1>LIMU Parking<br>Management System</h1>
            <p>Reserve a parking space on campus quickly and easily- for today only</p>
        </div>

        <!-- Right: login form -->
        <div class="login-form">
            <h2>Welcome Back</h2>
            <p class="hint">Log in to your account</p>

            @if (session('info'))
                <div class="msg msg-info">{{ session('info') }}</div>
            @endif
            @if ($errors->any())
                <div class="msg msg-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="input-wrap">
                    <svg class="icon" width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-4.4 0-8 2.2-8 5v3h16v-3c0-2.8-3.6-5-8-5z"/>
                    </svg>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Example@limu.edu.ly" required autofocus>
                </div>

                <div class="input-wrap">
                    <svg class="icon" width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17 9V7a5 5 0 0 0-10 0v2H5v13h14V9h-2zM9 7a3 3 0 0 1 6 0v2H9V7zm4 10.7V19h-2v-1.3a2 2 0 1 1 2 0z"/>
                    </svg>
                    <input type="password" name="password" id="password" placeholder="Password" required>
                    <button type="button" class="toggle-eye" onclick="togglePassword()" aria-label="Show password">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 5C6.5 5 2.7 9.3 1.5 12c1.2 2.7 5 7 10.5 7s9.3-4.3 10.5-7C21.3 9.3 17.5 5 12 5zm0 11.5a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9zm0-7a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z"/>
                        </svg>
                    </button>
                </div>

                <button type="submit" class="btn-login">Log In</button>
            </form>

            <div class="info-box">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>
                    <path d="M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01"/>
                </svg>
                <div>
                    <strong>Same-Day Reservations Only</strong>
                    <span>Reserve a parking space for today only.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection