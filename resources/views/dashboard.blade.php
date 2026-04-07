@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:16px;align-items:flex-start;margin-bottom:16px;">
        <div>
            <h1>Dashboard Siswa</h1>
            <p class="small-text" style="margin-top:10px;">Selamat datang, {{ auth()->user()->name }}. Mulai buat aspirasi dan pantau status pengaduan Anda.</p>
        </div>
    </div>

    <div class="info-grid">
        <div class="stat-card">
            <div class="stat-label">Total Aspirasi</div>
            <div class="stat-value">{{ $counts['aspirasi'] ?? 0 }}</div>
            <div class="stat-note">Aspirasi yang sudah dikirim ke sekolah.</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Kategori</div>
            <div class="stat-value">{{ $counts['kategori'] ?? 0 }}</div>
            <div class="stat-note">Kategori aspirasi yang tersedia.</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Feedback</div>
            <div class="stat-value">{{ $counts['feedback'] ?? 0 }}</div>
            <div class="stat-note">Balasan yang diterima dari admin.</div>
        </div>
    </div>

    <div class="card" style="margin-top:18px;">
        <h2 style="margin-top:0;color:#eff6ff;">Mulai Aspirasi</h2>
        <p class="small-text">Gunakan tombol di bawah untuk membuat aspirasi baru atau melihat riwayat aspirasi Anda.</p>
        <div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:16px;">
            <a href="{{ route('siswa.form-aspirasi') }}" class="btn btn-primary">Buat Aspirasi</a>
            <a href="{{ route('siswa.riwayat') }}" class="btn btn-secondary">Riwayat Aspirasi</a>
        </div>
    </div>
@endsection
