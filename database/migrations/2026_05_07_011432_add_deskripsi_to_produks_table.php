<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // GANTI 'produk' MENJADI 'produks' DI SINI
        Schema::table('tb_produk', function (Blueprint $table) {
            $table->text('deskripsi')->nullable();
        });
    }

    public function down(): void
    {
        // GANTI 'produk' MENJADI 'produks' DI SINI JUGA
        Schema::table('tb_produk', function (Blueprint $table) {
            $table->dropColumn('deskripsi');
        });
    }
};