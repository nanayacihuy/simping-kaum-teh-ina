{{-- Daftar review (ReviewController). --}}
@extends('layouts.admin')
@section('title', 'Review')

@section('content')
    <h1 class="font-display text-3xl font-semibold">Review</h1>
    <p class="mt-2 text-sm text-warmgray">Review dan pesan dari form website (Beranda &amp; Kontak).</p>

    <div class="a-card mt-6 w-full overflow-x-auto">
        <table class="a-table">
            <thead><tr><th>Pengunjung</th><th>Perihal</th><th>Isi</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($messages as $message)
                <tr>
                    <td>
                        <span class="font-semibold">{{ $message->name }}</span>
                        @if ($message->phone)<span class="block text-[11px] text-warmgray">{{ $message->phone }}</span>@endif
                        @if ($message->email)<span class="block text-[11px] text-warmgray">{{ $message->email }}</span>@endif
                    </td>
                    <td>{{ $message->subject }}</td>
                    <td class="max-w-md">{{ $message->message }}</td>
                    <td><span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $message->is_read ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">{{ $message->is_read ? 'Dibaca' : 'Baru' }}</span></td>
                    <td class="whitespace-nowrap">{{ $message->created_at->format('d/m/Y H:i') }}</td>
                    <td class="space-y-2 whitespace-nowrap">
                        @unless ($message->is_read)
                            <form method="POST" action="{{ route('admin.reviews.read', $message) }}">@csrf @method('PATCH')<button class="a-link" type="submit">Tandai dibaca</button></form>
                        @endunless
                        @if (auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('admin.reviews.destroy', $message) }}" onsubmit="return confirm('Hapus review dari {{ e($message->name) }}?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-red-700 hover:underline" type="submit">Hapus</button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada review.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $messages->links() }}</div>
@endsection
