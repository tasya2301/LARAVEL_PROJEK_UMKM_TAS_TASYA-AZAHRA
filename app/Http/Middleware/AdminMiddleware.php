<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Menangani permintaan yang masuk.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Cek apakah kolom 'role' pada user yang login adalah 'admin'
        if (Auth::user()->role !== 'admin') {
            
            // JANGAN DIARAHKAN KE 'dashboard' (Karena dashboard itu punya Admin)
            // Alihkan pelanggan ke halaman utama mereka yaitu 'user.index' atau '/home'
            return redirect()->route('user.index')->with('error', 'Akses Ditolak! Anda bukan Administrator.');
        }

        // 3. Jika dia adalah admin, lanjutkan permintaan ke halaman dashboard admin
        return $next($request);
    }
}