<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    // 1. Force Laravel to use the correct table name from your screenshot
    protected $table = 'transaksi'; 
    protected $primaryKey = 'id';

    // 2. Adjust the fillable attributes to match your columns exactly
    protected $fillable = [
        'user_id',
        'tanggal',
        'total_biaya', // Fixed from total_harga
        'status',
        'metode_bayar',
        'kurir'
    ];

    // Relasi ke User / Pelanggan
    public function user()
    {
        // Sesuaikan parameter kedua dengan nama kolom foreign key di database kamu (user_id atau id_pelanggan)
        return $this->belongsTo(User::class, 'user_id'); 
    }

    // Relasi ke Detail Transaksi
    public function detail()
    {
        // Parameter kedua adalah foreign key di tb_detail, parameter ketiga adalah local key di transaksi
        return $this->hasMany(TbDetail::class, 'id_transaksi', 'id');
    }
}