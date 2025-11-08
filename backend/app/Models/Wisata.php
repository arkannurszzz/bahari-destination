<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wisata extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_wisata';

    protected $fillable = [
        'nama_wisata',
        'lokasi',
        'kategori',
        'deskripsi',
        'content',
        'rating',
        'gambar_url'
    ];

    protected $casts = [
        'rating' => 'float'
    ];

    public function getFormattedRatingAttribute()
    {
        return number_format($this->rating, 1);
    }
}
