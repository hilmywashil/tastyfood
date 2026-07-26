<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        $carouselGaleri = Galeri::latest()->take(3)->get();
        $gridGaleri = Galeri::latest()->paginate(9);

        return view('pages.galeri', compact('carouselGaleri', 'gridGaleri'));
    }
}
