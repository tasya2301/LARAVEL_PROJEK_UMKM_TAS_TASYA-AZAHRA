<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50/30 font-sans antialiased min-h-screen py-10 px-4">

    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-md shadow-pink-100/50 border border-pink-100 overflow-hidden">
        
        <div class="bg-gradient-to-r from-pink-400 via-pink-500 to-rose-400 text-white p-6 shadow-sm">
            <h1 class="text-2xl font-extrabold tracking-tight">Riwayat Belanja</h1>
            <p class="text-pink-100 text-xs mt-1">Daftar seluruh transaksi pembelian tas premium kamu</p>
        </div>

        <div class="p-6">
            @if($riwayat->isEmpty())
                <div class="text-center py-12">
                    <p class="text-gray-400 text-base mb-4">Kamu belum pernah melakukan transaksi apa pun.</p>
                    <a href="{{ url('/home') }}" class="inline-block px-5 py-2 text-sm font-bold text-white bg-pink-500 rounded-xl shadow-sm hover:bg-pink-600 transition">
                        Mulai Belanja Sekarang
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-pink-100 text-pink-600 text-xs uppercase tracking-wider font-bold">
                                <th class="py-3 px-4 bg-pink-50/40 rounded-l-lg">No. Transaksi</th>
                                <th class="py-3 px-4 bg-pink-50/40">Tanggal</th>
                                <th class="py-3 px-4 bg-pink-50/40 text-right">Total Biaya</th>
                                <th class="py-3 px-4 bg-pink-50/40 text-center">Status</th>
                                <th class="py-3 px-4 bg-pink-50/40 text-center rounded-r-lg">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-pink-50 text-sm text-gray-700">
                            @foreach($riwayat as $trx)
                            <tr class="hover:bg-pink-50/10 transition-colors">
                                <td class="py-4 px-4 font-bold text-gray-900">#{{ $trx->id }}</td>
                                <td class="py-4 px-4">
                                    {{ \Carbon\Carbon::parse($trx->tanggal)->format('d M Y') }}
                                </td>
                                <td class="py-4 px-4 text-right font-semibold text-gray-800">
                                    Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-pink-100 text-pink-700 capitalize">
                                        {{ $trx->status ?? 'sukses' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <a href="{{ route('checkout.invoice', $trx->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-white bg-gradient-to-r from-pink-500 to-rose-500 rounded-lg shadow-sm hover:opacity-90 transition">
                                        Lihat Invoice
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="mt-6 pt-4 border-t border-pink-100 flex justify-start">
                <a href="{{ url('/home') }}" class="text-xs font-bold text-pink-600 bg-white border border-pink-200 px-4 py-2 rounded-xl shadow-sm hover:bg-pink-50 transition">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>

    </div>
</body>
</html>