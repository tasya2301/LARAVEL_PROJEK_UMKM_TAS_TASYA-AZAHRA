<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart; 
use App\Models\Transaksi; // Menghubungkan ke tb_transaksi
use App\Models\TbDetail;  // Menghubungkan ke tb_detail
use App\Models\Produk;    // Menghubungkan ke tb_produk
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * 1. Menampilkan Halaman Keranjang (Sesuai PDF Fitur 5)
     */
    public function cart()
    {
        // Mengambil data keranjang milik pelanggan yang sedang login
        $cart = Cart::with('produk')->where('user_id', Auth::id())->get();

        // Hitung total harga keseluruhan untuk ditampilkan di halaman cart
        $total = 0;
        foreach ($cart as $item) {
            if ($item->produk) {
                $total += $item->produk->harga * $item->qty;
            }
        }

        // Return ke view cart dengan membawa data $cart dan $total biar baris 134 tidak error!
        return view('user.cart', compact('cart', 'total')); 
    }

    /**
     * 2. Fungsi Tambah ke Keranjang
     */
    public function add(string $id, Request $request)
    {
        $produk = Produk::findOrFail($id);
        $qty = (int) $request->query('qty', 1);
        $userId = Auth::id();

        $cartItem = Cart::where('user_id', $userId)->where('produk_id', $produk->id)->first();

        if ($cartItem) {
            $cartItem->qty += $qty;
            $cartItem->save();
        } else {
            $cart = new Cart();
            $cart->user_id = $userId;
            $cart->produk_id = $produk->id;
            $cart->qty = $qty;
            $cart->save();
        }

        // Setelah berhasil, lempar langsung ke halaman keranjang (cart.index)
        return redirect()->route('cart.index')->with('success', 'Produk masuk keranjang!');
    }

    /**
     * 3. Proses Checkout Resmi (Menyesuaikan ERD PDF Halaman 1)
     */
    /**
     * 3. Proses Checkout Resmi (Menyesuaikan ERD PDF Halaman 1)
     */
    public function prosesCheckout(Request $request)
    {
        // 1. Ambil semua item di keranjang user
        $cartItems = Cart::where('user_id', Auth::id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjangmu masih kosong!');
        }

        // 2. Hitung total harga sesuai dengan kolom '#total_harga' di PDF
        $totalHarga = 0;
        foreach ($cartItems as $item) {
            if ($item->produk) {
                $totalHarga += $item->produk->harga * $item->qty;
            }
        }

        // 3. Simpan ke tb_transaksi
        $transaksi = new Transaksi();
        
        // PERBAIKAN: Ubah id_pelanggan menjadi user_id jika kolom di database bernama user_id
        // Jika kolom di DB tetap mau dipaksa id_pelanggan, kamu harus buat file migration baru untuk mengubahnya.
        $transaksi->user_id = Auth::id(); 
        
        $transaksi->user_id = Auth::id(); // Make sure user_id is explicitly set here
        $transaksi->tanggal = now()->format('Y-m-d'); 
        $transaksi->total_biaya = $totalHarga; //  Fixed to match your table column
        $transaksi->metode_bayar = $request->input('metode_pembayaran', 'COD'); 
        $transaksi->kurir = $request->input('ekspedisi', 'J&T'); 
        $transaksi->status = 'sukses';
        $transaksi->save(); // Sekarang aman saat disave!

        // 4. Pindahkan item dari keranjang ke tb_detail sesuai struktur PDF
        foreach ($cartItems as $item) {
            if ($item->produk) {
                $detail = new TbDetail(); 
                $detail->id_transaksi = $transaksi->id;
                $detail->id_produk = $item->produk_id;          // Relasi ke tb_produk
                $detail->jumlah = $item->qty;                  // Kolom jumlah
                $detail->save();

                // Potong stok di tb_produk otomatis
                $produk = Produk::find($item->produk_id);
                if ($produk) {
                    $produk->stok = $produk->stok - $item->qty;
                    $produk->save();
                }
            }
        }

        // 5. Kosongkan keranjang belanja karena sudah dibeli
        Cart::where('user_id', Auth::id())->delete();

        // 6. Alihkan ke halaman cetak invoice bawaan pelanggan
        return redirect()->route('checkout.invoice', $transaksi->id);
    }



    /**
 * Fungsi untuk menambah atau mengurangi quantity langsung dari halaman cart
 */
public function update(Request $request, $id)
{
    $cartItem = Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
    $produk = $cartItem->produk;

    // Ambil aksi apakah 'tambah' atau 'kurang'
    $action = $request->input('action');

    if ($action === 'increase') {
        // Cek apakah stok produk masih mencukupi
        if ($cartItem->qty < $produk->stok) {
            $cartItem->qty += 1;
            $cartItem->save();
            return redirect()->back()->with('success', 'Jumlah produk berhasil ditambah! ✨');
        } else {
            return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
        }
    } elseif ($action === 'decrease') {
        // Jika qty dikurangi dan sudah menyentuh angka 1, maka jangan biarkan kurang dari 1
        if ($cartItem->qty > 1) {
            $cartItem->qty -= 1;
            $cartItem->save();
            return redirect()->back()->with('success', 'Jumlah produk berhasil dikurangi!');
        } else {
            // Opsional: Kalau qty = 1 lalu diklik minus lagi, bisa otomatis dihapus dari keranjang
            $cartItem->delete();
            return redirect()->back()->with('success', 'Produk dihapus dari keranjang.');
        }
    }

    return redirect()->back();
}

    /**
     * Fungsi untuk menghapus item dari keranjang belanja
     */
    public function destroy($id)
    {
        // 1. Cari data keranjang berdasarkan id dan pastikan milik user yang sedang login
        $cartItem = Cart::where('id', $id)->where('user_id', Auth::id())->first();

        if ($cartItem) {
            // 2. Hapus item tersebut
            $cartItem->delete();
            return redirect()->route('cart.index')->with('success', 'Produk berhasil dihapus dari keranjang! ✨');
        }

        return redirect()->route('cart.index')->with('error', 'Produk tidak ditemukan atau bukan milik Anda.');
    }

    /**
     *  Menampilkan & Cetak Invoice (Sesuai Fitur 6 PDF)
     */
    public function invoice($id)
    {
        // 1. Ganti pencarian berdasarkan kolom 'id' sesuai dengan isi tabel transaksi kamu
        $transaksi = Transaksi::with(['detail.produk', 'user'])
            ->where('id', $id) // Diubah dari 'id_transaksi' menjadi 'id'
            ->firstOrFail();
        
        // 2. Pemetaan / Mapping dinamis agar variabel lamanya tetap bisa dibaca oleh file Blade kamu
        $transaksi->id_transaksi = $transaksi->id; // Dibander balik agar Blade yang memanggil $transaksi->id_transaksi tidak error
        $transaksi->tanggal_transaksi = $transaksi->tanggal;
        $transaksi->ekspedisi = $transaksi->kurir;
        $transaksi->metode_pembayaran = $transaksi->metode_bayar;
        
        // 3. Menghitung subtotal dan memetakan properti item detail
        foreach ($transaksi->detail as $item) {
            $item->qty = $item->jumlah; // Kolom 'jumlah' di tb_detail dibaca sebagai 'qty'
            $item->harga_satuan = $item->produk->harga ?? 0;
            $item->subtotal = $item->harga_satuan * $item->qty;
        }
        
        $transaksi->detailTransaksi = $transaksi->detail;

        return view('user.invoice', compact('transaksi'));
    }

    public function checkout()
    {
        return redirect()->back()->with('success', 'Checkout berhasil');
    }
}