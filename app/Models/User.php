<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Wisata;
// 1. PASTIKAN INI DI-IMPOR
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    // 2. PASTIKAN 'password' ADA DI SINI
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        // BARU: Tambahkan ini agar password otomatis di-hash
        // (Ini adalah cara Laravel 11/12)
        'password' => 'hashed', 
    ];

/**
 * Wisata yang difavoritkan oleh User.
 */
public function favorites()
{
    return $this->belongsToMany(Wisata::class, 'user_favorites', 'user_id', 'wisata_id');
}

    /*
    // 3. PASTIKAN FUNGSI INI ADA (Cara Laravel 8/9/10)
    //    Jika Anda menggunakan 'password' => 'hashed' di $casts (di atas),
    //    Anda TIDAK PERLU fungsi setPasswordAttribute di bawah ini.
    //    Pilih salah satu. '$casts' lebih modern.

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }
    */
}