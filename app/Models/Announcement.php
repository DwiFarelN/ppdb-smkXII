<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'body', 'date', 'published', 'created_by'
    ];

    protected $casts = [
        'date' => 'date',
        'published' => 'boolean',
    ];

    public function users()
    {
        return $this->belongsToMany(\App\Models\User::class)
            ->withPivot('read_at')
            ->withTimestamps();
    }
}
