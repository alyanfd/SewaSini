<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kos;
use Illuminate\Http\Request;

class AdminKosController extends Controller
{
    public function index(Request $request)
    {
        $query = Kos::with('user')->latest();

        // Pencarian nama kos, lokasi, dan pemilik
        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('nama_kos', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($user) use ($keyword) {
                        $user->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        // Filter kategori kos
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $kos = $query->paginate(10)->withQueryString();

        $totalKos = Kos::count();

        return view('admin.kelola-kos', compact(
            'kos',
            'totalKos'
        ));
    }
}
