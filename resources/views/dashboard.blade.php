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
                </div>
            </div>

            <div class="bg-black/40 p-6 rounded-[2rem] border border-zinc-800 min-w-[200px] text-center">
                <p class="text-[10px] text-zinc-600 font-black uppercase tracking-[0.3em] mb-2">Status Seleksi</p>
                <p class="text-3xl font-black text-yellow-400 italic uppercase">{{ strtoupper($pendaftaran->status_ppdb) }}</p>
                <div class="mt-4 h-1 w-full bg-zinc-800 rounded-full overflow-hidden">
                    <div class="h-full bg-yellow-400 w-1/3 shadow-[0_0_10px_#facc15]"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION PEMBAYARAN --}}
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-zinc-900/50 p-8 rounded-[2.5rem] border border-zinc-800">
            <h3 class="text-white font-bold mb-4 uppercase text-xs tracking-widest text-yellow-400">Informasi Pembayaran</h3>
            <p class="text-zinc-400 text-xs leading-relaxed">Silahkan melunasi biaya pendaftaran sebesar <b>Rp 150.000</b> melalui rekening resmi sekolah:</p>
            <div class="mt-4 p-4 bg-black rounded-2xl border border-zinc-800">
                <p class="text-zinc-500 text-[10px] uppercase font-bold">Bank Jatim</p>
                <p class="text-white font-black text-xl tracking-widest">0123-456-789</p>
                <p class="text-zinc-400 text-[10px] uppercase">A/N SMKS ANTARTIKA 1 SIDOARJO</p>
            </div>
        </div>

        <div class="bg-zinc-900/50 p-8 rounded-[2.5rem] border border-zinc-800">
            @if($pendaftaran->status_pembayaran == 'belum_bayar')
                <form action="{{ route('pendaftaran.bayar') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="text-[10px] font-black text-zinc-500 uppercase tracking-widest mb-4 block">Upload Bukti Transfer</label>
                    <input type="file" name="bukti_pembayaran" required class="w-full text-xs text-zinc-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-yellow-400 file:text-black cursor-pointer">
                    <button type="submit" class="w-full mt-4 py-3 bg-zinc-800 text-white text-[10px] font-bold uppercase rounded-xl hover:bg-zinc-700 transition-all">
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            @elseif($pendaftaran->status_pembayaran == 'menunggu_konfirmasi')
                <div class="text-center py-6">
                    <div class="w-12 h-12 bg-blue-500/20 text-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="text-blue-500 font-black text-xs uppercase tracking-widest">Menunggu Konfirmasi</div>
                    <p class="text-zinc-500 text-[10px] mt-2 italic">Bukti pembayaran Anda sedang dicek oleh Panitia PPDB SMKS Antartika 1.</p>
                </div>
            @else
                <div class="text-center py-6">
                    <div class="w-12 h-12 bg-green-500/20 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div class="text-green-500 font-black text-xs uppercase tracking-widest">Pembayaran Valid</div>
                    <p class="text-zinc-500 text-[10px] mt-2">Pendaftaran Anda telah selesai dan terverifikasi.</p>
                </div>
            @endif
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
                                    <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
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
</x-app-layout>