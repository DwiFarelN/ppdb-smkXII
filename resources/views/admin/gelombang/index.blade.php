<x-app-layout>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-black text-white">Manajemen Gelombang</h1>
            </div>
            <a href="{{ route('admin.gelombang.create') }}" class="px-4 py-2 bg-yellow-400 text-black rounded-2xl font-black">+ Tambah Gelombang</a>
        </div>

        <div class="bg-zinc-900/50 p-6 rounded-2xl border border-zinc-800">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-zinc-800">
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3">Biaya</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gelombangs as $g)
                        <tr class="border-b border-zinc-800">
                            <td class="px-4 py-3">{{ $g->nama_gelombang }}</td>
                            <td class="px-4 py-3">{{ $g->tanggal_mulai }} - {{ $g->tanggal_selesai }}</td>
                            <td class="px-4 py-3">Rp {{ number_format($g->biaya,0,',','.') }}</td>
                            <td class="px-4 py-3">{{ $g->active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.gelombang.edit', $g->id) }}" class="text-zinc-400 mr-2">Edit</a>
                                <form action="{{ route('admin.gelombang.toggle', $g->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button class="text-sm text-yellow-400">Toggle</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>