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
        'no_pendaftaran',
        'nisn',
        'nama_lengkap',
        'asal_sekolah',
        'nilai_rata_rata',
        'nama_ayah',
        'nama_ibu',
        'nama_wali',
        'no_hp_ortu',
        'status_ppdb',
        'status_pembayaran',
        'bukti_pembayaran'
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