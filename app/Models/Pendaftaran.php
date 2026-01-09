<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendaftaran extends Model
{
    // Ini adalah 'pintu izin' agar data bisa disimpan ke database
    protected $fillable = [
        'user_id',
        'jurusan_id',
        'gelombang_id',
        'promo_id',
        'final_biaya',
        'kelas',
        'no_pendaftaran',
        'nomor_pendaftaran',
        'nisn',
        'nama_lengkap',
        'asal_sekolah',
        'tempat_lahir',
        'jenis_kelamin',
        'tinggi_badan',
        'berat_badan',
        'tanggal_lahir',
        'agama',
        'nik',
        'anak_ke',
        'alamat',
        'desa',
        'rt_rw',
        'kelurahan',
        'kecamatan',
        'kode_pos',
        'kota',
        'no_hp',
        'tipe_kelas',
        'status',
        'progress',
        'nilai_rata_rata',
        'nama_ayah',
        'nama_ibu',
        'nama_wali',
        'no_hp_ortu',
        'status_ppdb',
        'status_pembayaran',
        'bukti_pembayaran'
        ,'nominal_bayar'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'final_biaya' => 'decimal:2',
        'nominal_bayar' => 'decimal:2',
    ];

    /**
     * Relasi ke User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Jurusan
     */
    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }
}