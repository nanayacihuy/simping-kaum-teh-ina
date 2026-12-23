<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;

/** Review: satu controller, satu tabel (`messages`). Admin: baca, tandai, hapus. Editor: baca, tandai. */
class ReviewController extends Controller
{
    /** Tampilkan daftar review. */
    public function index()
    {
        return view('admin.reviews', ['messages' => Message::latest()->paginate(15)]);
    }

    /** Tandai review sudah dibaca. */
    public function markRead(Message $message)
    {
        $message->update(['is_read' => true]);

        return back()->with('success', 'Review ditandai sudah dibaca.');
    }

    /** Hapus review. */
    public function destroy(Message $message)
    {
        $message->delete();

        return back()->with('success', 'Review berhasil dihapus.');
    }
}
