<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Cart; 
use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
   public function index(Request $request)
    {
        $query = Produk::query();

        // Menggunakan LIKE agar pencarian bersifat Case-Insensitive (tidak sensitif huruf besar/kecil)
        if ($request->has('kategori') && $request->kategori != 'Semua') {
            $query->where('kategori', 'LIKE', trim($request->kategori));
        }

        $produk = $query->get();
        $kategori = \App\Models\Kategori::all(); 

        return view('user.index', compact('produk', 'kategori'));
    }

    // Poin 5: Implementasi Tambah ke Keranjang
    public function tambahKeranjang(Request $request, $id)
    {
        // Cek login (Instruksi: Pelanggan tidak bisa transaksi jika belum login)
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        $produk = Produk::findOrFail($id);

        // Simpan ke tabel keranjang (Cart)
        Cart::create([
            'user_id' => Auth::id(),
            'produk_id' => $id,
            'jumlah' => $request->jumlah ?? 1,
            'harga' => $produk->harga
        ]);

        return redirect()->route('cart')->with('success', 'Barang berhasil masuk keranjang!');
    }

    // Poin 4 & 6: Riwayat Transaksi & Cetak Invoice
    public function riwayat()
    {
        // Ambil semua transaksi milik user yang sedang login, diurutkan dari yang paling baru
        $riwayat = Transaksi::where('user_id', Auth::id())
                            ->orderBy('created_at', 'desc')
                            ->get();

        // Lempar data riwayat ke file view blade
        return view('user.riwayat', compact('riwayat'));
    }
}