<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UlasanWebsite;
use Illuminate\Http\Request;

class AdminUlasanController extends Controller
{
    public function index(Request $request)
    {
        $query = UlasanWebsite::with('user');

        // Pencarian nama pengguna atau komentar
        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('komentar', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($user) use ($keyword) {
                        $user->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        // Filter rating
        if (in_array((int) $request->rating, [1, 2, 3, 4, 5])) {
            $query->where('rating', (int) $request->rating);
        }

        $ulasan = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $jumlahUlasan = UlasanWebsite::count();

        $ratingRataRata = UlasanWebsite::avg('rating') ?? 0;

        return view('admin.ulasan', compact(
            'ulasan',
            'jumlahUlasan',
            'ratingRataRata'
        ));
    }
}
