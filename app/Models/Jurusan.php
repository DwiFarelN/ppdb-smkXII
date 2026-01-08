<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;

    protected $fillable = ['nama_jurusan']; // sesuaikan dengan kolom kamu

    // TAMBAHKAN KODE INI
    public function pendaftarans()
    {
        // Pastikan 'jurusan_id' adalah nama kolom di tabel pendaftarans
        return $this->hasMany(Pendaftaran::class, 'jurusan_id');
    }
}