<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TbDetail extends Model
{
    // Mengarahkan model ini ke tabel tb_detail di phpMyAdmin kamu
    protected $table = 'tb_detail';

    // Menentukan primary key sesuai yang ada di phpMyAdmin kamu
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_transaksi',
        'id_produk',
        'jumlah'
    ];

    // Relasi ke model Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id'); 
    }
}