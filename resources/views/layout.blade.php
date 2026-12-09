<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | University Parking</title>
    <style>
        :root { --navy:#0c2442; --ink:#15344f; --teal:#0f9e8c; --green:#00a896;
                --gray:#666; --line:#e3e8ee; --soft:#f6f9fb; --red:#c0392b; --amber:#d68910; }
        * { box-sizing: border-box; }
        body { margin:0; font-family: Arial, Helvetica, sans-serif; color:var(--ink); background:var(--soft); }
        .topbar { background:var(--navy); color:#fff; padding:14px 24px; display:flex;
                  align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
        .topbar .brand { font-weight:bold; font-size:17px; }
        .topbar .brand span { color:var(--green); }
        .topbar form { margin:0; }
        .container { max-width:1100px; margin:0 auto; padding:24px; }
        .label { color:var(--green); font-weight:bold; font-size:13px; letter-spacing:.5px; }
        h1 { color:var(--navy); font-size:26px; margin:4px 0; }
        .sub { color:var(--gray); font-size:14px; margin:0 0 20px; }
        .card { background:#fff; border:1px solid var(--line); border-radius:10px; padding:20px; }
        .btn { display:inline-block; border:0; border-radius:6px; padding:10px 16px; font-size:14px;
               font-weight:bold; cursor:pointer; text-decoration:none; }
        .btn-primary { background:var(--teal); color:#fff; }
        .btn-light { background:transparent; color:#fff; border:1px solid rgba(255,255,255,.5); }
        .btn[disabled] { background:#c9d3dc; color:#fff; cursor:not-allowed; }
        input[type=email], input[type=password], input[type=text] {
            width:100%; padding:11px 12px; border:1px solid #cbd5df; border-radius:6px; font-size:15px; }
        .alert { padding:10px 14px; border-radius:6px; margin-bottom:16px; font-size:14px; }
        .alert-info { background:#e7f1fb; color:var(--navy); }
        @media (max-width:600px) { .container { padding:16px; } h1 { font-size:22px; } }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>