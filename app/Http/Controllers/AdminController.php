<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Jurusan;      // TAMBAHKAN INI
use App\Models\User;
use App\Models\Gelombang;
use App\Models\Promo;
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

        // 5. Eksekusi Query dengan pagination
        $pendaftarans = $query->latest()->paginate(15)->withQueryString();

        return view('admin.index', compact('pendaftarans'));
    }

    public function export(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');

        $query = Pendaftaran::with('jurusan', 'user');

        if ($status) {
            $query->where('status_pembayaran', $status);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('nisn', 'like', '%' . $search . '%');
            });
        }

        $rows = $query->latest()->get();

        $filename = 'pendaftarans_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $columns = [
            'no_pendaftaran','nama_lengkap','nisn','asal_sekolah','jurusan','status_pembayaran','status_ppdb','created_at'
        ];

        $callback = function() use ($rows, $columns) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);

            foreach ($rows as $r) {
                fputcsv($handle, [
                    $r->no_pendaftaran,
                    $r->nama_lengkap,
                    $r->nisn,
                    $r->asal_sekolah,
                    $r->jurusan?->nama_jurusan,
                    $r->status_pembayaran,
                    $r->status_ppdb,
                    $r->created_at,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::with(['jurusan', 'user'])->findOrFail($id);
        // show admin payment info as well
        return view('admin.show', compact('pendaftaran'));
    }
    public function jurusanIndex()
    {
        $jurusans = Jurusan::withCount('pendaftarans')->get();
        return view('admin.jurusan.index', compact('jurusans'));
    }

    // Gelombang
    public function gelombangIndex()
    {
        $gelombangs = Gelombang::all();
        return view('admin.gelombang.index', compact('gelombangs'));
    }

    public function createGelombang()
    {
        return view('admin.gelombang.create');
    }

    public function storeGelombang(Request $request)
    {
        $request->validate([
            'nama_gelombang' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'biaya' => 'required|numeric|min:0'
        ]);

        $data = $request->only(['nama_gelombang','tanggal_mulai','tanggal_selesai','biaya']);
        $data['active'] = $request->has('active') ? 1 : 0;

        Gelombang::create($data);
        return redirect()->route('admin.gelombang')->with('success','Gelombang berhasil dibuat');
    }

    public function editGelombang($id)
    {
        $gelombang = Gelombang::findOrFail($id);
        return view('admin.gelombang.edit', compact('gelombang'));
    }

    public function updateGelombang(Request $request, $id)
    {
        $gel = Gelombang::findOrFail($id);
        $data = $request->only(['nama_gelombang','tanggal_mulai','tanggal_selesai','biaya']);
        $data['active'] = $request->has('active') ? 1 : 0;
        $gel->update($data);
        return redirect()->route('admin.gelombang')->with('success','Gelombang diperbarui');
    }

    public function toggleGelombang($id)
    {
        $g = Gelombang::findOrFail($id);
        $g->active = ! $g->active;
        $g->save();
        return back()->with('success','Status gelombang diubah');
    }

    // Promo
    public function promoIndex()
    {
        $promos = Promo::with('gelombang')->get();
        return view('admin.promo.index', compact('promos'));
    }

    public function createPromo()
    {
        $gelombangs = Gelombang::all();
        return view('admin.promo.create', compact('gelombangs'));
    }

    public function storePromo(Request $request)
    {
        $request->validate([
            'nama_promo' => 'required|string',
            'tipe' => 'required|in:percent,nominal',
            'nilai' => 'required|numeric|min:0',
        ]);

        $data = $request->only(['nama_promo','deskripsi','tipe','nilai','gelombang_id','tanggal_mulai','tanggal_selesai']);
        $data['active'] = $request->has('active') ? 1 : 0;

        // Normalize nilai (handle thousand separators like 200.000 -> 200000)
        if (is_string($data['nilai'])) {
            $data['nilai'] = (float) str_replace(['.',','], ['','.' ], $data['nilai']);
        }

        Promo::create($data);
        return redirect()->route('admin.promo')->with('success','Promo dibuat');
    }

    public function editPromo($id)
    {
        $promo = Promo::findOrFail($id);
        $gelombangs = Gelombang::all();
        return view('admin.promo.edit', compact('promo','gelombangs'));
    }

    public function updatePromo(Request $request, $id)
    {
        $promo = Promo::findOrFail($id);
        $data = $request->only(['nama_promo','deskripsi','tipe','nilai','gelombang_id','tanggal_mulai','tanggal_selesai']);
        $data['active'] = $request->has('active') ? 1 : 0;
        if (is_string($data['nilai'])) {
            $data['nilai'] = (float) str_replace(['.',','], ['','.' ], $data['nilai']);
        }
        $promo->update($data);
        return redirect()->route('admin.promo')->with('success','Promo diperbarui');
    }

    public function togglePromo($id)
    {
        $p = Promo::findOrFail($id);
        $p->active = ! $p->active;
        $p->save();
        return back()->with('success','Status promo diubah');
    }

    public function editJurusan($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('admin.jurusan.edit', compact('jurusan'));
    }

    public function pembayaranIndex(Request $request)
    {
        $status = $request->get('status');
        $query = Pendaftaran::with('jurusan','user');
        if ($status) {
            $query->where('status_pembayaran', $status);
        }
        $pendaftarans = $query->latest()->paginate(20)->withQueryString();
        return view('admin.pembayaran.index', compact('pendaftarans'));
    }

    public function updateJurusan(Request $request, $id)
    {
        $request->validate([
            'nama_jurusan' => 'required|string',
            'kuota_per_kelas' => 'required|integer|min:1',
            'max_kelas' => 'required|integer|min:1',
            'singkatan' => 'nullable|string',
        ]);

        $jurusan = Jurusan::findOrFail($id);
        $jurusan->update($request->only(['nama_jurusan','kuota_per_kelas','max_kelas','singkatan']));

        return redirect()->route('admin.jurusan')->with('success', 'Data jurusan berhasil diperbarui');
    }

    public function verifikasi($id, $status)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        
        // Update status pembayaran
        // If trying to mark as 'lunas', ensure paid amount meets requirement
        if ($status === 'lunas') {
            $required = $pendaftaran->final_biaya ?? 0;
            $paid = floatval($pendaftaran->nominal_bayar ?? 0);
            if ($paid < $required) {
                return back()->with('error', "Nominal yang dibayarkan (Rp " . number_format($paid,0,',','.') . ") kurang dari target (Rp " . number_format($required,0,',','.') . "). Tandai sebagai 'lunas' gagal.");
            }
            $pendaftaran->status_pembayaran = 'lunas';
            $pendaftaran->status_ppdb = 'lulus';
        } else {
            $pendaftaran->status_pembayaran = $status;
            if ($status === 'belum_bayar') {
                $pendaftaran->status_ppdb = 'pending';
            }
        }

        $pendaftaran->save();

        return back()->with('success', "Status pendaftaran {$pendaftaran->nama_lengkap} berhasil diperbarui!");
    }

    public function setPaymentTarget(Request $request, $id)
    {
        $request->validate([
            'final_biaya' => 'required|numeric|min:0',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->final_biaya = (float) $request->input('final_biaya');
        $pendaftaran->save();

        return back()->with('success', 'Target pembayaran diperbarui.');
    }
}