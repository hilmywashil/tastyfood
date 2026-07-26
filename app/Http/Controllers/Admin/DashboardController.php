<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Message;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $beritaCount = Berita::all()->count();
        $galeriCount = Galeri::all()->count();
        $unreadMessageCount = Message::where('status', 'belum_dibaca')->count();

        $messages = Message::latest()->take(10)->get();

        $beritas = Berita::select('id', 'judul', 'image', 'created_at')
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'type' => 'Berita',
                    'judul' => $item->judul,
                    'image' => $item->image,
                    'created_at' => $item->created_at,
                ];
            });

        $galeris = Galeri::select('id', 'judul', 'image', 'created_at')
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'type' => 'Galeri',
                    'judul' => $item->judul,
                    'image' => $item->image,
                    'created_at' => $item->created_at,
                ];
            });

        $dataTerbaru = $beritas->merge($galeris)
            ->sortByDesc('created_at')
            ->take(10)
            ->values();

        return view('admin.dashboard', compact('beritaCount', 'galeriCount', 'dataTerbaru', 'unreadMessageCount', 'messages'));
    }

}
