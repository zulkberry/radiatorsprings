<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TesPsikologi;

class TesPsikologiController extends Controller
{
    public function create()
    {
        return view('frontend.form-tes-psikologi');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'asal_sekolah' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'jenis_tes' => 'required|string|max:255',
            'skema_tes' => 'required|string|max:255',
            'tujuan' => 'nullable|string|max:500',
        ]);

        TesPsikologi::create($validated);

        return back()->with('success', 'Data berhasil dikirim!');
    }
}
