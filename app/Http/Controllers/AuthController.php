<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Aspirasi;
use App\Models\Feedback;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nis' => ['required'],
            'kelas' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt(['nis' => $credentials['nis'], 'kelas' => $credentials['kelas'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'nis' => 'NIS, kelas, atau password salah.',
        ])->onlyInput('nis');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'string', 'max:32', 'unique:users,nis'],
            'kelas' => ['required', 'string', 'max:32'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('status', 'Registrasi berhasil! Silakan masuk dengan akun Anda.');
    }

    public function logout(Request $request)
    {
        // Allow GET logout without CSRF (for direct /logout link)
        if ($request->isMethod('get')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login');
        }
        // POST/other: require CSRF as usual
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function dashboard()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $counts = [
            'aspirasi' => Aspirasi::count(),
            'kategori' => Kategori::count(),
            'feedback' => Feedback::count(),
        ];

        return view('dashboard', compact('counts'));
    }
}
