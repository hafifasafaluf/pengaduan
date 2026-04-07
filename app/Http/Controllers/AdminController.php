<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Feedback;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalAspirasi = Aspirasi::count();
        $aspirasiBaru = Aspirasi::where('status', 'Menunggu')->count();
        $aspirasiBiasaDiproses = Aspirasi::where('status', 'Proses')->count();
        $aspirasiBiasaSelesai = Aspirasi::where('status', 'Selesai')->count();

        return view('admin.dashboard', compact(
            'totalAspirasi',
            'aspirasiBaru',
            'aspirasiBiasaDiproses',
            'aspirasiBiasaSelesai'
        ));
    }

    public function aspirasi(Request $request)
    {
        $query = Aspirasi::with('user', 'kategori', 'feedback');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->kategori_id) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->tanggal) {
            $query->whereDate('created_at', $request->tanggal);
        }

        if ($request->bulan) {
            $query->whereYear('created_at', substr($request->bulan, 0, 4))
                  ->whereMonth('created_at', substr($request->bulan, 5, 2));
        }

        $kategoris = Kategori::all();
        $siswas = User::where('role', 'siswa')->get();

        $aspirasis = $query->latest()->paginate(15);
        $statuses = ['Menunggu', 'Proses', 'Selesai'];

        return view('admin.aspirasi', compact('aspirasis', 'statuses', 'kategoris', 'siswas'));
    }

    public function updateStatus(Request $request, $id)
    {
        $aspirasi = Aspirasi::findOrFail($id);
        $request->validate([
            'status' => ['required', 'in:Menunggu,Proses,Selesai'],
        ]);

        $aspirasi->update(['status' => $request->status]);

        return back()->with('success', 'Status aspirasi berhasil diperbarui!');
    }

    public function feedback($aspirasi_id)
    {
        $aspirasi = Aspirasi::findOrFail($aspirasi_id);
        $feedbacks = $aspirasi->feedback()->latest()->get();

        return view('admin.feedback', compact('aspirasi', 'feedbacks'));
    }

    public function storeFeedback(Request $request, $aspirasi_id)
    {
        $aspirasi = Aspirasi::findOrFail($aspirasi_id);

        $request->validate([
            'pesan' => ['required', 'string'],
        ]);

        Feedback::create([
            'aspirasi_id' => $aspirasi->id,
            'user_id' => auth()->id(),
            'pesan' => $request->pesan,
            'status' => 'Balasan Admin',
        ]);

        return back()->with('success', 'Feedback berhasil dikirim!');
    }
}
