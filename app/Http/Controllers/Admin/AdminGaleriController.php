<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminGaleriController extends Controller
{
    public function index()
    {
        $carouselGaleri = Galeri::latest()->take(3)->get();
        $gridGaleri = Galeri::latest()->paginate(9);

        return view('admin.galeri.index', compact('carouselGaleri', 'gridGaleri'));
    }

    public function showCreate()
    {
        return view('admin.galeri.create');
    }

    public function store()
    {
        $data = request()->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        if (request()->hasFile('image')) {
            $imagePath = request()->file('image')->store('galeri_images', 'public');
            $data['image'] = $imagePath;
        }

        Galeri::create($data);

        return redirect()->route('admin.galeri')->with('success', 'Galeri created successfully.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Galeri $galeri)
    {
        $data = request()->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        if (request()->hasFile('image')) {
            if ($galeri->image) {
                Storage::disk('public')->delete($galeri->image);
            }

            $imagePath = request()->file('image')->store('galeri_images', 'public');
            $data['image'] = $imagePath;
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri')->with('success', 'Galeri updated successfully.');
    }

    public function destroy(Galeri $galeri)
    {
        if ($galeri->image) {
            Storage::disk('public')->delete($galeri->image);
        }

        $galeri->delete();

        return redirect()->route('admin.galeri')->with('success', 'Galeri deleted successfully.');
    }

}
