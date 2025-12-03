<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Menampilkan semua review
    public function index()
    {
        $reviews = Review::latest()->get();
        return view('welcome', compact('reviews'));
    }

    // Menyimpan review baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string',
            'profil' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle upload foto
        $photoPath = null;
        if ($request->hasFile('profil')) {
            $photoPath = $request->file('profil')->store('reviews', 'public');
        }

        Review::create([
            'nama'          => $validated['nama'],
            'rating'        => $validated['rating'],
            'review'        => $validated['review'],
            'profil'        => $photoPath,
        ]);

        return redirect()->back()->with('success', 'Review berhasil ditambahkan!');
    }
}
