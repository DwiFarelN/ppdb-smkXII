<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pendaftaran;
use App\Models\Jurusan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Ini fungsi untuk rute /dashboard
    public function index() {
        if (Auth::user()->usertype === 'admin') {
            return redirect()->route('admin.statistik');
        }
        return redirect()->route('siswa.dashboard');
    }

    // Ini fungsi untuk rute /admin/statistik
    public function adminIndex() {
        if (auth()->user()->usertype !== 'admin') {
        return redirect()->route('siswa.dashboard');
    }
        $totalPendaftar = User::where('usertype', 'user')->count();
        $perluVerifikasi = Pendaftaran::where('status_pembayaran', 'menunggu_konfirmasi')->count();
        $lunas = Pendaftaran::where('status_pembayaran', 'lunas')->count();
        $jurusans = Jurusan::withCount('pendaftarans')->get();

        return view('admin.statistik', compact('totalPendaftar', 'perluVerifikasi', 'lunas', 'jurusans'));
    }

    // Ini fungsi untuk rute /siswa/dashboard
    public function siswaIndex() {
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())->first();
        $jurusans = Jurusan::all();

        return view('dashboard', compact('pendaftaran', 'jurusans'));
    }
}