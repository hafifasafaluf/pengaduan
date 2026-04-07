@extends('layouts.app')

@section('title', 'Data Aspirasi Admin')

@section('content')
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:16px;align-items:flex-start;margin-bottom:16px;">
        <div>
            <h1>Data Aspirasi</h1>
            <p class="small-text" style="margin-top:10px;">Lihat dan respon aspirasi siswa. Filter dapat digunakan untuk melihat berdasarkan kategori, siswa, tanggal, atau status.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.aspirasi') }}">
        <div class="filter-group">
            <select name="status" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>

            <select name="kategori_id" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                @endforeach
            </select>

            <select name="user_id" onchange="this.form.submit()">
                <option value="">Semua Siswa</option>
                @foreach ($siswas as $siswa)
                    <option value="{{ $siswa->id }}" {{ request('user_id') == $siswa->id ? 'selected' : '' }}>{{ $siswa->name }}</option>
                @endforeach
            </select>

            <input type="date" name="tanggal" value="{{ request('tanggal') }}" />
            <input type="month" name="bulan" value="{{ request('bulan') }}" />

            <button type="submit" class="btn btn-primary">Terapkan</button>
            <a href="{{ route('admin.aspirasi') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <p class="small-text" style="margin-bottom:18px;">Menampilkan {{ $aspirasis->total() }} aspirasi{{ request()->hasAny(['status','kategori_id','user_id','tanggal','bulan']) ? ' sesuai filter' : '' }}.</p>

    <table class="table">
        <thead>
            <tr>
                <th>Nama Siswa</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($aspirasis as $aspirasi)
                <tr>
                    <td>{{ $aspirasi->user->name }}</td>
                    <td>{{ $aspirasi->kategori->nama }}</td>
                    <td>{{ $aspirasi->lokasi }}</td>
                    <td>
                        <span class="status-pill {{ 'status-' . strtolower($aspirasi->status) }}">
                            {{ $aspirasi->status === 'Proses' ? 'Diproses' : $aspirasi->status }}
                        </span>
                    </td>
                    <td>{{ $aspirasi->created_at->format('d M Y') }}</td>
                    <td><a href="{{ route('admin.feedback', $aspirasi->id) }}" class="btn btn-secondary">Detail</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:28px;color:#94a3b8;">Tidak ada aspirasi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($aspirasis->hasPages())
        <div style="margin-top:24px;text-align:center;">
            {{ $aspirasis->links('pagination::tailwind') }}
        </div>
    @endif
@endsection
