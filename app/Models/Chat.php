<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = [
        'pesan_id',
        'pengirim',
        'isi'
    ];

    public function pesan()
    {
        return $this->belongsTo(Pesan::class);
    }
}
