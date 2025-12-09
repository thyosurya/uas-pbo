<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MahasiswaLoginController extends Controller
{
    public function showLoginForm(){
        // Jika sudah login sebagai mahasiswa, redirect ke dashboard mhs
        if (Auth::guard('mahasiswa')->check()) {
            return redirect()->route('mahasiswa.dashboard');
        }
        return view('auth.mahasiswa_login'); // Buat view ini
    }

    // Memproses login mahasiswa
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nim' => 'required|string', // Sesuaikan dengan nama kolom di database
            'password' => 'required|string',
        ]);

        // Coba login menggunakan guard 'mahasiswa'
        // Penting: sesuaikan key array agar cocok dengan nama kolom di database
        if (Auth::guard('mahasiswa')->attempt(['nim' => $request->nim, 'password' => $request->password], $request->boolean('remember'))) {
            $request->session()->regenerate();
            // Jika sukses, redirect ke dashboard mahasiswa
            return redirect()->intended(route('mahasiswa.dashboard'));
        }

        // Jika gagal
        return back()->withErrors([
            'nim' => 'NIM atau Password salah.',
        ])->onlyInput('nim');
    }

    // Proses logout mahasiswa
    public function logout(Request $request)
    {
        Auth::guard('mahasiswa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/'); // Redirect ke halaman utama
    }
}
