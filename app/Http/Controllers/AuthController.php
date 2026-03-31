<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;

class AuthController extends Controller
{
    // 1. Fungsi menampilkan halaman form register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // 2. Fungsi memproses data pendaftaran siswa baru
    public function register(Request $request)
    {
        // Validasi input (Pastikan NIS belum pernah terdaftar)
        $request->validate([
            'nis' => 'required|numeric|unique:siswas,nis',
            'kelas' => 'required|string|max:10',
            'password' => 'required|min:6|confirmed', // 'confirmed' berarti harus sama dengan input password_confirmation
        ], [
            'nis.required' => 'NIS wajib diisi!',
            'nis.numeric' => 'NIS harus berupa angka!',
            'nis.unique' => 'NIS ini sudah terdaftar!',
            'kelas.required' => 'Kelas wajib diisi!',
            'password.required' => 'Password wajib diisi!',
            'password.min' => 'Password minimal 6 karakter!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!'
        ]);

        // Simpan data siswa baru ke database
        Siswa::create([
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'password' => Hash::make($request->password),
        ]);

        // Kembalikan ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login dengan NIS Anda.');
    }

    // 1. Fungsi menampilkan halaman form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // 2. Fungsi memproses data login (Siswa & Admin)
    public function login(Request $request)
    {
        // Validasi input form
        $request->validate([
            'username_or_nis' => 'required',
            'password' => 'required'
        ], [
            'username_or_nis.required' => 'Username atau NIS wajib diisi!',
            'password.required' => 'Password wajib diisi!'
        ]);

        // A. Coba login sebagai ADMIN (Cek ke tabel admins)
        if (Auth::guard('admin')->attempt(['username' => $request->username_or_nis, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        // B. Coba login sebagai SISWA (Cek ke tabel siswas)
        if (Auth::guard('siswa')->attempt(['nis' => $request->username_or_nis, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('siswa.dashboard');
        }

        // C. Jika username/NIS atau password salah
        return back()->withErrors([
            'loginError' => 'Username/NIS atau Password salah!',
        ])->withInput();
    }

    // 3. Fungsi Logout
    public function logout(Request $request)
    {
        // Logout dari semua guard
        if(Auth::guard('admin')->check()){
            Auth::guard('admin')->logout();
        } elseif(Auth::guard('siswa')->check()){
            Auth::guard('siswa')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
