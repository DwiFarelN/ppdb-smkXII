<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Gelombang;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Mengambil semua data jurusan
        $jurusans = Jurusan::all();
        
        // Mengambil gelombang yang aktif saat ini (berdasarkan tanggal)
        $gelombangAktif = Gelombang::where('tanggal_mulai', '<=', now())
            ->where('tanggal_selesai', '>=', now())
            ->first();

        return view('welcome', compact('jurusans', 'gelombangAktif'));
    }
}