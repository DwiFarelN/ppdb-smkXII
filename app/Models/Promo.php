<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = ['nama_promo','deskripsi','tipe','nilai','active','gelombang_id','tanggal_mulai','tanggal_selesai'];

    protected $casts = [
        'active' => 'boolean',
        'nilai' => 'decimal:2',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function gelombang()
    {
        return $this->belongsTo(Gelombang::class);
    }

    public function isActive()
    {
        $now = now()->toDateString();
        if (! $this->active) return false;
        if ($this->tanggal_mulai && $now < $this->tanggal_mulai) return false;
        if ($this->tanggal_selesai && $now > $this->tanggal_selesai) return false;
        return true;
    }
}
