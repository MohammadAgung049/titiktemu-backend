<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
    ];

    // Relasi: Satu Kategori bisa dimiliki oleh banyak UMKM
    public function umkms()
    {
        return $this->hasMany(Umkm::class);
    }
}