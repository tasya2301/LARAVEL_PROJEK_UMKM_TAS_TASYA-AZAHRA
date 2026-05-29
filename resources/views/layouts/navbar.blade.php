<nav class="bg-white border-b border-pink-100 shadow-sm sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ url('/home') }}" class="text-xl font-black tracking-wider text-pink-500">UMKM TAS</a>
                
                <div class="hidden md:flex space-x-4 text-sm font-semibold text-gray-600">
                    <a href="{{ url('/home') }}" class="px-3 py-2 rounded-lg hover:text-pink-500 hover:bg-pink-50 transition">Home</a>
                    <a href="{{ url('/produk') }}" class="px-3 py-2 rounded-lg hover:text-pink-500 hover:bg-pink-50 transition">Produk</a>
                    <a href="{{ url('/tentang') }}" class="px-3 py-2 rounded-lg hover:text-pink-500 hover:bg-pink-50 transition">Tentang</a>
                    <a href="{{ url('/kontak') }}" class="px-3 py-2 rounded-lg hover:text-pink-500 hover:bg-pink-50 transition">Kontak</a>
                </div>
            </div>

            <div class="flex items-center">
                <a href="{{ url('/cart') }}" class="flex items-center gap-1.5 px-4 py-2 text-sm font-bold text-white bg-gradient-to-r from-pink-500 to-rose-500 rounded-xl shadow-sm hover:opacity-90 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Keranjang
                </a>
            </div>
        </div>
    </div>
</nav>