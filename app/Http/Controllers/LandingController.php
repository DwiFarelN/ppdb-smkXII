<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Gelombang;
use App\Models\Announcement;
use App\Models\Pendaftaran;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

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

        // Cari promo aktif: prioritas promo yang terkait dengan gelombang aktif,
        // fallback ke promo global yang juga aktif.
        $promoAktif = null;
        $promoQuery = Promo::where('active', true);

        if ($gelombangAktif) {
            $promoQuery->where(function($q) use ($gelombangAktif) {
                $q->where('gelombang_id', $gelombangAktif->id)->orWhereNull('gelombang_id');
            });
        } else {
            $promoQuery->whereNull('gelombang_id');
        }

        $promoAktif = $promoQuery->get()->first(function($p) {
            return $p->isActive();
        });

        // tambahan untuk landing: recent announcements, quick stats, FAQ, kontak
        $recentAnnouncements = Announcement::where('published', true)->latest('date')->take(3)->get();
        $totalPendaftar = Pendaftaran::count();
        $totalJurusan = Jurusan::count();
        $activePromos = Promo::where('active', true)->count();

        $faqs = [
            ['q' => 'Siapa yang bisa mendaftar?', 'a' => 'Siswa lulusan SMP/MTs atau setara dengan dokumen yang lengkap.'],
            ['q' => 'Berapa biaya pendaftaran?', 'a' => 'Biaya tergantung gelombang; cek informasi gelombang aktif pada halaman utama.'],
            ['q' => 'Bagaimana cara konfirmasi pembayaran?', 'a' => 'Unggah bukti pembayaran di menu Pembayaran, lalu admin akan memverifikasi.']
        ];

        $contact = [
            'phone' => '0812-3456-7890',
            'address' => 'Jl. Pendidikan No.1, Sidoarjo',
            'email' => 'info@antartika.sch.id'
        ];

        return view('welcome', compact('jurusans', 'gelombangAktif', 'promoAktif', 'recentAnnouncements', 'totalPendaftar', 'totalJurusan', 'activePromos', 'faqs', 'contact'));
    }

    public function pengumuman()
    {
        // Ambil pengumuman dari DB yang dipublish
        $announcements = \App\Models\Announcement::where('published', true)->latest('date')->get();

        // Jika user login, tandai sebagai dibaca (read_at) saat membuka halaman pengumuman
        if (auth()->check()) {
            $userId = auth()->id();
            foreach ($announcements as $a) {
                // insert or update pivot read_at
                $existing = $a->users()->where('user_id', $userId)->first();
                if ($existing) {
                    // update read_at if null
                    if (! $existing->pivot->read_at) {
                        $a->users()->updateExistingPivot($userId, ['read_at' => now()]);
                    }
                } else {
                    $a->users()->attach($userId, ['read_at' => now()]);
                }
            }
        }

        return view('pengumuman', compact('announcements'));
    }
}