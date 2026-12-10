<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — EGZY Ticketing</title>
    <style>
        :root { --bg:#0a0a0a; --card:#121212; --border:#232323; --text:#f5f5f5; --muted:#9e9e9e; --green:#2ef08a; --green-dark:#0d0d0d; --danger:#ef4444; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; display:grid; place-items:center; background:var(--bg); color:var(--text); font-family:Inter,system-ui,-apple-system,sans-serif; padding:24px; }
        .card { width:100%; max-width:420px; background:var(--card); border:1px solid var(--border); border-radius:20px; padding:28px; }
        .brand { display:flex; align-items:center; gap:10px; margin-bottom:20px; }
        .logo { width:38px; height:38px; border-radius:10px; background:var(--green); color:#06130b; display:grid; place-items:center; font-weight:800; font-size:20px; }
        .brand small { display:block; color:var(--muted); font-size:10px; letter-spacing:.18em; margin-top:4px; }
        h1 { margin:0 0 6px; font-size:28px; line-height:1.1; }
        p.lead { margin:0 0 20px; color:var(--muted); font-size:14px; line-height:1.6; }
        label { display:block; font-size:13px; margin:14px 0 6px; color:#d4d4d4; }
        input[type=email], input[type=password] { width:100%; height:46px; border-radius:12px; border:1px solid #333; background:#0f0f0f; color:var(--text); padding:0 14px; font-size:14px; outline:none; }
        input:focus { border-color:var(--green); }
        .row { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:14px; font-size:13px; color:var(--muted); }
        .row label { margin:0; display:flex; align-items:center; gap:8px; }
        button { margin-top:20px; width:100%; height:46px; border:0; border-radius:999px; background:var(--green); color:var(--green-dark); font-weight:700; font-size:14px; cursor:pointer; }
        .error { margin-top:12px; padding:10px 12px; border-radius:10px; background:rgba(239,68,68,.1); color:#fca5a5; font-size:13px; }
        .note { margin-top:18px; text-align:center; font-size:12px; color:var(--muted); }
        a { color:var(--green); text-decoration:none; }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">
            <div class="logo">E</div>
            <div>
                <strong style="letter-spacing:.08em;">EGZY</strong>
                <small>MANAGEMENT TICKETING</small>
            </div>
        </div>
        <h1>Login Admin</h1>
        <p class="lead">Masuk untuk mengelola tiket internal. Khusus admin & tim internal.</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email">

            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">

            <div class="row">
                <label><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            </div>

            <button type="submit">Masuk</button>
        </form>
        <p class="note">Portal publik input tiket: <a href="https://egzy-care.vercel.app">EGZY Care</a></p>
    </main>
</body>
</html>