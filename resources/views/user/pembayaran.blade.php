<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Pembayaran - TasyaAzahra</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Quicksand', sans-serif; 
            background-color: #fff9f9; 
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        /* Style khusus saat halaman dicetak (print) */
        @media print {
            body { background: white; }
            .no-print { display: none !important; }
            .print-card {
                border: none !important;
                box-shadow: none !important;
                background: white !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="py-10">

<div class="max-w-3xl mx-auto px-6">
    
    <!-- TOMBOL AKSI (Akan Tersembunyi Saat Dicetak) -->
    <div class="flex justify-between items-center mb-8 no-print">
        <a href="{{ url('/user/index') }}" class="text-gray-600 hover:text-pink-500 font-bold flex items-center gap-2 transition">
            ⬅️ Kembali Belanja
        </a>
        <button onclick="window.print()" class="bg-gray-900 hover:bg-pink-400 text-white px-6 py-2.5 rounded-full font-bold shadow-md transition-all text-sm">
            🖨️ Cetak Invoice
        </button>
    </div>

    <!-- NOTIFIKASI SUKSES (no-print) -->
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 mb-6 text-center text-sm font-medium no-print">
        🎉 Checkout Berhasil! Pesananmu sedang kami siapkan dengan cinta. 💖
    </div>

    <!-- KARTU INVOICE UTAMA -->
    <div class="glass-card print-card rounded-[35px] p-10 shadow-2xl shadow-pink-100/40 relative overflow-hidden">
        
        <!-- Hiasan Atas -->
        <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-pink-200 via-pink-300 to-pink-200"></div>

        <!-- HEADER INVOICE -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gray-100 pb-8 gap-4">
            <div>
                <div class="text-2xl font-bold text-gray-800 lowercase">
                    tasya<span class="text-pink-400">azahra.</span>
                </div>
                <p class="text-xs text-gray-400 mt-1">Grosir Tas Cantik & Berkualitas</p>
            </div>
            <div class="sm:text-right">
                <span class="bg-pink-100 text-pink-600 text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full">
                    Selesai / Lunas
                </span>
                <h3 class="text-xl font-bold text-gray-800 mt-2">INVOICE</h3>
                <p class="text-xs text-gray-400">#TRX-{{ strtoupper(Str::random(6)) }}-{{ date('Ymd') }}</p>
            </div>
        </div>

        <!-- DETAIL INFO -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 my-8 text-sm">
            <div>
                <p class="text-gray-400 font-medium">Ditagih Kepada:</p>
                <h4 class="font-bold text-gray-800 mt-1 text-base">{{ Auth::user()->name ?? 'Pelanggan Cantik' }}</h4>
                <p class="text-gray-500 mt-0.5">{{ Auth::user()->email ?? '-' }}</p>
                <p class="text-gray-500">{{ Auth::user()->hp ?? '-' }}</p>
            </div>
            <div class="sm:text-right">
                <p class="text-gray-400 font-medium">Detail Pengiriman & Bayar:</p>
                <p class="text-gray-800 font-bold mt-1">Kurir: <span class="text-pink-400">{{ $ekspedisi ?? 'J&T Express' }}</span></p>
                <p class="text-gray-800 font-bold">Metode: <span class="text-pink-400">{{ $metode_pembayaran ?? 'Transfer Bank' }}</span></p>
                <p class="text-gray-400 text-xs mt-2">Tanggal: {{ date('d F Y') }}</p>
            </div>
        </div>

        <!-- TABEL DATA PRODUK -->
        <div class="border-t border-b border-gray-100 py-4 my-6">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-gray-400 uppercase text-[11px] font-bold tracking-wider">
                        <th class="py-2">Produk</th>
                        <th class="py-2 text-center">Jumlah</th>
                        <th class="py-2 text-right">Harga Satuan</th>
                        <th class="py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 divide-y divide-gray-50">
                    @foreach($cart as $item)
                    @if($item->produk)
                    <tr>
                        <td class="py-3 font-bold text-gray-800 uppercase">{{ $item->produk->nama }}</td>
                        <td class="py-3 text-center font-medium">{{ $item->qty }}</td>
                        <td class="py-3 text-right">Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</td>
                        <td class="py-3 text-right font-bold text-gray-900">
                            Rp {{ number_format($item->produk->harga * $item->qty, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- FOOTER TOTAL -->
        <div class="flex justify-between items-center mt-6">
            <div>
                <p class="text-xs text-gray-400 italic">Terima kasih sudah berbelanja di toko kami! ✨</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Total Biaya</p>
                <h2 class="text-3xl font-bold text-pink-500 mt-1">
                    Rp {{ number_format($total, 0, ',', '.') }}
                </h2>
            </div>
        </div>

    </div>
</div>

</body>
</html>