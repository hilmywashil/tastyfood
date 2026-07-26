<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class BeritaController extends Controller
{
    public function index()
    {
        $latestBerita = Berita::where('status', 'published')->latest()->first();
        $othersBerita = Berita::where('status', 'published')
            ->where('id', '!=', $latestBerita->id)
            ->latest()
            ->paginate(8);

        return view('pages.berita', compact('latestBerita', 'othersBerita'));
    }

    public function show($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();

        return view('pages.details.berita-detail', compact('berita'));
    }
}
