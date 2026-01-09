<x-app-layout>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Manajemen Pengumuman</h1>
        <a href="{{ route('admin.pengumuman.create') }}" class="bg-yellow-400 text-black px-4 py-2 rounded font-bold">Buat Pengumuman</a>
    </div>

    <div class="bg-black rounded-2xl border border-zinc-800 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-zinc-800/50 text-zinc-400 text-xs uppercase">
                <tr>
                    <th class="px-6 py-4">Judul</th>
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-white divide-y divide-zinc-800">
                @foreach($announcements as $a)
                <tr>
                    <td class="px-6 py-4 font-medium">{{ $a->title }}</td>
                    <td class="px-6 py-4">{{ $a->date?->format('Y-m-d') }}</td>
                    <td class="px-6 py-4">{{ $a->published ? 'Diterbitkan' : 'Draft' }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.pengumuman.edit', $a->id) }}" class="text-yellow-400 font-bold mr-3">Edit</a>
                        <form action="{{ route('admin.pengumuman.destroy', $a->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 font-bold" onclick="return confirm('Hapus pengumuman ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $announcements->links() }}</div>
</x-app-layout>