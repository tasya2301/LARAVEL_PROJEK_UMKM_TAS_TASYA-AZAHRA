<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    // Tegaskan nama tabelnya adalah tb_produk
    protected $table = 'tb_produk';

    protected $fillable = [
        'nama',
        'harga',
        'stok',
        'kategori', 
        'poto',
        'deskripsi',
    ];

    /**
     * Relasi untuk mengambil data Kategori
     */
    public function kategoriDetail()
    {
        // Parameter 2: foreign key di tb_produk ('kategori')
        // Parameter 3: owner key di tabel kategoris ('id')
        return $this->belongsTo(Kategori::class, 'kategori', 'id');
    }
}