<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Jurusan;      // TAMBAHKAN INI
use App\Models\User;
use Illuminate\Http\Request;


class AdminController extends Controller
{
    public function index(Request $request) // Tambahkan parameter Request
    {
        // 1. Ambil input filter dan search dari URL
        $status = $request->get('status');
        $search = $request->get('search');

        // 2. Mulai Query dengan relasi jurusan
        $query = Pendaftaran::with('jurusan');

        // 3. Logika Filter Status
        if ($status) {
            $query->where('status_pembayaran', $status);
        }

        // 4. Logika Pencarian Nama atau NISN
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('nisn', 'like', '%' . $search . '%');
            });
        }

        // 5. Eksekusi Query
        $pendaftarans = $query->latest()->get();

        return view('admin.index', compact('pendaftarans'));
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::with(['jurusan', 'user'])->findOrFail($id);
        return view('admin.show', compact('pendaftaran'));
    }
    public function jurusanIndex()
    {
        $jurusans = Jurusan::withCount('pendaftarans')->get();
        return view('admin.jurusan.index', compact('jurusans'));
    }

    public function verifikasi($id, $status)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        
        // Update status pembayaran
        $pendaftaran->status_pembayaran = $status;
        
        // Jika lunas, otomatis set status_ppdb menjadi 'diterima'
        if ($status == 'lunas') {
            $pendaftaran->status_ppdb = 'diterima';
        }
        
        $pendaftaran->save();

        return back()->with('success', "Status pendaftaran {$pendaftaran->nama_lengkap} berhasil diperbarui!");
    }
}