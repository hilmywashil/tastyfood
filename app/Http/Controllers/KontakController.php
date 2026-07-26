<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        return view('pages.kontak');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'subjek' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pesan' => 'required|string',
        ]);

        Message::create(array_merge($validatedData, [
            'status' => 'belum_dibaca'
        ]));

        return redirect()->back()->with('success', 'Pesan Anda telah dikirim!');
    }
}
