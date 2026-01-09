<x-app-layout>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
    <div class="bg-black p-6 rounded-2xl border border-zinc-800">
        <p class="text-zinc-500 text-xs uppercase font-bold tracking-widest">Total Akun Siswa</p>
        <p class="text-4xl text-white font-black mt-2">{{ $totalPendaftar }}</p>
    </div>

    <div class="bg-black p-6 rounded-2xl border border-yellow-400/20">
        <p class="text-yellow-400 text-xs uppercase font-bold tracking-widest">Perlu Verifikasi</p>
        <p class="text-4xl text-white font-black mt-2">{{ $perluVerifikasi }}</p>
    </div>

    <div class="bg-black p-6 rounded-2xl border border-green-500/20">
        <p class="text-green-500 text-xs uppercase font-bold tracking-widest">Pembayaran Lunas</p>
        <p class="text-4xl text-white font-black mt-2">{{ $lunas }}</p>
    </div>
</div>

<div class="mt-10">
    <h3 class="text-white font-bold mb-4 uppercase tracking-widest text-sm">Pendaftar Per Jurusan</h3>
    <div class="bg-black rounded-2xl border border-zinc-800 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-zinc-800/50 text-zinc-400 text-xs uppercase">
                <tr>
                    <th class="px-6 py-4">Nama Jurusan</th>
                    <th class="px-6 py-4 text-right">Jumlah Siswa</th>
                </tr>
            </thead>
            <tbody class="text-white divide-y divide-zinc-800">
                @foreach($jurusans as $jurusan)
                <tr>
                    <td class="px-6 py-4 font-medium">{{ $jurusan->nama_jurusan }}</td>
                    <td class="px-6 py-4 text-right font-black text-yellow-400">{{ $jurusan->pendaftarans_count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    <form method="GET" class="flex gap-3 items-center mb-4">
        <label class="text-zinc-400 text-sm">Rentang hari:</label>
        <select name="days" class="bg-zinc-900 text-white px-3 py-2 rounded">
            <option value="7" {{ (isset($days) && $days==7) ? 'selected' : '' }}>7</option>
            <option value="14" {{ (isset($days) && $days==14) ? 'selected' : '' }}>14</option>
            <option value="30" {{ (isset($days) && $days==30) ? 'selected' : '' }}>30</option>
            <option value="60" {{ (isset($days) && $days==60) ? 'selected' : '' }}>60</option>
            <option value="90" {{ (isset($days) && $days==90) ? 'selected' : '' }}>90</option>
        </select>

        <label class="text-zinc-400 text-sm">Sumber pemasukan:</label>
        <select name="income_by" class="bg-zinc-900 text-white px-3 py-2 rounded">
            <option value="updated_at" {{ (isset($incomeBy) && $incomeBy=='updated_at') ? 'selected' : '' }}>Tanggal Verifikasi</option>
            <option value="created_at" {{ (isset($incomeBy) && $incomeBy=='created_at') ? 'selected' : '' }}>Tanggal Pendaftaran</option>
        </select>

        <button type="submit" class="ml-2 bg-yellow-400 text-black px-4 py-2 rounded font-bold">Terapkan</button>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-black p-6 rounded-2xl border border-zinc-800">
        <h4 class="text-zinc-400 text-sm uppercase font-bold tracking-widest mb-4">Pendaftar Per-hari ({{ $days ?? 30 }} hari)</h4>
        @if(isset($pendaftarChart) && $pendaftarChart)
            {!! $pendaftarChart->container() !!}
        @else
            <canvas id="pendaftarChart" height="150"></canvas>
        @endif
    </div>

    <div class="bg-black p-6 rounded-2xl border border-zinc-800">
        <h4 class="text-zinc-400 text-sm uppercase font-bold tracking-widest mb-4">Pemasukan Per-hari ({{ $days ?? 30 }} hari)</h4>
        @if(isset($incomeChart) && $incomeChart)
            {!! $incomeChart->container() !!}
        @else
            <canvas id="incomeChart" height="150"></canvas>
        @endif
    </div>
</div>

@push('scripts')
    @if(isset($pendaftarChart) && isset($incomeChart) && $pendaftarChart && $incomeChart)
        {{-- Render scripts dari ConsoleTVs/Charts package --}}
        {!! $pendaftarChart->script() !!}
        {!! $incomeChart->script() !!}
    @else
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            (function(){
                const labels = {!! $chartLabels ?? '[]' !!};
                const pendaftarData = {!! $chartPendaftar ?? '[]' !!};
                const incomeData = {!! $chartIncome ?? '[]' !!};

                const ctx1 = document.getElementById('pendaftarChart')?.getContext('2d');
                if (ctx1) {
                    new Chart(ctx1, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Pendaftar',
                                data: pendaftarData,
                                borderColor: '#F59E0B',
                                backgroundColor: 'rgba(245,158,11,0.1)',
                                fill: true,
                                tension: 0.2
                            }]
                        },
                        options: { responsive: true, scales: { x: { display: true }, y: { beginAtZero: true } } }
                    });
                }

                const ctx2 = document.getElementById('incomeChart')?.getContext('2d');
                if (ctx2) {
                    new Chart(ctx2, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{ label: 'Pemasukan (Rp)', data: incomeData, backgroundColor: 'rgba(16,185,129,0.8)' }]
                        },
                        options: {
                            responsive: true,
                            scales: { x: { display: true }, y: { beginAtZero: true } },
                            plugins: { tooltip: { callbacks: { label: function(context){ let v = context.formattedValue || context.raw || 0; return 'Rp ' + Number(v).toLocaleString(); } } } }
                        }
                    });
                }
            })();
        </script>
    @endif
@endpush

</x-app-layout>