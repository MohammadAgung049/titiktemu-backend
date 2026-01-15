<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_event',
        'penyelenggara',
        'lokasi',
        'tanggal_mulai',
        'slot_tenant',
        'harga_tenant', 
        'email',           // Baru
        'no_telepon',      // Baru
        'deskripsi',
        'poster',
        'bukti_perizinan', // Baru
    ];

    // Akses URL Poster otomatis
    protected function poster(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? url('storage/' . $value) : null,
        );
    }

    // Akses URL Bukti Perizinan otomatis
    protected function buktiPerizinan(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? url('storage/' . $value) : null,
        );
    }
    
    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}