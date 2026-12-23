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
        // 1. Validasi input dari form
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', Rule::in(Message::SUBJECTS)],
            'message' => ['required', 'string', 'max:5000'],
        ]);
        // 2. Jika perihal kosong, anggap sebagai Review
        if (empty($validated['subject'])) {
            $validated['subject'] = Message::SUBJECT_REVIEW;
        }

        // 3. Simpan ke database
        Message::create($validated);

        // 4. Kembali ke halaman asal, tepat di bagian form

        return redirect(url()->previous().'#form-review')
            ->with('pesan_terkirim', 'Terima kasih! Pesan / review Anda berhasil dikirim.');
    }
}
