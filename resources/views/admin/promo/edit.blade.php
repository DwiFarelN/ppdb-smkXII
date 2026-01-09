<x-app-layout>
    <div class="max-w-3xl mx-auto space-y-6">
        <h1 class="text-2xl font-black">Edit Promo</h1>
        <form action="{{ route('admin.promo.update', $promo->id) }}" method="POST" class="bg-zinc-900/50 p-6 rounded-2xl">
            @csrf
            @method('PUT')
            <div class="grid gap-4">
                <input type="text" name="nama_promo" value="{{ old('nama_promo', $promo->nama_promo) }}" class="w-full p-3 bg-black text-white rounded-2xl" required>
                <textarea name="deskripsi" class="w-full p-3 bg-black text-white rounded-2xl">{{ old('deskripsi', $promo->deskripsi) }}</textarea>
                <div class="grid grid-cols-2 gap-4">
                    <select name="tipe" class="p-3 bg-black text-white rounded-2xl">
                        <option value="percent" {{ $promo->tipe=='percent' ? 'selected' : '' }}>Percent</option>
                        <option value="nominal" {{ $promo->tipe=='nominal' ? 'selected' : '' }}>Nominal</option>
                    </select>
                    <input type="number" step="0.01" name="nilai" value="{{ old('nilai', $promo->nilai) }}" class="p-3 bg-black text-white rounded-2xl" required>
                </div>
                <select name="gelombang_id" class="p-3 bg-black text-white rounded-2xl">
                    <option value="">-- Pilih Gelombang (opsional) --</option>
                    @foreach($gelombangs as $g)
                        <option value="{{ $g->id }}" {{ $promo->gelombang_id == $g->id ? 'selected' : '' }}>{{ $g->nama_gelombang }} ({{ $g->tanggal_mulai }} - {{ $g->tanggal_selesai }})</option>
                    @endforeach
                </select>
                <div class="grid grid-cols-2 gap-4">
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $promo->tanggal_mulai) }}" class="p-3 bg-black text-white rounded-2xl">
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $promo->tanggal_selesai) }}" class="p-3 bg-black text-white rounded-2xl">
                </div>
                <label class="flex items-center gap-2"><input type="checkbox" name="active" {{ $promo->active ? 'checked' : '' }}> Aktifkan</label>
                <div class="flex gap-3">
                    <button class="px-4 py-2 bg-yellow-400 text-black rounded-2xl">Simpan</button>
                    <a href="{{ route('admin.promo') }}" class="px-4 py-2 bg-zinc-800 text-white rounded-2xl">Batal</a>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>