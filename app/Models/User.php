<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Transaksi;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Sesuai dengan tabel users di db_umkm_tas
     */
    protected $fillable = [
        'nama',     
        'username',  
        'email',
        'password',
        'hp',     
        'alamat',  
        'role', 
        'foto',  
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function transaksi()
    {
        // Menghubungkan ke tabel transaksi menggunakan foreign key 'user_id'
        return $this->hasMany(\App\Models\Transaksi::class, 'user_id', 'id');
    }
}