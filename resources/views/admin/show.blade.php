<x-app-layout>
    <div class="py-12 bg-[#050505] min-h-screen text-white">
        <div class="max-w-4xl mx-auto px-6">
            <div class="mb-8 flex justify-between items-center">
                <a href="{{ route('admin.index') }}" class="text-zinc-500 hover:text-white flex items-center gap-2 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
                <span class="px-4 py-1 bg-yellow-400 text-black text-[10px] font-black rounded-full uppercase italic">Detail Calon Siswa</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="space-y-6">
                    <div class="bg-zinc-900 p-4 rounded-3xl border border-white/5">
                        <p class="text-[10px] font-black text-zinc-500 uppercase mb-4 tracking-widest text-center">Bukti Pembayaran</p>
                        @if($pendaftaran->bukti_pembayaran)
                            <img src="{{ asset('storage/' . $pendaftaran->bukti_pembayaran) }}" class="w-full rounded-2xl shadow-2xl">
                                alt="Bukti Bayar" 
                                class="w-full rounded-2xl shadow-2xl border border-white/10">
                        @else
                            <div class="aspect-[3/4] bg-black rounded-2xl flex items-center justify-center border-2 border-dashed border-zinc-800">
                                <span class="text-zinc-700 text-xs italic">Belum Ada Bukti</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="md:col-span-2 space-y-6">
                    <div class="bg-zinc-900 p-8 rounded-[2.5rem] border border-white/5 shadow-2xl">
                        <h3 class="text-2xl font-black italic uppercase tracking-tighter mb-8">{{ $pendaftaran->nama_lengkap }}</h3>
                        
                        <div class="grid grid-cols-2 gap-y-6 gap-x-4">
                            <div>
                                <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">Nomor Pendaftaran</p>
                                <p class="text-yellow-400 font-bold tracking-widest">{{ $pendaftaran->no_pendaftaran }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">Jurusan Pilihan</p>
                                <p class="text-white font-bold">{{ $pendaftaran->jurusan->nama_jurusan }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">NISN</p>
                                <p class="text-white font-bold">{{ $pendaftaran->nisn }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">Asal Sekolah</p>
                                <p class="text-white font-bold">{{ $pendaftaran->asal_sekolah }}</p>
                            </div>
                            <div class="col-span-2">
                                <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">Alamat Lengkap</p>
                                <p class="text-white font-medium text-sm leading-relaxed">{{ $pendaftaran->alamat }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">Final Biaya</p>
                                <p class="text-white font-bold">Rp {{ number_format($pendaftaran->final_biaya ?? 0,0,',','.') }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">Nominal Dibayar</p>
                                <p class="text-white font-bold">Rp {{ number_format($pendaftaran->nominal_bayar ?? 0,0,',','.') }}</p>
                            </div>
                        </div>

                        <div class="mt-12 flex gap-3 pt-8 border-t border-white/5">
                            <form action="{{ route('admin.verifikasi', [$pendaftaran->id, 'lunas']) }}" method="POST" class="flex-1">
                                @csrf
                                <button class="w-full py-4 bg-green-500 text-black font-black uppercase text-[10px] tracking-widest rounded-2xl hover:bg-green-400 transition-all">
                                    Konfirmasi Pembayaran
                                </button>
                            </form>
                            <form action="{{ route('admin.verifikasi', [$pendaftaran->id, 'belum_bayar']) }}" method="POST" class="flex-1">
                                @csrf
                                <button class="w-full py-4 bg-zinc-800 text-white font-black uppercase text-[10px] tracking-widest rounded-2xl hover:bg-red-500 transition-all">
                                    Tolak / Reset
                                </button>
                            </form>
                        </div>

                        <div class="mt-6 pt-6 border-t border-white/5">
                            <form action="{{ route('admin.pembayaran.set', $pendaftaran->id) }}" method="POST" class="flex items-center gap-3">
                                @csrf
                                <label class="text-xs text-zinc-400 font-black">Atur Target Pembayaran (Rp)</label>
                                <input type="number" name="final_biaya" value="{{ old('final_biaya', $pendaftaran->final_biaya ?? 0) }}" class="bg-black text-white py-2 px-3 rounded-lg border border-zinc-800">
                                <button class="py-2 px-4 bg-yellow-400 font-black rounded-lg">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>