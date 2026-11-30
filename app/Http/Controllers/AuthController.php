<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Proses Pendaftaran Akun
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'jenis_akun' => 'required|in:penyewa,pemilik',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'jenis_akun.required' => 'Silakan pilih jenis akun.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create($validated);

        // Catat waktu login pertama
        $user->forceFill([
            'last_login_at' => now(),
        ])->save();

        Auth::login($user);

        $request->session()->regenerate();

        if ($user->jenis_akun === 'pemilik') {
            return redirect()->route('home.pemilik');
        }

        return redirect()->route('home.public');
    }


    // Proses Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            // Simpan waktu login terakhir
            $user->forceFill([
                'last_login_at' => now(),
            ])->save();

            if ($user->jenis_akun === 'pemilik') {
                $halamanTujuan = route('home.pemilik');
            } else {
                $halamanTujuan = route('home.public');
            }

            return redirect()->intended($halamanTujuan)
                ->with('success', 'Login berhasil!');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password yang kamu masukkan salah.',
            ])
            ->onlyInput('email');
    }


    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home.public');
    }
}
