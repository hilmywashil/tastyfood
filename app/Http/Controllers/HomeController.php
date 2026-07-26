<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $latestBerita = Berita::where('status', 'published')->latest()->first();
        $othersBerita = Berita::where('status', 'published')
            ->where('id', '!=', $latestBerita->id)
            ->latest()
            ->take(4)
            ->get();
        
        $galeri = Galeri::latest()->take(6)->get();

        return view('pages.home', compact('latestBerita', 'othersBerita', 'galeri'));
    }
}
