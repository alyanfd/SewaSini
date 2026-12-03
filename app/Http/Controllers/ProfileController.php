<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        abort_unless(
            in_array($user->jenis_akun, ['pemilik', 'penyewa']),
            403
        );

        if ($user->jenis_akun === 'penyewa') {
            return view('edit-profile-penyewa', compact('user'));
        }

        return view('edit-profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        abort_unless(
            in_array($user->jenis_akun, ['pemilik', 'penyewa']),
            403
        );

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'phone.required' => 'Nomor telepon wajib diisi.',
        ]);

        // Password hanya diperbarui jika pengguna ingin menggantinya.
        if ($request->filled('password')) {

            $request->validate([
                'current_password' => 'required|string',
                'password' => 'required|string|min:8|confirmed',
            ], [
                'current_password.required' => 'Masukkan password lama.',
                'password.min' => 'Password baru minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
            ]);

            if (!Hash::check($request->current_password, $user->password)) {
                return back()
                    ->withErrors([
                        'current_password' => 'Password lama yang kamu masukkan salah.'
                    ]);
            }

            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        if ($user->jenis_akun === 'penyewa') {
            return redirect()
                ->route('profile.edit')
                ->with('success', 'Profil berhasil diperbarui.');
        }

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
