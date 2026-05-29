<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        $kategori = Kategori::all();
        return view('dashboard', compact('produk', 'kategori'));
    }

    public function store(Request $request)
    {
        // 1. Validasi
        $data = $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'kategori' => 'required',
            'deskripsi' => 'nullable|string',
            'poto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        // 2. KONVERSI: Cari ID Kategori berdasarkan nama teks yang dikirim form
        $kategoriData = Kategori::where('nama', $request->kategori)->first();

        if ($kategoriData) {
            // Ubah nilai teks 'Selempang' menjadi ID Kategori (Angka)
            $data['kategori'] = $kategoriData->id;
        } else {
            // Jika kategori tidak ditemukan, kembalikan error ke halaman sebelumnya
            return redirect()->back()->withErrors(['kategori' => 'Kategori tidak ditemukan di database.'])->withInput();
        }

        // 3. Upload foto
        if ($request->hasFile('poto')) {
            $data['poto'] = $request->file('poto')->store('produk', 'public');
        }

        // 4. Simpan ke database
        Produk::create($data);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'kategori' => 'required',
            'deskripsi' => 'nullable|string',
            'poto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        // 2. KONVERSI: Cari ID Kategori berdasarkan nama teks yang dikirim form
        $kategoriData = Kategori::where('nama', $request->kategori)->first();

        if ($kategoriData) {
            // Ubah nilai teks 'Selempang' menjadi ID Kategori (Angka)
            $data['kategori'] = $kategoriData->id;
        } else {
            return redirect()->back()->withErrors(['kategori' => 'Kategori tidak valid.'])->withInput();
        }

        // 3. Update foto
        if ($request->hasFile('poto')) {
            // hapus lama
            if ($produk->poto && Storage::disk('public')->exists($produk->poto)) {
                Storage::disk('public')->delete($produk->poto);
            }

            // simpan baru
            $data['poto'] = $request->file('poto')->store('produk', 'public');
        }

        // 4. Proses update ke database
        $produk->update($data);

        return redirect()->route('dashboard')->with('success', 'Produk berhasil diupdate!');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        // hapus foto
        if ($produk->poto && Storage::disk('public')->exists($produk->poto)) {
            Storage::disk('public')->delete($produk->poto);
        }

        $produk->delete();

        return redirect()->route('dashboard')->with('success', 'Produk berhasil dihapus!');
    }
}