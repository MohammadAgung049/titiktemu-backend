<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_usaha',
        'kategori',
        'lokasi',
        'deskripsi',
        'foto',
        'bukti_perizinan',
        'no_wa',
        'status',
    ];

    // Relasi ke User (Pemilik)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}