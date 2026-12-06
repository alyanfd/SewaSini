<?php

namespace App\Http\Controllers;

use App\Models\UlasanWebsite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanWebsiteController extends Controller
{
    public function store(Request $request)
    {
        $ulasanWebsite = UlasanWebsite::with('user')
            ->latest()
            ->take(3)
            ->get();
        abort_unless(Auth::check(), 403);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|min:5|max:1000',
        ], [
            'rating.required' => 'Silakan berikan rating terlebih dahulu.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'komentar.required' => 'Kolom ulasan wajib diisi.',
            'komentar.min' => 'Ulasan minimal 5 karakter.',
            'komentar.max' => 'Ulasan maksimal 1000 karakter.',
        ]);

        UlasanWebsite::create([
            'user_id' => Auth::id(),
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'],
        ]);

        return redirect()
            ->route('home.public')
            ->with('success_ulasan', 'Terima kasih! Ulasan kamu berhasil dikirim.')
            ->withFragment('form-ulasan-website');
    }
}
