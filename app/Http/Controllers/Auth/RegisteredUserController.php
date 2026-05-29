<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi semua input dari form registrasi secara ketat
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'hp' => ['required', 'string', 'max:15'], // Ditambahkan validasi No HP
            'alamat' => ['required', 'string'],       // Ditambahkan validasi Alamat
            'role' => ['required', 'string', 'in:pelanggan,admin'], // Menjaga agar role hanya bisa diisi pelanggan/admin
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Simpan ke database menggunakan kolom yang sesuai
        $user = User::create([
            'nama' => $request->nama, 
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'hp' => $request->hp, 
            'alamat' => $request->alamat, 
            'role' => $request->role, 
        ]);

        event(new Registered($user));

        Auth::login($user);

        // 3. Logika pengalihan dinamis sesuai dengan role yang dipilih
        if ($user->role === 'admin') {
            // Jika admin, arahkan ke dashboard admin
            return redirect()->route('dashboard');
        }

        // Jika pelanggan, arahkan ke halaman utama katalog produk
        return redirect('/');
    }
}