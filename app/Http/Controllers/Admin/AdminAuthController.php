<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    // ==========================================
    // MENAMPILKAN HALAMAN LOGIN ADMIN
    // ==========================================
    public function showLogin()
    {
        // Jika sudah login sebagai admin, langsung ke dashboard
        if (Auth::check() && Auth::user()->jenis_akun === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }


    // ==========================================
    // PROSES LOGIN ADMIN
    // ==========================================
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Ambil pilihan Remember Me
        $remember = $request->boolean('remember');

        // Periksa email dan password
        if (!Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password yang kamu masukkan salah.',
                ])
                ->onlyInput('email');
        }

        // Regenerasi session setelah login
        $request->session()->regenerate();

        $user = Auth::user();

        // Pastikan akun yang login adalah admin
        if (!$user || $user->jenis_akun !== 'admin') {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'email' => 'Akun ini tidak memiliki akses administrator.',
                ])
                ->onlyInput('email');
        }

        // Catat waktu login terakhir
        $user->forceFill([
            'last_login_at' => now(),
        ])->save();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Selamat datang di Dashboard Admin!');
    }


    // ==========================================
    // MENAMPILKAN FORM PENDAFTARAN ADMIN
    // ==========================================
    public function showRegister()
    {
        return view('admin.daftar-akun');
    }


    // ==========================================
    // PROSES PENDAFTARAN ADMIN BARU
    // ==========================================
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Buat akun admin baru
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'jenis_akun' => 'admin',
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Akun admin berhasil didaftarkan!');
    }


    // ==========================================
    // LOGOUT ADMIN
    // ==========================================
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Kamu berhasil logout.');
    }
}
