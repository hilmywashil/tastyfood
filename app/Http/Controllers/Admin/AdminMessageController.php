<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class AdminMessageController extends Controller
{
    public function index(Request $request)
    {
        $query = Message::query();

        if ($request->filled('status')) {
            if ($request->status === 'dibaca' || $request->status === 'dibaca') {
                $query->where('status', 'dibaca');
            } elseif ($request->status === 'belum_dibaca') {
                $query->where(function ($query) {
                    $query->where('status', '!=', 'dibaca')
                        ->orWhereNull('status');
                });
            }
        }

        $messages = $query->latest()->paginate(10)->withQueryString();

        return view('admin.message.index', compact('messages'));
    }

    public function show($id)
    {
        $message = Message::findOrFail($id);

        return view('admin.message.show', compact('message'));
    }

    public function markAsRead($id)
    {
        $message = Message::findOrFail($id);
        $message->status = 'dibaca';
        $message->save();

        return back()->with('success', 'Pesan berhasil ditandai sebagai dibaca.');
    }

    public function markAsUnread($id)
    {
        $message = Message::findOrFail($id);
        $message->status = 'belum_dibaca';
        $message->save();

        return back()->with('success', 'Pesan berhasil ditandai sebagai belum dibaca.');
    }

    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return redirect()->route('admin.message')->with('success', 'Pesan berhasil dihapus.');
    }
}
