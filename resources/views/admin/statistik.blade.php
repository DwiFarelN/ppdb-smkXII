<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-zinc-900 overflow-hidden shadow-sm sm:rounded-lg p-10 border border-zinc-800">
                <h1 class="text-3xl font-black text-white italic">
                    HALO ADMIN, INI HALAMAN <span class="text-yellow-400">STATISTIK</span>
                </h1>
                <p class="text-zinc-500 mt-2">Jika kamu melihat tulisan ini, berarti sistem sudah benar.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
                    <div class="bg-black p-6 rounded-2xl border border-zinc-800">
                        <p class="text-zinc-500 text-xs uppercase font-bold">Total Pendaftar</p>
                        <p class="text-4xl text-white font-black mt-2">{{ $totalPendaftar }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>