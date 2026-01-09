<x-app-layout>
    <div class="max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold text-white mb-4">Pengumuman</h1>

        @if($announcements->isEmpty())
            <div class="bg-black p-6 rounded-2xl border border-zinc-800 text-zinc-400">
                Belum ada pengumuman saat ini. Silakan cek kembali nanti.
            </div>
        @else
            <div class="space-y-4">
                @foreach($announcements as $a)
                    <div class="bg-black p-6 rounded-2xl border border-zinc-800">
                        <h3 class="text-lg font-bold text-white">{{ $a->title ?? 'Tanpa Judul' }}</h3>
                        <p class="text-zinc-400 text-sm">{{ optional($a->date)->format('Y-m-d') }}</p>
                        <div class="mt-3 text-zinc-300">{!! nl2br(e($a->body ?? '')) !!}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>