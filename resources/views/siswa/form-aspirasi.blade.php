@extends('layouts.app')

@section('title', isset($aspirasi) ? 'Edit Aspirasi' : 'Buat Aspirasi')

@section('content')
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:16px;align-items:flex-start;margin-bottom:16px;">
        <div>
            <h1>{{ isset($aspirasi) ? 'Edit Aspirasi' : 'Buat Aspirasi' }}</h1>
            <p class="small-text" style="margin-top:10px;">{{ isset($aspirasi) ? 'Perbarui aspirasi Anda di sini.' : 'Isi formulir berikut untuk mengirim aspirasi atau keluhan siswa ke admin sekolah.' }}</p>
        </div>
        <a href="{{ route('siswa.riwayat') }}" class="btn btn-secondary">← Riwayat</a>
    </div>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <div class="alert alert-error">{{ $error }}</div>
        @endforeach
    @endif

    <div class="card">
        <form method="POST" action="{{ isset($aspirasi) ? route('siswa.update-aspirasi', $aspirasi->id) : route('siswa.store-aspirasi') }}">
            @csrf
            @if(isset($aspirasi))
                @method('PUT')
            @endif
            <div class="form-field">
                <label for="kategori_id">Kategori</label>
                <select id="kategori_id" name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ old('kategori_id', $aspirasi->kategori_id ?? '') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="lokasi">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi" placeholder="Contoh: Ruang Kelas 10, Kantin, Perpustakaan" value="{{ old('lokasi', $aspirasi->lokasi ?? '') }}" required>
            </div>
            <div class="form-field">
                <label for="ket">Deskripsi Aspirasi</label>
                <textarea id="ket" name="ket" placeholder="Jelaskan aspirasi atau pengaduan Anda dengan detail..." required>{{ old('ket', $aspirasi->ket ?? '') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">{{ isset($aspirasi) ? 'Perbarui Aspirasi' : 'Kirim Aspirasi' }}</button>
        </form>
    </div>
@endsection
