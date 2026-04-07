@extends('layouts.app')

@section('title', 'Feedback Aspirasi')

@section('content')
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:16px;align-items:flex-start;margin-bottom:16px;">
        <div>
            <h1>Feedback Aspirasi</h1>
            <p class="small-text" style="margin-top:10px;">Beri update status dan respon aspirasi siswa di halaman ini.</p>
        </div>
        <a href="{{ route('admin.aspirasi') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="card" style="margin-bottom:20px;">
        <h2 style="margin-top:0;color:#eff6ff;">Detail Aspirasi</h2>
        <div class="info-grid">
            <div class="stat-card">
                <div class="stat-label">Nama Siswa</div>
                <div class="stat-value">{{ $aspirasi->user->name }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Email</div>
                <div class="stat-value">{{ $aspirasi->user->email }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Kategori</div>
                <div class="stat-value">{{ $aspirasi->kategori->nama }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Status Saat Ini</div>
                <div class="stat-value" style="color:inherit;">
                    <span class="status-pill {{ 'status-' . strtolower($aspirasi->status) }}">{{ $aspirasi->status === 'Proses' ? 'Diproses' : $aspirasi->status }}</span>
                </div>
            </div>
        </div>
        <div class="form-field" style="margin-top:14px;">
            <label>Lokasi</label>
            <p class="small-text">{{ $aspirasi->lokasi }}</p>
        </div>
        <div class="form-field" style="margin-top:14px;">
            <label>Deskripsi</label>
            <p class="small-text">{{ $aspirasi->ket }}</p>
        </div>
    </div>

    <div class="card" style="margin-bottom:20px;">
        <h2 style="margin-top:0;color:#eff6ff;">Update Status</h2>
        <form method="POST" action="{{ route('admin.update-status', $aspirasi->id) }}">
            @csrf
            @method('PATCH')
            <div class="filter-group" style="align-items:flex-end;">
                <select name="status" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="Menunggu" {{ $aspirasi->status === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Proses" {{ $aspirasi->status === 'Proses' ? 'selected' : '' }}>Sedang Diproses</option>
                    <option value="Selesai" {{ $aspirasi->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                <button type="submit" class="btn btn-primary">Update Status</button>
            </div>
        </form>
    </div>

    <div class="card" style="margin-bottom:20px;">
        <h2 style="margin-top:0;color:#eff6ff;">Rangkuman Feedback</h2>
        @if ($feedbacks->count() > 0)
            @foreach ($feedbacks as $feedback)
                <div class="card" style="margin-bottom:12px;padding:16px;">
                    <div style="display:flex;justify-content:space-between;gap:14px;align-items:center;margin-bottom:10px;">
                        <div style="font-weight:700;color:#bfdbfe;">{{ $feedback->user->name }} (Admin)</div>
                        <div class="small-text">{{ $feedback->created_at->format('d M Y H:i') }}</div>
                    </div>
                    <div class="small-text" style="color:#e2e8f0;">{{ $feedback->pesan }}</div>
                </div>
            @endforeach
        @else
            <div class="small-text" style="color:#94a3b8;">Belum ada feedback untuk aspirasi ini.</div>
        @endif
    </div>

    <div class="card">
        <h2 style="margin-top:0;color:#eff6ff;">Kirim Feedback</h2>
        <form method="POST" action="{{ route('admin.store-feedback', $aspirasi->id) }}">
            @csrf
            <div class="form-field">
                <label for="pesan">Pesan Feedback</label>
                <textarea id="pesan" name="pesan" placeholder="Tulis feedback atau tanggapan untuk siswa..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Feedback</button>
        </form>
    </div>
@endsection
