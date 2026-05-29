<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $transaksi->id ?? $transaksi->id_transaksi }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50/30 font-sans antialiased min-h-screen py-10 px-4">

    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-md shadow-pink-100/50 border border-pink-100 overflow-hidden">
        
        <div class="bg-gradient-to-r from-pink-400 via-pink-500 to-rose-400 text-white p-8 md:p-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="bg-white/20 text-white text-xs font-bold tracking-widest uppercase px-3 py-1 rounded-full backdrop-blur-sm">Official Receipt</span>
                <h1 class="text-3xl font-extrabold tracking-tight mt-2">INVOICE</h1>
                <p class="text-pink-100 text-sm mt-1">No. Transaksi: #{{ $transaksi->id ?? $transaksi->id_transaksi }}</p>
            </div>
            <div class="text-left md:text-right">
                <h2 class="text-2xl font-black text-white tracking-wider drop-shadow-sm">UMKM TAS</h2>
                <p class="text-xs text-pink-100 mt-1">Koleksi Tas Premium & Elegan</p>
            </div>
        </div>

        <div class="p-8 border-b border-pink-50 grid grid-cols-1 md:grid-cols-2 gap-8 text-sm bg-pink-50/10">
            <div>
                <h3 class="font-bold uppercase tracking-wider text-xs mb-3 text-pink-400">Penerima:</h3>
                <p class="font-bold text-gray-800 text-base mb-1">{{ $transaksi->user->nama ?? $transaksi->user->name ?? 'Pelanggan Setia' }}</p>
                <p class="text-gray-600">{{ $transaksi->user->email ?? '' }}</p>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-pink-100 text-pink-700 mt-3 capitalize">
                    Status Pembayaran: {{ $transaksi->status ?? 'sukses' }}
                </span>
            </div>
            <div class="md:text-right flex flex-col md:items-end">
                <h3 class="font-bold uppercase tracking-wider text-xs mb-3 text-pink-400">Metode & Pengiriman:</h3>
                <p class="text-gray-700 mb-1">
                    <span class="font-medium text-gray-900">Tanggal Transaksi:</span> 
                    {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi ?? $transaksi->tanggal)->format('d M Y') }}
                </p>
                <p class="text-gray-700 mb-1"><span class="font-medium text-gray-900">Ekspedisi:</span> {{ $transaksi->ekspedisi ?? $transaksi->kurir }}</p>
                <p class="text-gray-700"><span class="font-medium text-gray-900">Pembayaran:</span> {{ $transaksi->metode_pembayaran ?? $transaksi->metode_bayar }}</p>
            </div>
        </div>

        <div class="p-8">
            <h3 class="font-bold uppercase tracking-wider text-xs mb-4 text-pink-400">Daftar Produk Yang Dibeli</h3>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-pink-100 text-pink-600 text-xs uppercase tracking-wider font-bold">
                            <th class="py-3 px-2 bg-pink-50/40 rounded-l-lg">Item Tas</th>
                            <th class="py-3 px-2 bg-pink-50/40 text-center">Qty</th>
                            <th class="py-3 px-2 bg-pink-50/40 text-right">Harga Satuan</th>
                            <th class="py-3 px-2 bg-pink-50/40 text-right rounded-r-lg">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-50 text-sm text-gray-700">
                        @foreach (($transaksi->detailTransaksi ?? $transaksi->detail) as $item)
                        <tr class="hover:bg-pink-50/10 transition-colors">
                            <td class="py-4 px-2">
                                <span class="font-bold text-gray-900 block text-base">{{ $item->produk->nama ?? $item->produk->nama_produk ?? 'Produk Terhapus' }}</span>
                                <span class="text-xs text-gray-400 italic">Handmade Bag Series</span>
                            </td>
                            <td class="py-4 px-2 text-center font-bold text-pink-600 bg-pink-50/5">{{ $item->qty ?? $item->jumlah }}x</td>
                            <td class="py-4 px-2 text-right">Rp {{ number_format($item->harga_satuan ?? $item->produk->harga ?? 0, 0, ',', '.') }}</td>
                            <td class="py-4 px-2 text-right font-bold text-gray-900">
                                Rp {{ number_format(($item->subtotal ?? (($item->produk->harga ?? 0) * ($item->jumlah ?? 1))), 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

           

        <div class="bg-pink-50/20 px-8 py-5 flex flex-col sm:flex-row justify-between items-center gap-3 border-t border-pink-50">
            <p class="text-xs text-pink-400 font-medium text-center sm:text-left">💕 Terima kasih banyak telah berbelanja di UMKM Tas!</p>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <a href="{{ url('/home') }}" class="w-full sm:w-auto text-center px-4 py-2 text-xs font-bold text-pink-600 bg-white border border-pink-200 rounded-xl shadow-sm hover:bg-pink-50 transition">
                    Kembali Belanja
                </a>
                <button onclick="window.print()" class="w-full sm:w-auto text-center px-5 py-2 text-xs font-bold text-white bg-gradient-to-r from-pink-500 to-rose-500 rounded-xl shadow-sm hover:opacity-90 transition flex items-center justify-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Invoice
                </button>
                 <div class="flex items-center gap-2 w-full sm:w-auto">
                <a href="{{ url('/riwayat') }}" class="w-full sm:w-auto text-center px-4 py-2 text-xs font-bold text-pink-600 bg-white border border-pink-200 rounded-xl shadow-sm hover:bg-pink-50 transition">
                     Riwayat
                </a>
            </div>
        </div>

    </div>
</div>

    <style>
        @media print {
            body { background-color: white; padding: 0; }
            .max-w-3xl { border: none; shadow: none; box-shadow: none; max-w: 100%; }
            button, a { display: none !important; }
        }
    </style>
</body>
</html>