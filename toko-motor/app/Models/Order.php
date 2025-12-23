<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'motor_id',
        'jumlah',
        'total_harga',
        'nama_pembeli',
        'email',
        'telepon',
        'alamat',
        'status'
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'jumlah' => 'integer'
    ];

    public function motor()
    {
        return $this->belongsTo(Motor::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedTotalHargaAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }
}
