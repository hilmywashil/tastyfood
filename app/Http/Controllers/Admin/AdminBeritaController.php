<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminBeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->paginate(10);

        return view('admin.berita.index', compact('beritas'));
    }

    public function showCreate()
    {
        return view('admin.berita.create');
    }

    public function store()
    {
        $data = request()->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'slug' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'tanggal' => 'required|date',
            'status' => 'required|in:draft,published',
        ]);

        $baseSlug = Str::slug($data['slug']);
        $slug = $baseSlug;
        $counter = 1;

        while (Berita::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $data['slug'] = $slug;

        if (request()->hasFile('image')) {
            $imagePath = request()->file('image')->store('berita_images', 'public');
            $data['image'] = $imagePath;
        }

        Berita::create($data);

        return redirect()->route('admin.berita')->with('success', 'Berita created successfully.');
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $data = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'slug' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'tanggal' => 'required|date',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('berita_images', 'public');
            $data['image'] = $imagePath;
        }

        $berita->update($data);

        return redirect()->route('admin.berita')->with('success', 'Berita updated successfully.');
    }

    public function destroy(Berita $berita)
    {

        if ($berita->image && Storage::disk('public')->exists($berita->image)) {
            Storage::disk('public')->delete($berita->image);
        }

        $berita->delete();

        return redirect()->route('admin.berita')->with('success', 'Berita deleted successfully.');
    }
}
