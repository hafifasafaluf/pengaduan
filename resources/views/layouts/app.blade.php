<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pengaduan Sekolah')</title>
    <style>
        :root {
            color-scheme: dark;
            font-family: Inter, system-ui, sans-serif;
        }
        * {box-sizing:border-box;}
        body {margin:0;background:radial-gradient(circle at top, #0c1c3f 0%, #071428 55%, #020617 100%);color:#e2e8f0;}
        a {color:inherit;text-decoration:none;}
        .app-shell {min-height:100vh;display:flex;flex-direction:column;}
        .app-header {display:flex;align-items:center;justify-content:space-between;gap:16px;padding:24px 32px;border-bottom:1px solid rgba(148,163,184,.12);background:rgba(8,13,28,.9);backdrop-filter:blur(14px);}
        .brand {display:flex;align-items:center;gap:14px;}
        .brand-logo {width:44px;height:44px;border-radius:14px;background:linear-gradient(135deg,#2563eb,#60a5fa);display:flex;align-items:center;justify-content:center;font-weight:800;color:#fff;font-size:18px;}
        .brand-name {font-size:18px;font-weight:800;color:#f8fafc;}
        .brand-subtitle {font-size:13px;color:#94a3b8;}
        .app-menu {display:flex;gap:12px;flex-wrap:wrap;}
        .app-menu a {padding:10px 16px;border-radius:12px;font-size:14px;font-weight:600;background:rgba(96,165,250,.12);border:1px solid rgba(96,165,250,.18);color:#dbeafe;transition:all .2s;}
        .app-menu a:hover {background:rgba(96,165,250,.22);border-color:rgba(96,165,250,.28);}
        .logout-form button {padding:10px 18px;border:none;border-radius:12px;background:#2563eb;color:#fff;font-weight:700;cursor:pointer;transition:background .2s;}
        .logout-form button:hover {background:#1d4ed8;}
        .content {flex:1;padding:32px;max-width:1200px;margin:0 auto;width:100%;}
        .page {background:rgba(15,23,42,.92);border:1px solid rgba(96,165,250,.16);border-radius:24px;box-shadow:0 28px 80px rgba(15,23,42,.35);padding:28px;}
        .page h1 {margin:0;font-size:30px;color:#f8fafc;}
        .card {background:rgba(15,23,42,.95);border:1px solid rgba(96,165,250,.18);border-radius:22px;padding:22px;}
        .btn {display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:14px;font-size:14px;font-weight:700;cursor:pointer;transition:all .2s;}
        .btn-primary {background:#2563eb;color:#fff;border:1px solid transparent;}
        .btn-primary:hover {background:#1d4ed8;}
        .btn-secondary {background:rgba(96,165,250,.15);color:#dbeafe;border:1px solid rgba(96,165,250,.24);}
        .btn-secondary:hover {background:rgba(96,165,250,.25);}
        .alert {margin:0 0 20px;padding:14px 16px;border-radius:14px;background:rgba(34,197,94,.16);color:#d1fae5;border:1px solid rgba(34,197,94,.3);}
        .alert-error {background:rgba(248,113,113,.16);color:#fecaca;border:1px solid rgba(248,113,113,.3);}
        .table {width:100%;border-collapse:collapse;margin-top:16px;}
        .table th, .table td {padding:14px;border-bottom:1px solid rgba(148,163,184,.1);}
        .table th {font-size:12px;text-transform:uppercase;color:#93c5fd;letter-spacing:.05em;text-align:left;}
        .table tr:hover {background:rgba(59,130,246,.06);}
        .status-pill {display:inline-flex;align-items:center;gap:8px;padding:6px 12px;border-radius:999px;font-size:13px;font-weight:700;}
        .status-menunggu {background:rgba(234,179,8,.15);color:#fbbf24;}
        .status-proses {background:rgba(59,130,246,.15);color:#93c5fd;}
        .status-selesai {background:rgba(34,197,94,.15);color:#86efac;}
        .info-grid {display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin:18px 0;}
        .stat-card {padding:20px;border-radius:20px;background:rgba(59,130,246,.08);border:1px solid rgba(96,165,250,.16);}
        .stat-label {font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:#bfdbfe;margin-bottom:10px;}
        .stat-value {font-size:32px;font-weight:800;color:#eff6ff;}
        .stat-note {color:#cbd5e1;font-size:14px;margin-top:8px;}
        .form-field {margin-top:18px;}
        .form-field label {display:block;color:#cbd5e1;font-size:14px;font-weight:700;margin-bottom:8px;}
        .form-field input, .form-field textarea, .form-field select {width:100%;padding:14px 16px;border-radius:14px;border:1px solid rgba(148,163,184,.18);background:#0f172a;color:#e2e8f0;font-size:15px;}
        .form-field textarea {resize:vertical;min-height:140px;}
        .form-field input:focus, .form-field textarea:focus, .form-field select:focus {outline:none;border-color:#60a5fa;box-shadow:0 0 0 5px rgba(59,130,246,.1);}
        .filter-group {display:flex;gap:12px;flex-wrap:wrap;align-items:center;margin-bottom:18px;}
        .filter-group input, .filter-group select {min-width:180px;}
        .small-text {color:#94a3b8;font-size:13px;}
        @media (max-width:768px) {
            .app-header {flex-direction:column;align-items:flex-start;}
            .app-menu {width:100%;justify-content:flex-start;}
            .logout-form {width:100%;}
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <header class="app-header">
            <div class="brand">
                <span class="brand-logo">PS</span>
                <div>
                    <div class="brand-name">Pengaduan Sekolah</div>
                    <div class="brand-subtitle">Aplikasi Aspirasi & Feedback</div>
                </div>
            </div>
            <nav class="app-menu">
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}">Dashboard</a>
                @if(auth()->user()->role === 'siswa')
                    <a href="{{ route('siswa.form-aspirasi') }}">Buat Aspirasi</a>
                    <a href="{{ route('siswa.riwayat') }}">Riwayat</a>
                @else
                    <a href="{{ route('admin.aspirasi') }}">Data Aspirasi</a>
                @endif
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </header>
        <main class="content">
            <div class="page">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
