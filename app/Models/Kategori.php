<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    // Tegaskan nama tabel di database adalah 'kategoris'
    protected $table = 'kategoris'; 

    protected $fillable = [
        'nama'
    ];

    public function produk()
    {
        // Parameter 2: nama kolom di tb_produk ('kategori')
        // Parameter 3: id utama di tabel kategoris ('id')
        return $this->hasMany(Produk::class, 'kategori', 'id');
    }
}