@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:16px;align-items:flex-start;margin-bottom:16px;">
        <div>
            <h1>Admin Dashboard</h1>
            <p class="small-text" style="margin-top:10px;">Kelola aspirasi siswa dengan mudah. Gunakan menu untuk melihat data dan memberi feedback.</p>
        </div>
    </div>

    <div class="info-grid">
        <div class="stat-card">
            <div class="stat-label">Total Aspirasi</div>
            <div class="stat-value">{{ $totalAspirasi }}</div>
            <div class="stat-note">Semua aspirasi masuk dari siswa.</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Menunggu</div>
            <div class="stat-value" style="color:#fbbf24;">{{ $aspirasiBaru }}</div>
            <div class="stat-note">Aspirasi yang belum diproses.</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Diproses</div>
            <div class="stat-value" style="color:#93c5fd;">{{ $aspirasiBiasaDiproses }}</div>
            <div class="stat-note">Sedang ditindaklanjuti.</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Selesai</div>
            <div class="stat-value" style="color:#86efac;">{{ $aspirasiBiasaSelesai }}</div>
            <div class="stat-note">Aspirasi sudah selesai.</div>
        </div>
    </div>

    <div class="card" style="margin-top:18px;">
        <h2 style="margin-top:0;color:#eff6ff;">Menu Admin</h2>
        <p class="small-text">Gunakan halaman data aspirasi untuk menyaring berdasarkan kategori atau status dan beri respon langsung.</p>
        <a href="{{ route('admin.aspirasi') }}" class="btn btn-primary">Lihat Data Aspirasi</a>
    </div>
@endsection
