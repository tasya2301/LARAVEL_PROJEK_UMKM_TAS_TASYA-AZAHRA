<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        // Produk
        $produk = Produk::all();

        // Pelanggan
        $pelanggan = User::with('transaksi')
            ->where('role', 'pelanggan')
            ->get();

        // Transaksi
        $transaksi = Transaksi::with('user')
            ->latest()
            ->get();

        // Statistik kategori
        $kategori = Kategori::withCount('produk')
            ->get();

        return view('admin.dashboard', [
            'produk' => $produk,
            'pelanggan' => $pelanggan,
            'transaksi' => $transaksi,
            'kategori' => $kategori,
        ]);
    }

    // Reset password
   public function resetPassword($id)
    {
        // 1. Cari user/pelanggan
        $user = User::findOrFail($id);

        // 2. Set password barunya jadi 12345678
        $user->update([
            'password' => Hash::make('12345678')
        ]);

        // 3. Kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Password untuk ' . ($user->nama ?? $user->name) . ' berhasil direset menjadi 12345678!');
    }


    // Tambahkan ini di dalam class AdminController, di bawah fungsi resetPassword

    public function destroyTransaksi($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->back()->with('success', 'Data transaksi berhasil dihapus.');
    }
}