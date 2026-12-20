<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Form Review / Pesan dari pengunjung (Beranda & Kontak) → tabel messages. */
class MessageController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', Rule::in(Message::SUBJECTS)],
            'message' => ['required', 'string', 'max:5000'],
        ]);
        $data['subject'] = $data['subject'] ?? Message::SUBJECT_REVIEW;

        Message::create($data);

        return redirect(url()->previous().'#form-review')
            ->with('pesan_terkirim', 'Terima kasih! Pesan / review Anda berhasil dikirim.');
    }
}
