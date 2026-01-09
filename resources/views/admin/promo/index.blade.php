<x-app-layout>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-black text-white">Manajemen Promo</h1>
            </div>
            <a href="{{ route('admin.promo.create') }}" class="px-4 py-2 bg-yellow-400 text-black rounded-2xl font-black">+ Tambah Promo</a>
        </div>

        <div class="bg-zinc-900/50 p-6 rounded-2xl border border-zinc-800">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-zinc-800">
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3">Nilai</th>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($promos as $p)
                        <tr class="border-b border-zinc-800">
                            <td class="px-4 py-3">{{ $p->nama_promo }}</td>
                            <td class="px-4 py-3">{{ $p->tipe }}</td>
                            <td class="px-4 py-3">{{ $p->nilai }}</td>
                            <td class="px-4 py-3">{{ $p->tanggal_mulai ?? '-' }} - {{ $p->tanggal_selesai ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $p->active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.promo.edit', $p->id) }}" class="text-zinc-400 mr-2">Edit</a>
                                <form action="{{ route('admin.promo.toggle', $p->id) }}" method="POST" class="inline-block">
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