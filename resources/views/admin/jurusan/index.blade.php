<x-app-layout>
    <div class="space-y-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-black text-white italic tracking-tighter uppercase">
                    Data <span class="text-yellow-400">Jurusan</span>
                </h1>
                <p class="text-zinc-500 text-sm font-bold uppercase tracking-widest mt-1">Manajemen Program Keahlian</p>
            </div>
            
            <button class="bg-yellow-400 text-black px-6 py-3 rounded-2xl font-black uppercase text-xs tracking-widest hover:shadow-[0_0_20px_rgba(250,204,21,0.4)] transition-all">
                + Tambah Jurusan
            </button>
        </div>

        <div class="bg-zinc-900/50 border border-zinc-800 rounded-[2.5rem] overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-zinc-800">
                        <th class="px-8 py-6 text-[10px] font-black text-zinc-500 uppercase tracking-widest">Nama Jurusan</th>
                        <th class="px-8 py-6 text-[10px] font-black text-zinc-500 uppercase tracking-widest text-center">Total Pendaftar</th>
                        <th class="px-8 py-6 text-[10px] font-black text-zinc-500 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/50">
                    @foreach($jurusans as $j)
                    <tr class="hover:bg-zinc-800/20 transition-all">
                        <td class="px-8 py-6">
                            <span class="text-white font-bold uppercase italic tracking-tight">{{ $j->nama_jurusan }}</span>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="px-4 py-1 bg-zinc-800 text-yellow-400 rounded-full text-xs font-black">
                                {{ $j->pendaftarans_count }} Siswa
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <a href="{{ route('admin.jurusan.edit', $j->id) }}" class="text-zinc-500 hover:text-white font-bold text-xs uppercase mr-4">Edit</a>
                            <form action="#" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500/50 hover:text-red-500 font-bold text-xs uppercase">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>