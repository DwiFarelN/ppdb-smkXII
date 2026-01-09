<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gelombang extends Model
{
    protected $fillable = ['nama_gelombang','tanggal_mulai','tanggal_selesai','biaya','active'];

    public function scopeActive($query)
    {
        return $query->where('active', true)->where('tanggal_mulai', '<=', now())->where('tanggal_selesai', '>=', now());
    }
}
