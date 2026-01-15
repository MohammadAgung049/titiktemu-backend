<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail; // Tidak dipakai dulu
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // ✅ Wajib ada

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'no_hp',   // ✅ GANTI 'email' JADI 'no_hp'
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        // 'email_verified_at' => 'datetime', // ❌ HAPUS INI (Karena kolomnya sudah tidak ada)
        'password' => 'hashed', // Opsional: Fitur Laravel baru biar otomatis hash
    ];
}