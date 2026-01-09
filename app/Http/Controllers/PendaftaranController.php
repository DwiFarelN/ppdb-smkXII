<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Pendaftaran;
use App\Models\Gelombang;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|digits:10',
            'nama_lengkap' => 'nullable|string',
            'asal_sekolah' => 'required|string',
            'tempat_lahir' => 'nullable|string',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tinggi_badan' => 'nullable|integer|min:0',
            'berat_badan' => 'nullable|integer|min:0',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable|string',
            'nik' => 'nullable|string',
            'anak_ke' => 'nullable|integer|min:1',
            'alamat' => 'nullable|string',
            'desa' => 'nullable|string',
            'rt_rw' => 'nullable|string',
            'kelurahan' => 'nullable|string',
            'kecamatan' => 'nullable|string',
            'kode_pos' => 'nullable|string',
            'kota' => 'nullable|string',
            'no_hp' => 'nullable|string',
            'tipe_kelas' => 'nullable|string',
            'status' => 'nullable|string',
            'nilai_rata_rata' => 'required|numeric|between:0,100',
            'jurusan_id' => 'required|exists:jurusans,id',
        ]);

        $sudahDaftar = Pendaftaran::where('user_id', Auth::id())->exists();
        if ($sudahDaftar) {
            return back()->with('error', 'Kamu sudah melakukan pendaftaran!');
        }
        $jurusan = Jurusan::findOrFail($request->jurusan_id);

        // Cek sisa slot
        if ($jurusan->remaining_slots == 0) {
            // cari jurusan alternatif
            $alternatif = Jurusan::get()->filter(function($j) use ($jurusan) {
                return $j->id !== $jurusan->id && $j->remaining_slots > 0;
            })->values();

            $message = 'Maaf, pilihan jurusan sudah penuh.';
            if ($alternatif->isNotEmpty()) {
                $message .= ' Silakan pilih jurusan lain yang masih tersedia.';
            } else {
                $message .= ' Semua jurusan penuh saat ini.';
            }

            return back()->with('error', $message)->with('alternatif_jurusans', $alternatif->pluck('id'));
        }

        // tetapkan nomor kelas
        $kelas = $jurusan->kelasForNextRegistrant();

        // cari gelombang aktif saat ini
        $gelombangAktif = Gelombang::where('tanggal_mulai', '<=', now())->where('tanggal_selesai', '>=', now())->first();

        $appliedPromo = null;
        $finalBiaya = null;

        if ($gelombangAktif) {
            // cek promo yang terkait gelombang atau global yang aktif
            $promoQuery = Promo::where('active', true)
                ->where(function($q) use ($gelombangAktif) {
                    $q->where('gelombang_id', $gelombangAktif->id)
                      ->orWhereNull('gelombang_id');
                });

            $promo = $promoQuery->get()->first(function($p){ return $p->isActive(); });
            if ($promo) {
                $appliedPromo = $promo;
            }

            $baseBiaya = $gelombangAktif->biaya;
            if ($appliedPromo) {
                if ($appliedPromo->tipe === 'percent') {
                    $finalBiaya = max(0, $baseBiaya - ($baseBiaya * ($appliedPromo->nilai / 100)));
                } else {
                    $finalBiaya = max(0, $baseBiaya - $appliedPromo->nilai);
                }
            } else {
                $finalBiaya = $baseBiaya;
            }
        }

        // prepare data array with new profile fields
        $data = [
            'user_id' => Auth::id(),
            'jurusan_id' => $request->jurusan_id,
            'gelombang_id' => $gelombangAktif?->id,
            'promo_id' => $appliedPromo?->id,
            'final_biaya' => $finalBiaya,
            'kelas' => $kelas,
            'no_pendaftaran' => 'PPDB-' . date('Y') . '-' . rand(1000, 9999),
            'nomor_pendaftaran' => null,
            'nisn' => $request->nisn,
            'nama_lengkap' => $request->nama_lengkap ?? Auth::user()->name,
            'asal_sekolah' => $request->asal_sekolah,
            'tempat_lahir' => $request->tempat_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'tanggal_lahir' => $request->tanggal_lahir,
            'agama' => $request->agama,
            'nik' => $request->nik,
            'anak_ke' => $request->anak_ke,
            'alamat' => $request->alamat,
            'desa' => $request->desa,
            'rt_rw' => $request->rt_rw,
            'kelurahan' => $request->kelurahan,
            'kecamatan' => $request->kecamatan,
            'kode_pos' => $request->kode_pos,
            'kota' => $request->kota,
            'no_hp' => $request->no_hp,
            'tipe_kelas' => $request->tipe_kelas,
            'status' => $request->status ?? 'baru',
            'nilai_rata_rata' => $request->nilai_rata_rata,
            'nama_ayah' => $request->nama_ayah,
            'nama_ibu' => $request->nama_ibu,
            'nama_wali' => $request->nama_wali,
            'no_hp_ortu' => $request->no_hp_ortu,
            'status_ppdb' => 'pending',
            'status_pembayaran' => 'belum_bayar', // Tambahkan default ini
        ];

        // compute progress percentage based on required profile fields
        $profileFields = [
            'nama_lengkap','nisn','asal_sekolah','tempat_lahir','jenis_kelamin','tanggal_lahir','nik','alamat','no_hp'
        ];
        $filled = 0;
        foreach ($profileFields as $f) {
            if (! empty($data[$f])) $filled++;
        }
        $data['progress'] = intval(round(($filled / count($profileFields)) * 100));

        $pendaftaran = Pendaftaran::create($data);

        // set nomor_pendaftaran same as no_pendaftaran for clarity
        $pendaftaran->update(['nomor_pendaftaran' => $pendaftaran->no_pendaftaran, 'progress' => $data['progress']]);

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil! Kamu ditempatkan di kelas ' . $kelas);
    }
    public function printPreview()
    {
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())->with('jurusan')->first();
        if (! $pendaftaran) {
            return back()->with('error', 'Belum ada data pendaftaran untuk dicetak.');
        }

        return view('pendaftaran.pdf', compact('pendaftaran'));
    }

    public function progress()
    {
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())->first();
        if (! $pendaftaran) {
            return response()->json(['error' => 'Belum ada pendaftaran'], 404);
        }

        return response()->json([
            'progress' => intval($pendaftaran->progress ?? 0),
            'no_pendaftaran' => $pendaftaran->no_pendaftaran,
            'status' => $pendaftaran->status_ppdb,
        ]);
    }

    public function showPembayaran()
    {
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())->first();
        return view('pendaftaran.pembayaran', compact('pendaftaran'));
    }

    public function edit()
    {
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())->firstOrFail();
        $jurusans = Jurusan::all();
        return view('pendaftaran.edit', compact('pendaftaran','jurusans'));
    }

    public function update(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'nisn' => 'required|digits:10',
            'asal_sekolah' => 'required|string',
            'nilai_rata_rata' => 'required|numeric|between:0,100',
            'jurusan_id' => 'required|exists:jurusans,id',
            'no_hp_ortu' => 'nullable|string',
        ]);

        $data = $request->only([
            'nisn','nama_lengkap','asal_sekolah','tempat_lahir','jenis_kelamin','tinggi_badan','berat_badan','tanggal_lahir','agama','nik','anak_ke','alamat','desa','rt_rw','kelurahan','kecamatan','kode_pos','kota','no_hp','tipe_kelas','status','nilai_rata_rata','jurusan_id','nama_ayah','nama_ibu','nama_wali','no_hp_ortu'
        ]);

        // If jurusan changed, ensure slot available
        if (isset($data['jurusan_id']) && $data['jurusan_id'] != $pendaftaran->jurusan_id) {
            $jurusan = Jurusan::findOrFail($data['jurusan_id']);
            if ($jurusan->remaining_slots == 0) {
                return back()->with('error','Pilihan jurusan baru tidak tersedia (penuh).');
            }
            $pendaftaran->jurusan_id = $data['jurusan_id'];
            // reassign kelas
            $pendaftaran->kelas = $jurusan->kelasForNextRegistrant();
        }

        $pendaftaran->fill($data);

        // recompute progress
        $profileFields = ['nama_lengkap','nisn','asal_sekolah','tempat_lahir','jenis_kelamin','tanggal_lahir','nik','alamat','no_hp'];
        $filled = 0;
        foreach ($profileFields as $f) if (! empty($pendaftaran->$f)) $filled++;
        $pendaftaran->progress = intval(round(($filled / count($profileFields)) * 100));

        $pendaftaran->save();

        return redirect()->route('dashboard')->with('success','Pendaftaran berhasil diperbarui.');
    }

    // TAMBAHKAN FUNGSI INI
   public function bayar(Request $request)
{
    $request->validate([
        'bukti_pembayaran' => 'required|image|mimes:jpg,png,jpeg|max:4096',
        'nominal_bayar' => 'required|numeric|min:0',
    ]);

    $pendaftaran = Pendaftaran::where('user_id', \Auth::id())->firstOrFail();

    if ($request->hasFile('bukti_pembayaran')) {
        // Simpan file baru
        $path = $request->file('bukti_pembayaran')->store('pembayaran', 'public');

        $nominal = (float) $request->input('nominal_bayar', 0);

        // Update database
        $pendaftaran->bukti_pembayaran = $path;
        $pendaftaran->nominal_bayar = $nominal;

        // Tentukan status pembayaran sesuai jumlah yang dibayar vs final_biaya
        $required = $pendaftaran->final_biaya ?? 0;
        if ($nominal >= $required && $required > 0) {
            $pendaftaran->status_pembayaran = 'menunggu_konfirmasi'; // admin still confirm
        } else {
            $pendaftaran->status_pembayaran = 'menunggu_konfirmasi';
        }

        $pendaftaran->save();

        // Note: Admin harus mengecek nominal_bayar dan men-set 'lunas' jika cukup

        return back()->with('success', 'Bukti pembayaran berhasil diunggah!');
    }

    return back()->with('error', 'Gagal mengunggah file.');
}
}