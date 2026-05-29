<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tabel Users sesuai gambar referensi PDF
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // ID: int(11)
            $table->string('nama'); // Nama Lengkap
            $table->string('email')->unique(); // Email
            $table->string('username')->unique(); // Username untuk login
            $table->timestamp('email_verified_at')->nullable(); // Dibutuhkan oleh Breeze
            $table->string('password'); // Password
            $table->string('hp'); // No HP
            $table->text('alamat'); // Alamat Lengkap
            $table->enum('role', ['admin', 'pelanggan'])->default('pelanggan'); // Role
            $table->rememberToken(); // Dibutuhkan oleh sistem login
            $table->timestamps(); // created_at & updated_at
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};