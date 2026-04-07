<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Pengaduan Sekolah</title>
    <style>
        body {margin:0;font-family:Inter, system-ui, sans-serif;background:radial-gradient(circle at top, #0c1c3f 0%, #071428 55%, #020617 100%);display:flex;align-items:center;justify-content:center;min-height:100vh;color:#e2e8f0;}
        .card {width:100%;max-width:450px;background:linear-gradient(180deg, rgba(15,23,42,0.98) 0%, rgba(10,16,38,0.98) 100%);border:1px solid rgba(96,165,250,0.18);border-radius:26px;box-shadow:0 36px 90px rgba(15,23,42,.45);padding:38px;}
        .brand {display:flex;align-items:center;gap:12px;margin-bottom:28px;}
        .brand-mark {width:50px;height:50px;background:linear-gradient(135deg, #2563eb, #0f172a);border-radius:14px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:20px;}
        .title {margin:0 0 6px;font-size:26px;font-weight:700;color:#f8fafc;}
        .subtitle {margin:0;color:#cbd5e1;font-size:15px;}
        label {display:block;margin-top:18px;font-size:14px;color:#cbd5e1;font-weight:600;}
        input {width:100%;margin-top:8px;padding:12px 14px;border:1px solid rgba(148,163,184,.25);border-radius:14px;font-size:15px;color:#f8fafc;background:#111827;}
        input:focus {outline:none;border-color:#60a5fa;box-shadow:0 0 0 4px rgba(59,130,246,.15);background:#0b1124;}
        .button {width:100%;margin-top:28px;padding:14px 16px;border:none;border-radius:14px;background:#2563eb;color:#fff;font-size:15px;font-weight:700;cursor:pointer;}
        .button:hover {background:#1d4ed8;}
        .small-link {display:block;margin-top:18px;text-align:center;color:#cbd5e1;font-size:14px;}
        .small-link a {color:#60a5fa;text-decoration:none;font-weight:600;}
        .alert {margin:0;padding:14px 16px;border-radius:14px;background:#1e293b;color:#f8fafc;font-size:14px;border:1px solid #334155;}
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <div class="brand-mark">PS</div>
            <div>
                <h1 class="title">Daftar</h1>
                <p class="subtitle">Buat akun untuk menyampaikan aspirasi sekolah.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="name">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>


            <label for="nis">NIS</label>
            <input id="nis" type="text" name="nis" value="{{ old('nis') }}" required>

            <label for="kelas">Kelas</label>
            <input id="kelas" type="text" name="kelas" value="{{ old('kelas') }}" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <label for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>

            <button class="button" type="submit">Daftar</button>
        </form>

        <p class="small-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
    </div>
</body>
</html>
