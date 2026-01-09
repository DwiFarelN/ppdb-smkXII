<x-app-layout>
    <div class="max-w-4xl">
        <div class="mb-10">
            <h1 class="text-4xl font-black text-white italic uppercase tracking-tighter">
                Halo, <span class="text-yellow-400">{{ explode(' ', Auth::user()->name)[0] }}!</span>
            </h1>
            <p class="text-zinc-500 mt-2 font-medium">Selesaikan pendaftaranmu untuk memulai masa depan di SMK.</p>
        </div>

@if($pendaftaran)
    {{-- KARTU STATUS JIKA SUDAH DAFTAR --}}
    <div class="bg-zinc-900 rounded-[2.5rem] border border-yellow-400/20 p-8 shadow-2xl relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-yellow-400/5 blur-[100px]"></div>

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center relative z-10 gap-8">
            <div>
                <span class="px-4 py-1 bg-yellow-400 text-black text-[10px] font-black rounded-full uppercase italic">
                    Calon Siswa SMKS Antartika 1 Sidoarjo
                </span>
                <h2 class="text-6xl font-black text-white mt-4 tracking-tighter">{{ $pendaftaran->no_pendaftaran }}</h2>
                <p class="text-zinc-500 mt-4 italic">Jurusan: <span class="text-white font-bold not-italic">{{ $pendaftaran->jurusan->nama_jurusan }}</span></p>
                
                <div class="mt-8 flex gap-3">
                    <a href="{{ route('pendaftaran.cetak') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-white hover:bg-yellow-400 text-black rounded-2xl font-black uppercase text-xs tracking-widest transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Cetak Kartu Pendaftaran
                    </a>
                    <a href="{{ route('pendaftaran.edit') }}" class="inline-flex items-center gap-3 px-6 py-4 bg-zinc-800 hover:bg-zinc-700 text-white rounded-2xl font-black uppercase text-xs tracking-widest transition-all">
                        Edit Pendaftaran
                    </a>
                    <button id="cek_progres" class="inline-flex items-center gap-3 px-6 py-4 bg-zinc-800 hover:bg-zinc-700 text-white rounded-2xl font-black uppercase text-xs tracking-widest transition-all">
                        Cek Progres
                    </button>
                </div>
            </div>

            <div class="bg-black/40 p-6 rounded-[2rem] border border-zinc-800 min-w-[200px] text-center">
                <p class="text-[10px] text-zinc-600 font-black uppercase tracking-[0.3em] mb-2">Status Seleksi</p>
                <p class="text-3xl font-black text-yellow-400 italic uppercase">{{ strtoupper($pendaftaran->status_ppdb) }}</p>
                        <div class="mt-4 text-left">
                            <p class="text-[10px] text-zinc-500 uppercase font-bold mb-2">Progres Pendaftaran</p>
                            <div class="h-3 w-full bg-zinc-800 rounded-full overflow-hidden">
                                <div id="progress-bar-inner" class="h-full bg-yellow-400 shadow-[0_0_10px_#facc15]" style="width: {{ intval($pendaftaran->progress ?? 0) }}%;"></div>
                            </div>
                            <p id="progress-percent" class="text-xs text-zinc-400 mt-2 font-bold">{{ intval($pendaftaran->progress ?? 0) }}% lengkap</p>
                        </div>

                        {{-- Stepper --}}
                        <div class="mt-4 text-left">
                            @php
                                $steps = [
                                    ['key'=>'akademik','label'=>'Data Akademik','check'=>!empty($pendaftaran->nisn) && !empty($pendaftaran->nilai_rata_rata)],
                                    ['key'=>'pribadi','label'=>'Data Pribadi','check'=>!empty($pendaftaran->tempat_lahir) && !empty($pendaftaran->tanggal_lahir)],
                                    ['key'=>'ortu','label'=>'Kontak Keluarga','check'=>!empty($pendaftaran->nama_ayah) || !empty($pendaftaran->nama_wali)],
                                    ['key'=>'jurusan','label'=>'Pilihan Jurusan','check'=>!empty($pendaftaran->jurusan_id)],
                                    ['key'=>'pembayaran','label'=>'Pembayaran','check'=> $pendaftaran->status_pembayaran !== 'belum_bayar']
                                ];
                            @endphp
                            <ul class="space-y-3 mt-3">
                                @foreach($steps as $i => $s)
                                    <li class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $s['check'] ? 'bg-yellow-400 text-black' : 'bg-zinc-800 text-zinc-400' }} font-black">{{ $s['check'] ? '✓' : $loop->index + 1 }}</div>
                                        <div>
                                            <div class="text-sm font-black {{ $s['check'] ? 'text-white' : 'text-zinc-400' }}">{{ $s['label'] }}</div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
            </div>
        </div>
    </div>

    {{-- SECTION PEMBAYARAN --}}
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-zinc-900/50 p-8 rounded-[2.5rem] border border-zinc-800">
            <h3 class="text-white font-bold mb-4 uppercase text-xs tracking-widest text-yellow-400">Informasi Pembayaran</h3>
            <p class="text-zinc-400 text-xs leading-relaxed">Silahkan melunasi biaya pendaftaran melalui halaman pembayaran.</p>
            <div class="mt-4 p-4 bg-black rounded-2xl border border-zinc-800">
                <p class="text-zinc-500 text-[10px] uppercase font-bold">Bank Jatim</p>
                <p class="text-white font-black text-xl tracking-widest">0123-456-789</p>
                <p class="text-zinc-400 text-[10px] uppercase">A/N SMKS ANTARTIKA 1 SIDOARJO</p>
            </div>
            <a href="{{ route('pembayaran') }}" class="inline-block mt-4 px-6 py-3 bg-yellow-400 text-black font-black rounded-xl">Buka Pembayaran</a>
        </div>

        <div class="bg-zinc-900/50 p-8 rounded-[2.5rem] border border-zinc-800 text-center">
            <h3 class="text-white font-bold mb-4 uppercase text-xs tracking-widest">Status Pembayaran</h3>
            <p class="text-zinc-400 mb-4">Status saat ini: <span class="text-white font-black">{{ $pendaftaran->status_pembayaran }}</span></p>
            <a href="{{ route('pembayaran') }}" class="inline-block px-6 py-3 bg-zinc-800 text-white font-black rounded-xl">Kelola Pembayaran</a>
        </div>
    </div>

        @else
            {{-- FORMULIR PENDAFTARAN --}}
            <form action="{{ route('pendaftaran.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Data Sekolah --}}
                    <div class="bg-zinc-900/50 p-8 rounded-[2.5rem] border border-zinc-800 space-y-6">
                        <h3 class="text-sm font-black text-white uppercase tracking-widest border-b border-zinc-800 pb-4 italic">Data Akademik</h3>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase tracking-widest mb-2 block">NISN</label>
                            <input type="text" name="nisn" required maxlength="10" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white focus:border-yellow-400 outline-none border transition-all">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase tracking-widest mb-2 block">Asal Sekolah</label>
                            <input type="text" name="asal_sekolah" required class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white focus:border-yellow-400 outline-none border transition-all">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase tracking-widest mb-2 block">Nilai Rata-rata Rapor</label>
                            <input type="number" step="0.01" name="nilai_rata_rata" required class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white focus:border-yellow-400 outline-none border transition-all">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase tracking-widest mb-2 block">Pilihan Jurusan</label>
                            <select name="jurusan_id" required class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white focus:border-yellow-400 border outline-none">
                                @foreach($jurusans as $j)
                                    <option value="{{ $j->id }}" {{ $j->remaining_slots == 0 ? 'disabled' : '' }}>
                                        {{ $j->nama_jurusan }} @if($j->remaining_slots == 0) (Penuh) @else (Sisa: {{ $j->remaining_slots }}) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Data Orang Tua --}}
                    <div class="bg-zinc-900/50 p-8 rounded-[2.5rem] border border-zinc-800 space-y-6">
                        <div class="flex justify-between items-center border-b border-zinc-800 pb-4">
                            <h3 class="text-sm font-black text-white uppercase tracking-widest italic">Kontak Keluarga</h3>
                            <select id="pilih_kontak" class="bg-zinc-800 border-none rounded-full text-[10px] text-white px-3 py-1 font-bold outline-none cursor-pointer">
                                <option value="ortu">Orang Tua</option>
                                <option value="wali">Wali</option>
                            </select>
                        </div>
                        
                        <div id="form_ortu" class="space-y-4">
                            <input type="text" name="nama_ayah" placeholder="Nama Lengkap Ayah" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white border outline-none focus:border-yellow-400 transition-all">
                            <input type="text" name="nama_ibu" placeholder="Nama Lengkap Ibu" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white border outline-none focus:border-yellow-400 transition-all">
                        </div>

                        <div id="form_wali" class="hidden">
                            <input type="text" name="nama_wali" placeholder="Nama Lengkap Wali" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white border outline-none focus:border-yellow-400 transition-all">
                        </div>

                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase tracking-widest mb-2 block">No. HP Orang Tua (WhatsApp)</label>
                            <input type="text" name="no_hp_ortu" required placeholder="08xxxxxxxx" class="w-full bg-yellow-400/5 border-yellow-400/20 rounded-2xl py-4 px-5 text-yellow-400 font-bold border outline-none text-center focus:border-yellow-400 transition-all">
                        </div>
                    </div>
                </div>

                <div class="mt-6 bg-zinc-900/50 p-8 rounded-[2.5rem] border border-zinc-800 space-y-6">
                    <h3 class="text-sm font-black text-white uppercase tracking-widest border-b border-zinc-800 pb-4 italic">Data Pribadi & Alamat</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                                <option value="">Pilih</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Agama</label>
                            <input type="text" name="agama" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Tinggi Badan (cm)</label>
                            <input type="number" name="tinggi_badan" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Berat Badan (kg)</label>
                            <input type="number" name="berat_badan" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">NIK</label>
                            <input type="text" name="nik" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Anak Ke-</label>
                            <input type="number" name="anak_ke" min="1" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>

                        <div class="md:col-span-2">
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Alamat Lengkap</label>
                            <textarea name="alamat" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white" rows="3"></textarea>
                        </div>

                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Desa</label>
                            <input type="text" name="desa" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">RT / RW</label>
                            <input type="text" name="rt_rw" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Kelurahan</label>
                            <input type="text" name="kelurahan" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Kecamatan</label>
                            <input type="text" name="kecamatan" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Kode Pos</label>
                            <input type="text" name="kode_pos" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">Kota</label>
                            <input type="text" name="kota" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-zinc-500 uppercase mb-2 block">No. HP</label>
                            <input type="text" name="no_hp" class="w-full bg-black border-zinc-800 rounded-2xl py-3 px-5 text-white">
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full py-5 bg-yellow-400 text-black font-black uppercase tracking-[0.3em] rounded-[2rem] hover:shadow-[0_0_30px_rgba(250,204,21,0.4)] transition-all">
                    Kirim Data Pendaftaran
                </button>
            </form>
        @endif
    </div>

    <script>
        const selectKontak = document.getElementById('pilih_kontak');
        const formOrtu = document.getElementById('form_ortu');
        const formWali = document.getElementById('form_wali');

        if(selectKontak) {
            selectKontak.addEventListener('change', function() {
                if (this.value === 'ortu') {
                    formOrtu.classList.remove('hidden');
                    formWali.classList.add('hidden');
                } else {
                    formOrtu.classList.add('hidden');
                    formWali.classList.remove('hidden');
                }
            });
        }
    </script>
    <script>
        const cekBtn = document.getElementById('cek_progres');
        const progressBarInner = document.getElementById('progress-bar-inner');
        const progressPercent = document.getElementById('progress-percent');

        if (cekBtn) {
            cekBtn.addEventListener('click', async function() {
                try {
                    const res = await fetch("{{ route('pendaftaran.progress') }}", { headers: { 'Accept': 'application/json' } });
                    if (! res.ok) {
                        const err = await res.json().catch(()=>({ error: 'Gagal mengambil data' }));
                        return alert(err.error || 'Gagal mengambil progres');
                    }
                    const data = await res.json();
                    const p = parseInt(data.progress || 0);
                    if (progressBarInner) progressBarInner.style.width = p + '%';
                    if (progressPercent) progressPercent.textContent = p + '% lengkap';
                    alert('Progres: ' + p + '%, Status: ' + (data.status || '-'));
                } catch (e) {
                    alert('Terjadi kesalahan saat mengambil progres.');
                }
            });
        }
    </script>
</x-app-layout>