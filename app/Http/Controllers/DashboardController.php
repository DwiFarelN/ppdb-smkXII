<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pendaftaran;
use App\Models\Jurusan;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index() {
        // Tambahkan dd(Auth::user()->usertype) di sini jika ingin tes manual
        if (Auth::user()->usertype === 'admin') {
            return redirect()->route('admin.statistik');
        }
        return redirect()->route('siswa.dashboard');
    }

    public function adminIndex(Request $request) {
        // Cek apakah user benar-benar admin (Double Security)
        if (Auth::user()->usertype !== 'admin') {
            return redirect()->route('dashboard');
        }

        $totalPendaftar = User::where('usertype', 'user')->count();
        
        // Gunakan try-catch atau default 0 agar tidak error jika tabel pendaftaran belum ada
        $perluVerifikasi = Pendaftaran::where('status_pembayaran', 'menunggu_konfirmasi')->count() ?? 0;
        $lunas = Pendaftaran::where('status_pembayaran', 'lunas')->count() ?? 0;
        $jurusans = Jurusan::withCount('pendaftarans')->get() ?? collect();

        // Grafik: pendaftar per-hari dan pemasukan per-hari (configurable)
        $days = (int) $request->get('days', 30);
        if ($days < 7) $days = 7;
        if ($days > 90) $days = 90;

        $incomeBy = $request->get('income_by', 'updated_at');
        if (! in_array($incomeBy, ['updated_at','created_at'])) {
            $incomeBy = 'updated_at';
        }
        $labels = [];
        $pendaftarCounts = [];
        $incomeSums = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('Y-m-d');

            // jumlah pendaftar berdasarkan created_at
            $count = Pendaftaran::whereDate('created_at', $date->toDateString())->count();
            $pendaftarCounts[] = $count;

            // pemasukan: jumlah nominal_bayar yang telah ditandai 'lunas' pada hari tersebut (gunakan updated_at)
            $sum = Pendaftaran::where('status_pembayaran', 'lunas')
                ->whereDate($incomeBy, $date->toDateString())
                ->sum('nominal_bayar');
            $incomeSums[] = (float) $sum;
        }

        // encode untuk JS (fallback)
        $chartLabels = json_encode($labels);
        $chartPendaftar = json_encode($pendaftarCounts);
        $chartIncome = json_encode($incomeSums);

        $pendaftarChart = null;
        $incomeChart = null;

        // Jika package ConsoleTVs/Charts tersedia, bangun chart server-side (Laravel)
        if (class_exists(\ConsoleTVs\Charts\Classes\Chartjs\Chart::class)) {
            try {
                $chartClass = \ConsoleTVs\Charts\Classes\Chartjs\Chart::class;
                $pendaftarChart = new $chartClass;
                $pendaftarChart->title('Pendaftar Per-hari')
                    ->labels($labels)
                    ->dataset('Pendaftar', 'line', $pendaftarCounts)
                    ->options(['responsive' => true, 'elements' => ['line' => ['tension' => 0.2]]]);

                $incomeChart = new $chartClass;
                $incomeChart->title('Pemasukan Per-hari')
                    ->labels($labels)
                    ->dataset('Pemasukan (Rp)', 'bar', $incomeSums)
                    ->options(['responsive' => true]);
            } catch (\Throwable $e) {
                // jika gagal, biarkan fallback Chart.js berbasis data JSON
                $pendaftarChart = null;
                $incomeChart = null;
            }
        }

        return view('admin.statistik', compact('totalPendaftar', 'perluVerifikasi', 'lunas', 'jurusans', 'chartLabels', 'chartPendaftar', 'chartIncome', 'days', 'incomeBy', 'pendaftarChart', 'incomeChart'));
    }

    public function siswaIndex() {

        if (Auth::user()->usertype === 'admin') {
            return redirect()->route('admin.statistik');
    }   $pendaftaran = Pendaftaran::where('user_id', Auth::id())->first();
        $jurusans = Jurusan::all();

        return view('dashboard', compact('pendaftaran', 'jurusans'));
    }
}