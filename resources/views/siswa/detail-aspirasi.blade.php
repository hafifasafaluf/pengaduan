@extends('layouts.app')

@section('title', 'Detail Aspirasi')

@section('content')
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:16px;align-items:flex-start;margin-bottom:16px;">
        <div>
            <h1>Detail Aspirasi</h1>
            <p class="small-text" style="margin-top:10px;">Pantau status dan feedback dari admin untuk aspirasi Anda.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('siswa.riwayat') }}" class="btn btn-secondary">← Riwayat</a>
            @if (auth()->id() === $aspirasi->user_id)
                <a href="{{ route('siswa.edit-aspirasi', $aspirasi->id) }}" class="btn btn-primary">Edit</a>
                <form method="POST" action="{{ route('siswa.delete-aspirasi', $aspirasi->id) }}" style="display:inline-flex;" onsubmit="return confirm('Yakin ingin menghapus aspirasi ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-secondary" style="background:#ef4444;border-color:rgba(248,113,113,.3);">Hapus</button>
                </form>
            @endif
        </div>
    </div>

    <div class="card" style="margin-bottom:20px;">
        <div class="info-grid">
            <div class="stat-card">
                <div class="stat-label">Kategori</div>
                <div class="stat-value">{{ $aspirasi->kategori->nama }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Lokasi</div>
                <div class="stat-value">{{ $aspirasi->lokasi }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Status</div>
                <div class="stat-value">
                    <span class="status-pill {{ 'status-' . strtolower($aspirasi->status) }}">{{ $aspirasi->status === 'Proses' ? 'Diproses' : $aspirasi->status }}</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Dibuat pada</div>
                <div class="stat-value">{{ $aspirasi->created_at->format('d M Y H:i') }}</div>
            </div>
        </div>
        <div class="form-field" style="margin-top:18px;">
            <label>Deskripsi Aspirasi</label>
            <p class="small-text">{{ $aspirasi->ket }}</p>
        </div>
        <div class="form-field" style="margin-top:18px;">
            <label>Progres Perbaikan</label>
            <p class="small-text">
                @if ($aspirasi->status === 'Selesai')
                    Aspirasi ini telah diselesaikan dan sedang dalam tahap pemantauan.
                @elseif ($aspirasi->status === 'Proses')
                    Aspirasi sedang ditindaklanjuti oleh admin. Tunggu update berikutnya.
                @else
                    Aspirasi menunggu diproses oleh admin.
                @endif
            </p>
        </div>
    </div>

    <div class="card">
        <h2 style="margin-top:0;color:#eff6ff;">Feedback</h2>
        @if ($feedbacks->count() > 0)
            @foreach ($feedbacks as $feedback)
                <div class="card" style="margin-bottom:14px;padding:16px;">
                    <div style="display:flex;justify-content:space-between;gap:14px;align-items:center;margin-bottom:10px;">
                        <div style="font-weight:700;color:#bfdbfe;">{{ $feedback->user->name }} (Admin)</div>
                        <div class="small-text">{{ $feedback->created_at->format('d M Y H:i') }}</div>
                    </div>
                    <div class="small-text" style="color:#e2e8f0;">{{ $feedback->pesan }}</div>
                </div>
            @endforeach
        @else
            <div class="small-text" style="color:#94a3b8;">Belum ada feedback dari admin.</div>
        @endif
    </div>
@endsection
