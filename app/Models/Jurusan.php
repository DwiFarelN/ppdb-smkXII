<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pendaftaran;

class Jurusan extends Model
{
    use HasFactory;

    protected $fillable = ['nama_jurusan','kuota_per_kelas','max_kelas','singkatan'];

    // Accessor: total kuota (all kelas)
    public function getKuotaAttribute()
    {
        return ($this->kuota_per_kelas ?? 30) * ($this->max_kelas ?? 1);
    }

    // Remaining slots
    public function getRemainingSlotsAttribute()
    {
        $count = $this->pendaftarans()->count();
        return max(0, $this->kuota - $count);
    }

    // Determine next class number for next registrant (or null if full)
    public function kelasForNextRegistrant()
    {
        $count = $this->pendaftarans()->count();
        $perKelas = $this->kuota_per_kelas ?? 30;
        $maxKelas = $this->max_kelas ?? 1;

        $currentClass = intdiv($count, $perKelas) + 1;
        if ($currentClass > $maxKelas && $this->remaining_slots == 0) {
            return null;
        }
        return min($currentClass, $maxKelas);
    }

    // TAMBAHKAN KODE INI
    public function pendaftarans()
    {
        // Pastikan 'jurusan_id' adalah nama kolom di tabel pendaftarans
        return $this->hasMany(Pendaftaran::class, 'jurusan_id');
    }
}