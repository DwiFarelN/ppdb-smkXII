<x-app-layout>
    <div class="py-12 bg-[#050505] min-h-screen text-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-black">Manajemen Pembayaran</h1>
                <form method="GET" class="flex items-center gap-2">
                    <select name="status" class="bg-black text-white rounded-lg px-3 py-2">
                        <option value="">Semua Status</option>
                        <option value="belum_bayar">Belum Bayar</option>
                        <option value="menunggu_konfirmasi">Menunggu Konfirmasi</option>
                        <option value="lunas">Lunas</option>
                    </select>
                    <button class="px-3 py-2 bg-yellow-400 text-black font-black rounded-lg">Filter</button>
                </form>
            </div>

            <div class="bg-zinc-900 p-6 rounded-2xl border border-white/5">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-zinc-400 uppercase text-xs">
                            <th class="py-3">No</th>
                            <th>Nama</th>
                            <th>NISN</th>
                            <th>Jurusan</th>
                            <th>Final Biaya</th>
                            <th>Nominal Dibayar</th>
                            <th>Status Bayar</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendaftarans as $i => $p)
                            <tr class="border-t border-white/5">
                                <td class="py-3">{{ $pendaftarans->firstItem() + $i }}</td>
                                <td class="font-bold">{{ $p->nama_lengkap }}</td>
                                <td>{{ $p->nisn }}</td>
                                <td>{{ $p->jurusan?->nama_jurusan }}</td>
                                <td>Rp {{ number_format($p->final_biaya ?? 0,0,',','.') }}</td>
                                <td>Rp {{ number_format($p->nominal_bayar ?? 0,0,',','.') }}</td>
                                <td class="font-black">{{ $p->status_pembayaran }}</td>
                                <td class="text-right">
                                    <a href="{{ route('admin.show', $p->id) }}" class="px-3 py-2 bg-zinc-800 rounded-lg">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-6">{{ $pendaftarans->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
