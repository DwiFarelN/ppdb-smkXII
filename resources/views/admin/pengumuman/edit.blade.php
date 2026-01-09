<x-app-layout>
    <h1 class="text-2xl font-bold text-white mb-4">Edit Pengumuman</h1>

    <form action="{{ route('admin.pengumuman.update', $announcement->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <div>
                <label class="text-sm text-zinc-400">Judul</label>
                <input name="title" value="{{ old('title', $announcement->title) }}" class="w-full mt-1 p-3 bg-zinc-900 rounded" required>
            </div>
            <div>
                <label class="text-sm text-zinc-400">Tanggal</label>
                <input type="date" name="date" value="{{ old('date', $announcement->date?->format('Y-m-d')) }}" class="w-full mt-1 p-3 bg-zinc-900 rounded">
            </div>
            <div>
                <label class="text-sm text-zinc-400">Isi</label>
                <textarea name="body" rows="6" class="w-full mt-1 p-3 bg-zinc-900 rounded" required>{{ old('body', $announcement->body) }}</textarea>
            </div>
            <div class="flex items-center gap-3">
                <label class="text-sm text-zinc-400">Terbitkan?</label>
                <input type="checkbox" name="published" value="1" {{ old('published', $announcement->published) ? 'checked' : '' }}>
            </div>

            <div>
                <button class="bg-yellow-400 text-black px-4 py-2 rounded font-bold">Perbarui</button>
            </div>
        </div>
    </form>
</x-app-layout>