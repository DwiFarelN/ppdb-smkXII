<x-app-layout>
    <div class="max-w-3xl mx-auto space-y-6">
        <h1 class="text-2xl font-black">Edit Gelombang</h1>
        <form action="{{ route('admin.gelombang.update', $gelombang->id) }}" method="POST" class="bg-zinc-900/50 p-6 rounded-2xl">
            @csrf
            @method('PUT')
            <div class="grid gap-4">
                <input type="text" name="nama_gelombang" value="{{ old('nama_gelombang', $gelombang->nama_gelombang) }}" class="w-full p-3 bg-black text-white rounded-2xl" required>
                <div class="grid grid-cols-2 gap-4">
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $gelombang->tanggal_mulai) }}" class="p-3 bg-black text-white rounded-2xl" required>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $gelombang->tanggal_selesai) }}" class="p-3 bg-black text-white rounded-2xl" required>
                </div>
                <input type="number" name="biaya" value="{{ old('biaya', $gelombang->biaya) }}" class="w-full p-3 bg-black text-white rounded-2xl" required>
                <label class="flex items-center gap-2"><input type="checkbox" name="active" {{ $gelombang->active ? 'checked' : '' }}> Aktifkan</label>
                <div class="flex gap-3">
                    <button class="px-4 py-2 bg-yellow-400 text-black rounded-2xl">Simpan</button>
                    <a href="{{ route('admin.gelombang') }}" class="px-4 py-2 bg-zinc-800 text-white rounded-2xl">Batal</a>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>