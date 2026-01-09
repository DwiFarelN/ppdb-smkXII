<x-app-layout>
    <div class="py-12 bg-[#050505] min-h-screen text-white">
        <div class="max-w-7xl mx-auto px-6">
            
            {{-- Header Section --}}
            <div class="mb-10 flex flex-col md:flex-row md:justify-between md:items-end gap-6">
                <div>
                    <h2 class="text-3xl font-black uppercase italic tracking-tighter">Panel <span class="text-yellow-400">Admin</span></h2>
                    <p class="text-zinc-500 text-sm">Manajemen Data Calon Siswa SMKS Antartika 1 Sidoarjo</p>
                </div>
                
                {{-- Statistik Ringkas --}}
                <div class="flex gap-4">
                    <div class="bg-zinc-900 px-6 py-3 rounded-2xl border border-white/5">
                        <span class="text-zinc-500 text-[10px] font-black uppercase block tracking-widest">Total Pendaftar</span>
                        <span class="text-yellow-400 font-black text-xl">{{ \App\Models\Pendaftaran::count() }}</span>
                    </div>
                    <div class="bg-zinc-900 px-6 py-3 rounded-2xl border border-white/5">
                        <span class="text-zinc-500 text-[10px] font-black uppercase block tracking-widest">Perlu Verifikasi</span>
                        <span class="text-red-500 font-black text-xl">{{ \App\Models\Pendaftaran::where('status_pembayaran', 'menunggu_konfirmasi')->count() }}</span>
                    </div>
                </div>
            </div>

            {{-- Filter & Search Bar --}}
                <div class="mb-8 flex flex-col md:flex-row gap-4 justify-between items-center">
                {{-- Filter Status --}}
                <div class="flex bg-zinc-900/50 p-1.5 rounded-2xl border border-white/5 overflow-x-auto w-full md:w-auto">
                    <a href="{{ route('admin.index') }}" 
                       class="px-5 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ !request('status') ? 'bg-yellow-400 text-black' : 'text-zinc-500 hover:text-white' }}">
                        Semua
                    </a>
                    <a href="{{ route('admin.index', ['status' => 'menunggu_konfirmasi']) }}" 
                       class="px-5 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ request('status') == 'menunggu_konfirmasi' ? 'bg-blue-600 text-white' : 'text-zinc-500 hover:text-white' }}">
                        Perlu Dicek
                    </a>
                    <a href="{{ route('admin.index', ['status' => 'lunas']) }}" 
                       class="px-5 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ request('status') == 'lunas' ? 'bg-green-600 text-white' : 'text-zinc-500 hover:text-white' }}">
                        Lunas
                    </a>
                </div>

                {{-- Search Form --}}
                <div class="flex items-center gap-3 w-full md:w-auto">
                    <a href="{{ route('admin.export', request()->only(['status','search'])) }}" class="text-[10px] font-black uppercase px-4 py-2 bg-zinc-800 hover:bg-zinc-700 rounded-2xl tracking-widest">Export CSV</a>
                    <form action="{{ route('admin.index') }}" method="GET" class="relative w-full md:w-80">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari Nama atau NISN..." 
                           class="w-full bg-zinc-900 border-white/5 rounded-2xl px-5 py-3 text-sm focus:ring-yellow-400 focus:border-yellow-400 text-white placeholder:text-zinc-600 transition-all">
                    <button type="submit" class="absolute right-4 top-3.5 text-zinc-500 hover:text-yellow-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                    </form>
                </div>
            </div>

            {{-- Table Section --}}
            <div class="bg-zinc-900/50 rounded-[2.5rem] border border-white/5 overflow-hidden shadow-2xl">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-zinc-900 border-b border-white/5">
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest text-zinc-500">No. Daftar</th>
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest text-zinc-500">Nama Siswa</th>
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest text-zinc-500">Jurusan</th>
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest text-zinc-500">Bukti Bayar</th>
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest text-zinc-500">Status</th>
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest text-zinc-500 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($pendaftarans as $p)
                        <tr class="hover:bg-white/[0.02] transition-colors group">
                            <td class="p-6 font-bold text-yellow-400">{{ $p->no_pendaftaran }}</td>
                            <td class="p-6">
                                <a href="{{ route('admin.show', $p->id) }}" class="block">
                                    <p class="font-bold group-hover:text-yellow-400 transition-colors uppercase tracking-tight">{{ $p->nama_lengkap }}</p>
                                    <p class="text-[10px] text-zinc-500 uppercase tracking-tighter">{{ $p->asal_sekolah }}</p>
                                    <span class="text-[8px] text-zinc-600 font-bold uppercase">NISN: {{ $p->nisn }}</span>
                                </a>
                            </td>
                            <td class="p-6 text-xs font-medium">{{ $p->jurusan->nama_jurusan }}</td>
                            <td class="p-6">
                                @if($p->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $p->bukti_pembayaran) }}" target="_blank" class="flex items-center gap-2 text-blue-400 hover:text-blue-300 text-[10px] font-bold uppercase italic">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-zinc-700 text-[10px] font-bold uppercase italic tracking-widest">Belum Upload</span>
                                @endif
                            </td>
                            <td class="p-6">
                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest 
                                    {{ $p->status_pembayaran == 'lunas' ? 'bg-green-500/10 text-green-500 border border-green-500/20' : 
                                       ($p->status_pembayaran == 'menunggu_konfirmasi' ? 'bg-blue-500/10 text-blue-500 border border-blue-500/20' : 'bg-yellow-500/10 text-yellow-500 border border-yellow-500/20') }}">
                                    {{ str_replace('_', ' ', $p->status_pembayaran) }}
                                </span>
                            </td>
                            <td class="p-6">
                                <div class="flex justify-center gap-2">
                                    <form action="{{ route('admin.verifikasi', [$p->id, 'lunas']) }}" method="POST">
                                        @csrf
                                        <button title="Konfirmasi Lunas" class="p-2 bg-green-500/10 text-green-500 rounded-lg hover:bg-green-500 hover:text-white transition-all shadow-lg shadow-green-500/10">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.verifikasi', [$p->id, 'belum_bayar']) }}" method="POST">
                                        @csrf
                                        <button title="Batalkan/Tolak" class="p-2 bg-red-500/10 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition-all shadow-lg shadow-red-500/10">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-20 text-center">
                                <p class="text-zinc-600 font-bold uppercase tracking-[0.3em] text-xs">Data tidak ditemukan</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-6 bg-zinc-900/40 border-t border-white/5">
                    {{ $pendaftarans->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>