<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Produk - UMKM TAS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50/20 antialiased min-h-screen">

    @include('layouts.navbar')

    <div class="max-w-6xl mx-auto px-4 py-10">
        <div class="text-center max-w-xl mx-auto mb-10">
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Koleksi Tas Premium</h1>
            <p class="text-sm text-gray-500 mt-2">Temukan berbagai pilihan tas handmade elegan dengan kualitas terbaik untuk melengkapi gaya harimu.</p>
        </div>

        <div class="flex flex-wrap justify-center gap-3 mb-10">
            <a href="{{ url('/produk') }}" class="px-5 py-2.5 rounded-full text-sm font-bold bg-pink-500 text-white shadow-sm transition hover:opacity-90">
                ✨ Semua
            </a>
            <a href="{{ url('/produk?kategori=backpack') }}" class="px-5 py-2.5 rounded-full text-sm font-bold bg-white text-gray-700 border border-pink-100 shadow-sm transition hover:bg-pink-50 hover:text-pink-500">
                🏷️ Backpack
            </a>
            <a href="{{ url('/produk?kategori=sling-bag') }}" class="px-5 py-2.5 rounded-full text-sm font-bold bg-white text-gray-700 border border-pink-100 shadow-sm transition hover:bg-pink-50 hover:text-pink-500">
                🏷️ Sling Bag
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse ($produk as $p)
            <div class="bg-white rounded-2xl border border-pink-100 shadow-sm overflow-hidden hover:shadow-md transition">
                <div class="h-48 bg-pink-100 flex items-center justify-center text-pink-400 font-medium">
                    <span class="text-xs">Foto {{ $p->nama_produk }}</span>
                </div>
                <div class="p-5">
                    <span class="text-xs font-bold text-pink-400 uppercase tracking-wider">{{ $p->kategori }}</span>
                    <h3 class="font-bold text-gray-900 text-base mt-1 line-clamp-1">{{ $p->nama_produk }}</h3>
                    <p class="text-sm text-pink-600 font-extrabold mt-2">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-400 mt-1">Stok resmi: {{ $p->stok }}</p>
                    
                    <form action="{{ url('/cart/add') }}" method="POST" class="mt-4">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $p->id }}">
                        <button type="submit" class="w-full text-center py-2 text-xs font-bold text-white bg-pink-500 rounded-xl hover:bg-pink-600 transition">
                            + Masukkan Keranjang
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-10">
                <p class="text-gray-400 font-medium">Belum ada produk tas yang tersedia.</p>
            </div>
            @endforelse
        </div>
    </div>

</body>
</html>