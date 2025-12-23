<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'merk',
        'tipe',
        'tahun',
        'harga',
        'stok',
        'deskripsi',
        'warna',
        'cc',
        'transmisi',
        'gambar'
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'tahun' => 'integer',
        'stok' => 'integer',
        'cc' => 'integer'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
