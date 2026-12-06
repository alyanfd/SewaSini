<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminPenggunaController extends Controller
{
    public function index(Request $request)
    {
        // Hanya mengambil akun pemilik dan penyewa
        $query = User::whereIn('jenis_akun', ['pemilik', 'penyewa']);

        // Pencarian nama, email, dan nomor telepon
        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        // Filter jenis akun
        if (in_array($request->jenis_akun, ['pemilik', 'penyewa'])) {
            $query->where('jenis_akun', $request->jenis_akun);
        }

        $pengguna = $query->latest()->paginate(10)->withQueryString();

        // Ringkasan seluruh pengguna
        $totalPengguna = User::whereIn(
            'jenis_akun',
            ['pemilik', 'penyewa']
        )->count();

        $totalPemilik = User::where('jenis_akun', 'pemilik')->count();

        $totalPenyewa = User::where('jenis_akun', 'penyewa')->count();

        return view('admin.kelola-pengguna', compact(
            'pengguna',
            'totalPengguna',
            'totalPemilik',
            'totalPenyewa'
        ));
    }
}

