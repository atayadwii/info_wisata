<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User; // Pastikan ini di-impor (untuk relasi)

class Wisata extends Model
{
    use HasFactory;

    // --- (Kode dari perbaikan sebelumnya) ---
    protected $table = 'wisata';
    public $incrementing = false;
    protected $keyType = 'string';

    // --- INI PERBAIKANNYA (YANG TERLEWAT) ---
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'nama',
        'kategori',
        'kota',
        'imageUrl',
        'deskripsi'
    ];
    // --- SELESAI ---


    /**
     * User yang mem-favoritkan Wisata ini.
     */
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'user_favorites', 'wisata_id', 'user_id');
    }
}