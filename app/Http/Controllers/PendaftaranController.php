<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|digits:10',
            'asal_sekolah' => 'required|string',
            'nilai_rata_rata' => 'required|numeric|between:0,100',
            'jurusan_id' => 'required|exists:jurusans,id',
        ]);

        $sudahDaftar = Pendaftaran::where('user_id', Auth::id())->exists();
        if ($sudahDaftar) {
            return back()->with('error', 'Kamu sudah melakukan pendaftaran!');
        }

        Pendaftaran::create([
            'user_id' => Auth::id(),
            'jurusan_id' => $request->jurusan_id,
            'no_pendaftaran' => 'PPDB-' . date('Y') . '-' . rand(1000, 9999),
            'nisn' => $request->nisn,
            'nama_lengkap' => Auth::user()->name,
            'asal_sekolah' => $request->asal_sekolah,
            'nilai_rata_rata' => $request->nilai_rata_rata,
            'nama_ayah' => $request->nama_ayah,
            'nama_ibu' => $request->nama_ibu,
            'nama_wali' => $request->nama_wali,
            'no_hp_ortu' => $request->no_hp_ortu,
            'status_ppdb' => 'pending',
            'status_pembayaran' => 'belum_bayar', // Tambahkan default ini
        ]);

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil!');
    }

    // TAMBAHKAN FUNGSI INI
   public function bayar(Request $request)
{
    $request->validate([
        'bukti_pembayaran' => 'required|image|mimes:jpg,png,jpeg|max:2048',
    ]);

    $pendaftaran = Pendaftaran::where('user_id', \Auth::id())->firstOrFail();

    if ($request->hasFile('bukti_pembayaran')) {
        // Simpan file baru
        $path = $request->file('bukti_pembayaran')->store('pembayaran', 'public');

        // Update database
        $pendaftaran->update([
            'bukti_pembayaran' => $path,
            'status_pembayaran' => 'menunggu_konfirmasi'
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah!');
    }

    return back()->with('error', 'Gagal mengunggah file.');
}
}