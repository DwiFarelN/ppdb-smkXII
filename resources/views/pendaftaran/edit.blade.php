<x-app-layout>
    <div class="max-w-4xl mx-auto">
        <h1 class="text-2xl font-black text-white mb-6">Edit Pendaftaran</h1>

        <form action="{{ route('pendaftaran.update', $pendaftaran->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Data Akademik --}}
                <div class="bg-zinc-900/50 p-8 rounded-[2.5rem] border border-zinc-800 space-y-6">
                    <h3 class="text-sm font-black text-white uppercase tracking-widest border-b border-zinc-800 pb-4 italic">Data Akademik</h3>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase tracking-widest mb-2 block">NISN</label>
                        <input type="text" name="nisn" required maxlength="10" value="{{ old('nisn', $pendaftaran->nisn) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white focus:border-yellow-400 outline-none border transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase tracking-widest mb-2 block">Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" required value="{{ old('asal_sekolah', $pendaftaran->asal_sekolah) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white focus:border-yellow-400 outline-none border transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase tracking-widest mb-2 block">Nilai Rata-rata Rapor</label>
                        <input type="number" step="0.01" name="nilai_rata_rata" required value="{{ old('nilai_rata_rata', $pendaftaran->nilai_rata_rata) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white focus:border-yellow-400 outline-none border transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase tracking-widest mb-2 block">Pilihan Jurusan</label>
                        <select name="jurusan_id" required class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white focus:border-yellow-400 border outline-none">
                            @foreach($jurusans as $j)
                                <option value="{{ $j->id }}" {{ $pendaftaran->jurusan_id == $j->id ? 'selected' : '' }} {{ $j->remaining_slots == 0 && $pendaftaran->jurusan_id != $j->id ? 'disabled' : '' }}>
                                    {{ $j->nama_jurusan }} @if($j->remaining_slots == 0 && $pendaftaran->jurusan_id != $j->id) (Penuh) @else (Sisa: {{ $j->remaining_slots }}) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Data Orang Tua --}}
                <div class="bg-zinc-900/50 p-8 rounded-[2.5rem] border border-zinc-800 space-y-6">
                    <div class="flex justify-between items-center border-b border-zinc-800 pb-4">
                        <h3 class="text-sm font-black text-white uppercase tracking-widest italic">Kontak Keluarga</h3>
                    </div>
                    <div>
                        <input type="text" name="nama_ayah" placeholder="Nama Lengkap Ayah" value="{{ old('nama_ayah', $pendaftaran->nama_ayah) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white border outline-none focus:border-yellow-400 transition-all">
                    </div>
                    <div>
                        <input type="text" name="nama_ibu" placeholder="Nama Lengkap Ibu" value="{{ old('nama_ibu', $pendaftaran->nama_ibu) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white border outline-none focus:border-yellow-400 transition-all">
                    </div>
                    <div>
                        <input type="text" name="nama_wali" placeholder="Nama Lengkap Wali" value="{{ old('nama_wali', $pendaftaran->nama_wali) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white border outline-none focus:border-yellow-400 transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase tracking-widest mb-2 block">No. HP Orang Tua (WhatsApp)</label>
                        <input type="text" name="no_hp_ortu" required placeholder="08xxxxxxxx" value="{{ old('no_hp_ortu', $pendaftaran->no_hp_ortu) }}" class="w-full bg-yellow-400/5 border-yellow-400/20 rounded-2xl py-4 px-5 text-yellow-400 font-bold border outline-none text-center focus:border-yellow-400 transition-all">
                    </div>
                </div>
            </div>

            <div class="mt-6 bg-zinc-900/50 p-8 rounded-[2.5rem] border border-zinc-800 space-y-6">
                <h3 class="text-sm font-black text-white uppercase tracking-widest border-b border-zinc-800 pb-4 italic">Data Pribadi & Alamat</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $pendaftaran->tempat_lahir) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($pendaftaran->tanggal_lahir)->format('Y-m-d')) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                            <option value="">Pilih</option>
                            <option value="L" {{ $pendaftaran->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ $pendaftaran->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Agama</label>
                        <input type="text" name="agama" value="{{ old('agama', $pendaftaran->agama) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Tinggi Badan (cm)</label>
                        <input type="number" name="tinggi_badan" value="{{ old('tinggi_badan', $pendaftaran->tinggi_badan) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Berat Badan (kg)</label>
                        <input type="number" name="berat_badan" value="{{ old('berat_badan', $pendaftaran->berat_badan) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">NIK</label>
                        <input type="text" name="nik" value="{{ old('nik', $pendaftaran->nik) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Anak Ke-</label>
                        <input type="number" name="anak_ke" min="1" value="{{ old('anak_ke', $pendaftaran->anak_ke) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Alamat Lengkap</label>
                        <textarea name="alamat" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white" rows="3">{{ old('alamat', $pendaftaran->alamat) }}</textarea>
                    </div>

                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Desa</label>
                        <input type="text" name="desa" value="{{ old('desa', $pendaftaran->desa) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">RT / RW</label>
                        <input type="text" name="rt_rw" value="{{ old('rt_rw', $pendaftaran->rt_rw) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Kelurahan</label>
                        <input type="text" name="kelurahan" value="{{ old('kelurahan', $pendaftaran->kelurahan) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Kecamatan</label>
                        <input type="text" name="kecamatan" value="{{ old('kecamatan', $pendaftaran->kecamatan) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Kode Pos</label>
                        <input type="text" name="kode_pos" value="{{ old('kode_pos', $pendaftaran->kode_pos) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Kota</label>
                        <input type="text" name="kota" value="{{ old('kota', $pendaftaran->kota) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">No. HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $pendaftaran->no_hp) }}" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                    </div>
                </div>

            <button type="submit" class="w-full py-5 bg-yellow-400 text-black font-black uppercase tracking-[0.3em] rounded-[2rem] hover:shadow-[0_0_30px_rgba(250,204,21,0.4)] transition-all">
                Simpan Perubahan Pendaftaran
            </button>
        </form>
    </div>
</x-app-layout>
