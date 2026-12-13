<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $fillable = [
        'pelanggan_id',
        'nama',
        'email',
        'pesan',
        'balasan',
        'dibalas_pada',
        'dibaca'
    ];

    protected $casts = [
        'dibalas_pada' => 'datetime',
        'dibaca' => 'boolean'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function chats()
    {
        return $this->hasMany(Chat::class)->orderBy('id');
    }

    public function chatTerakhir()
    {
        return $this->hasOne(Chat::class)->latestOfMany();
    }
}
