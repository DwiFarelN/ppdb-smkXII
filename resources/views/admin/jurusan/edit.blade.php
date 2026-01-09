<x-app-layout>
    <div class="space-y-6 max-w-3xl mx-auto">
        <div>
            <h1 class="text-3xl font-black text-white italic tracking-tighter uppercase">Edit <span class="text-yellow-400">Jurusan</span></h1>
            <p class="text-zinc-500 text-sm">Ubah kuota dan jumlah kelas untuk jurusan ini.</p>
        </div>

        <form action="{{ route('admin.jurusan.update', $jurusan->id) }}" method="POST" class="bg-zinc-900/50 p-8 rounded-2xl border border-zinc-800">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="text-sm text-zinc-400">Nama Jurusan</label>
                    <input type="text" name="nama_jurusan" value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-4 text-white" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm text-zinc-400">Kuota per Kelas</label>
                        <input type="number" name="kuota_per_kelas" value="{{ old('kuota_per_kelas', $jurusan->kuota_per_kelas ?? 30) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-4 text-white" required>
                    </div>
                    <div>
                        <label class="text-sm text-zinc-400">Jumlah Kelas (max)</label>
                        <input type="number" name="max_kelas" value="{{ old('max_kelas', $jurusan->max_kelas ?? 1) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-4 text-white" required>
                    </div>
                </div>

                <div>
                    <label class="text-sm text-zinc-400">Singkatan (opsional)</label>
                    <input type="text" name="singkatan" value="{{ old('singkatan', $jurusan->singkatan) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-4 text-white">
                </div>

                <div class="flex gap-3">
                    <button class="px-6 py-3 bg-yellow-400 text-black font-black rounded-2xl">Simpan</button>
                    <a href="{{ route('admin.jurusan') }}" class="px-6 py-3 bg-zinc-800 text-white font-black rounded-2xl">Batal</a>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>