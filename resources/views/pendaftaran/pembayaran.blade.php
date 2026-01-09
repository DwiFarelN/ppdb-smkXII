<x-app-layout>
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-black text-white mb-4">Pembayaran Pendaftaran</h1>

        @if(! $pendaftaran)
            <div class="bg-red-600/20 p-6 rounded-2xl border border-red-800 text-red-200">
                <p class="font-bold">Kamu belum melakukan pendaftaran.</p>
                <p class="mt-2 text-sm">Silakan isi formulir pendaftaran terlebih dahulu di dashboard.</p>
                <a href="{{ route('siswa.dashboard') }}" class="inline-block mt-4 px-4 py-2 bg-yellow-400 text-black font-black rounded-xl">Ke Dashboard</a>
            </div>
        @else
            <div class="bg-zinc-900/50 p-6 rounded-2xl border border-zinc-800 mb-6">
                <p class="text-zinc-400">Nomor Pendaftaran: <span class="text-white font-black">{{ $pendaftaran->no_pendaftaran }}</span></p>
                <p class="text-zinc-400">Status Pembayaran: <span class="text-white font-black">{{ $pendaftaran->status_pembayaran }}</span></p>
                <p class="text-zinc-400">Jumlah: <span class="text-white font-black">Rp {{ number_format($pendaftaran->final_biaya ?? 150000,0,',','.') }}</span></p>
            </div>

            @if($pendaftaran->status_pembayaran == 'belum_bayar')
                <form action="{{ route('pendaftaran.bayar') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <label class="text-sm font-bold text-zinc-400">Upload Bukti Transfer (JPG/PNG)</label>
                    <input type="file" name="bukti_pembayaran" accept="image/*" required class="block w-full text-sm text-zinc-400" />
                    <button type="submit" class="px-6 py-3 bg-yellow-400 font-black text-black rounded-xl">Kirim Bukti Pembayaran</button>
                </form>
            @elseif($pendaftaran->status_pembayaran == 'menunggu_konfirmasi')
                <div class="p-6 bg-black/40 rounded-2xl border border-zinc-800 text-zinc-400">
                    <p class="font-black text-white">Menunggu Konfirmasi</p>
                    <p class="text-sm mt-2">Bukti pembayaran Anda sedang diperiksa oleh panitia.</p>
                </div>
            @else
                <div class="p-6 bg-black/40 rounded-2xl border border-zinc-800 text-zinc-400">
                    <p class="font-black text-white">Pembayaran telah lunas</p>
                    <p class="text-sm mt-2">Terima kasih. Jika perlu, Anda dapat mencetak kartu pendaftaran.</p>
                    <a href="{{ route('pendaftaran.cetak') }}" class="inline-block mt-4 px-4 py-2 bg-white text-black font-black rounded-xl">Cetak Kartu</a>
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
