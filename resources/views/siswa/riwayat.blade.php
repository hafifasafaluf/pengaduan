@extends('layouts.app')

@section('title', 'Riwayat Aspirasi')

@section('content')
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:16px;align-items:flex-start;margin-bottom:16px;">
        <div>
            <h1>Riwayat Aspirasi</h1>
            <p class="small-text" style="margin-top:10px;">Semua aspirasi yang pernah Anda kirim ditampilkan di sini. Lihat status dan detail feedback.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('siswa.form-aspirasi') }}" class="btn btn-primary">+ Buat Aspirasi</a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">← Dashboard</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="info-grid">
        <div class="stat-card">
            <div class="stat-label">Total Aspirasi</div>
            <div class="stat-value">{{ $totalAspirasi }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Menunggu</div>
            <div class="stat-value" style="color:#fbbf24;">{{ $aspirasiMenunggu }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Diproses</div>
            <div class="stat-value" style="color:#93c5fd;">{{ $aspirasiDiproses }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Selesai</div>
            <div class="stat-value" style="color:#86efac;">{{ $aspirasiSelesai }}</div>
        </div>
    </div>

    @if ($aspirasis->count() > 0)
        <div class="card" style="padding:0;overflow:hidden;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Feedback</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($aspirasis as $aspirasi)
                        <tr>
                            <td>{{ $aspirasi->created_at->format('d M Y') }}</td>
                            <td>{{ $aspirasi->kategori->nama }}</td>
                            <td><span class="status-pill {{ 'status-' . strtolower($aspirasi->status) }}">{{ $aspirasi->status === 'Proses' ? 'Diproses' : $aspirasi->status }}</span></td>
                            <td>{{ $aspirasi->feedback->count() }}</td>
                            <td>
                                <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                                    <a href="{{ route('siswa.detail-aspirasi', $aspirasi->id) }}" class="btn btn-secondary">Detail</a>
                                    <a href="{{ route('siswa.edit-aspirasi', $aspirasi->id) }}" class="btn btn-primary">Edit</a>
                                    <form method="POST" action="{{ route('siswa.delete-aspirasi', $aspirasi->id) }}" style="display:inline-flex;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-secondary" style="background:#ef4444;border-color:rgba(248,113,113,.3);">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($aspirasis->hasPages())
            <div style="margin-top:24px;text-align:center;">
                {{ $aspirasis->links('pagination::tailwind') }}
            </div>
        @endif
    @else
        <div class="card" style="text-align:center;color:#94a3b8;">
            <p style="margin:0 0 14px;">Belum ada aspirasi yang dibuat.</p>
            <a href="{{ route('siswa.form-aspirasi') }}" class="btn btn-primary">Buat Aspirasi Pertama</a>
        </div>
    @endif
@endsection
