<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Feedback;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AspirationController extends Controller
{
    public function create()
    {
        $kategoris = Kategori::all();
        return view('siswa.form-aspirasi', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'lokasi' => ['required', 'string', 'max:120'],
            'ket' => ['required', 'string'],
        ]);

        Aspirasi::create([
            'user_id' => auth()->id(),
            'kategori_id' => $request->kategori_id,
            'lokasi' => $request->lokasi,
            'ket' => $request->ket,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('siswa.riwayat')->with('success', 'Aspirasi berhasil dibuat!');
    }

    public function edit($id)
    {
        $aspirasi = Aspirasi::findOrFail($id);
        if ($aspirasi->user_id !== auth()->id()) {
            abort(403);
        }

        $kategoris = Kategori::all();
        return view('siswa.form-aspirasi', compact('kategoris', 'aspirasi'));
    }

    public function update(Request $request, $id)
    {
        $aspirasi = Aspirasi::findOrFail($id);
        if ($aspirasi->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'lokasi' => ['required', 'string', 'max:120'],
            'ket' => ['required', 'string'],
        ]);

        $aspirasi->update([
            'kategori_id' => $request->kategori_id,
            'lokasi' => $request->lokasi,
            'ket' => $request->ket,
        ]);

        return redirect()->route('siswa.riwayat')->with('success', 'Aspirasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $aspirasi = Aspirasi::findOrFail($id);
        if ($aspirasi->user_id !== auth()->id()) {
            abort(403);
        }

        $aspirasi->delete();
        return redirect()->route('siswa.riwayat')->with('success', 'Aspirasi berhasil dihapus!');
    }

    public function riwayat()
    {
        $userAspirasi = auth()->user()->aspirasi();
        $aspirasis = $userAspirasi->with('kategori', 'feedback')->latest()->paginate(10);
        $totalAspirasi = $userAspirasi->count();
        $aspirasiMenunggu = $userAspirasi->where('status', 'Menunggu')->count();
        $aspirasiDiproses = $userAspirasi->where('status', 'Proses')->count();
        $aspirasiSelesai = $userAspirasi->where('status', 'Selesai')->count();

        return view('siswa.riwayat', compact('aspirasis', 'totalAspirasi', 'aspirasiMenunggu', 'aspirasiDiproses', 'aspirasiSelesai'));
    }

    public function detail($id)
    {
        $aspirasi = Aspirasi::findOrFail($id);
        
        if ($aspirasi->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $feedbacks = $aspirasi->feedback()->latest()->get();
        return view('siswa.detail-aspirasi', compact('aspirasi', 'feedbacks'));
    }
}
