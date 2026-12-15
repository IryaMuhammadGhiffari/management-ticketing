<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — EGZY Ticketing</title>
    <style>
        :root { --bg:#0a0a0a; --card:#121212; --border:#232323; --text:#f5f5f5; --muted:#9e9e9e; --green:#2ef08a; --green-dark:#0d0d0d; --danger:#ef4444; --soft:#161616; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; display:grid; place-items:center; background:radial-gradient(ellipse 60% 40% at 50% 0%, rgba(46,240,138,.10), transparent 70%), var(--bg); color:var(--text); font-family:Inter,system-ui,-apple-system,sans-serif; padding:24px; }
        .card { width:100%; max-width:460px; background:var(--card); border:1px solid var(--border); border-radius:24px; padding:32px; box-shadow:0 20px 60px rgba(0,0,0,.35); }
        .brand { display:flex; align-items:center; gap:10px; margin-bottom:24px; }
        .brand img { height:40px; width:auto; display:block; object-fit:contain; }
        .brand .dot { color:var(--green); font-size:8px; line-height:1; }
        .brand small { color:var(--muted); font-size:10px; letter-spacing:.18em; font-family:ui-monospace,SFMono-Regular,monospace; }
        .eyebrow { font-size:10px; letter-spacing:.22em; text-transform:uppercase; color:#8a8a8a; font-family:ui-monospace,SFMono-Regular,monospace; margin:0 0 10px; }
        h1 { margin:0 0 8px; font-size:30px; line-height:1.15; }
        p.lead { margin:0 0 18px; color:var(--muted); font-size:14px; line-height:1.7; }
        .info { background:var(--soft); border:1px solid #2a2a2a; border-radius:14px; padding:14px 16px; margin-bottom:18px; }
        .info strong { display:block; font-size:13px; margin-bottom:6px; color:#eaeaea; }
        .info ul { margin:0; padding-left:18px; color:var(--muted); font-size:13px; line-height:1.7; }
        label { display:block; font-size:13px; margin:14px 0 6px; color:#d4d4d4; }
        input[type=email], input[type=password] { width:100%; height:48px; border-radius:12px; border:1px solid #333; background:#0f0f0f; color:var(--text); padding:0 14px; font-size:14px; outline:none; }
        input:focus { border-color:var(--green); box-shadow:0 0 0 3px rgba(46,240,138,.08); }
        .row { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:14px; font-size:13px; color:var(--muted); }
        .row label { margin:0; display:flex; align-items:center; gap:8px; }
        button { margin-top:20px; width:100%; height:48px; border:0; border-radius:999px; background:var(--green); color:var(--green-dark); font-weight:700; font-size:14px; cursor:pointer; }
        button:hover { filter:brightness(.96); }
        .error { margin-bottom:14px; padding:10px 12px; border-radius:10px; background:rgba(239,68,68,.1); color:#fca5a5; font-size:13px; border:1px solid rgba(239,68,68,.2); }
        .note { margin-top:18px; text-align:center; font-size:12px; color:var(--muted); }
        a { color:var(--green); text-decoration:none; }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand" aria-label="EGZY Management Ticketing">
            <img src="{{ asset('images/logo-egzy.png') }}" alt="EGZY">
            <span class="dot" aria-hidden="true">●</span>
            <small>MANAGEMENT TICKETING</small>
        </div>

        <p class="eyebrow">Akses Internal</p>
        <h1>Login Admin</h1>
        <p class="lead">Halaman ini khusus untuk tim internal EGZY yang mengelola dan menindaklanjuti tiket.</p>

        <div class="info">
            <strong>Untuk admin / tim internal</strong>
            <ul>
                <li>Masuk untuk melihat, memproses, dan memperbarui status tiket.</li>
                <li>Gunakan akun admin/internal yang sudah terdaftar.</li>
                <li>Pengadu publik tidak perlu login — pengajuan tiket dilakukan lewat EGZY Care.</li>
            </ul>
        </div>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nama@egzy.id">

            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">

            <div class="row">
                <label><input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}> Ingat saya</label>
            </div>

            <button type="submit">Masuk ke Dashboard</button>
        </form>

        <p class="note">Lupa kata sandi? Hubungi super admin untuk reset.</p>
        <p class="note" style="margin-top:8px;">Portal publik input tiket: <a href="https://egzy-care.vercel.app">EGZY Care</a></p>
    </main>
    <script>
      window.addEventListener('pageshow', function (e) {
        if (e.persisted) { window.location.reload(); return; }
        try {
          var nav = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
          if (nav && nav.type === 'back_forward') { window.location.reload(); }
        } catch (_) {}
      });
    </script>
</body>
</html>




