<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di TasyaAzahra Store</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght=400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { 
            font-family: 'Quicksand', sans-serif; 
            background-color: #fff9f9; 
            scroll-behavior: smooth; 
        }

        /* FIX CAROUSEL */
        .carousel {
            display: block !important;
            border-radius: 40px;
            overflow: hidden;
            z-index: 1;
        }
        .carousel-item {
            height: 480px; 
        }
        .carousel-item img {
            height: 100%;
            width: 100%;
            object-fit: cover;
        }

        /* Glassmorphism Effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Swiper Pagination Pink */
        .swiper-pagination-bullet-active {
            background: #ffb6b6 !important;
        }

        a { text-decoration: none !important; }
        [x-cloak] { display: none !important; }
    </style>
</head>

<body x-data="{ openDetail: false, selectedProduct: {}, qty: 1 }">

{{-- Proteksi Role Admin --}}
@if(Auth::check() && Auth::user()->role === 'admin')
    <div class="text-center py-20">
        <p class="text-gray-500">Anda adalah Admin. Silakan akses <a href="/admin" class="text-pink-400 font-bold underline">Dashboard Admin</a>.</p>
    </div>
@else

<!-- NAVBAR UTAMA -->
<nav class="bg-white/80 backdrop-blur-md border-b border-pink-50 py-4 px-10 flex justify-between items-center sticky top-0 z-[1050]">

    <div class="flex items-center gap-3">
        @auth
            <!-- Menampilkan Foto jika sudah Login -->
            <a href="{{ route('profile.edit') }}" class="w-9 h-9 bg-gradient-to-tr from-pink-300 to-rose-300 rounded-full p-0.5 shadow-md overflow-hidden flex items-center justify-center hover:scale-105 transition-all duration-300" title="Ke Profil Saya">
                @if(Auth::user()->foto)
                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" 
                         alt="Foto Profil {{ Auth::user()->nama }}" 
                         class="w-full h-full object-cover rounded-full">
                @else
                    <img src="https://api.dicebear.com/7.x/adventurer/svg?seed={{ Auth::user()->nama }}" 
                         alt="Avatar Default" 
                         class="w-full h-full object-cover bg-pink-50 rounded-full">
                @endif
            </a>
        @else
            <!-- Menampilkan Ikon Sparkle jika Belum Login -->
            <div class="w-8 h-8 bg-pink-200 rounded-full flex items-center justify-center">
                <span class="text-white text-xs">✨</span>
            </div>
        @endauth

        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight text-gray-800 lowercase">
            tasya<span class="text-pink-400">azahra.</span>
        </a>
    </div>

    <div class="hidden md:flex items-center gap-8 font-semibold text-sm">
        <a href="#" class="text-gray-600 hover:text-pink-400 transition">home</a>
        <a href="#produk" class="text-gray-600 hover:text-pink-400 transition">produk</a>
        <a href="#tentang" class="text-gray-600 hover:text-pink-400 transition">tentang</a>
        <a href="#kontak" class="text-gray-600 hover:text-pink-400 transition">kontak</a>
    </div>

    <div class="flex items-center gap-4">
        @auth
            <!-- Navigasi Keranjang & Logout jika sudah Login -->
            <a href="/cart" class="w-10 h-10 bg-pink-50 text-pink-400 rounded-full flex items-center justify-center hover:bg-pink-100 hover:text-pink-500 transition-all duration-300 shadow-sm relative mr-1" title="Keranjang Belanja">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 100 4 2 2 0 000-4z" />
                </svg>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit"
                class="bg-gray-900 hover:bg-red-500 text-white px-6 py-2 rounded-full transition-all duration-300 text-sm font-semibold shadow-lg shadow-gray-200 uppercase tracking-wider">
                    logout
                </button>
            </form>
        @else
            <!-- Navigasi Masuk & Daftar jika Belum Login -->
            <a href="{{ route('login') }}" class="text-gray-600 hover:text-pink-400 transition font-bold text-sm">masuk</a>
            <a href="{{ route('register') }}"
            class="bg-gray-900 hover:bg-pink-500 text-white px-6 py-2 rounded-full transition-all duration-300 text-sm font-semibold shadow-lg shadow-gray-200">
                daftar
            </a>
        @endauth
    </div>

</nav>



<!-- CAROUSEL BANNER -->
<div class="max-w-7xl mx-auto px-6 mt-6">
    <div id="mainCarousel" class="carousel slide shadow-2xl shadow-pink-100" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://i.pinimg.com/1200x/17/d5/6d/17d56d5b203033fe9d0d2ccd0a53ea56.jpg" alt="Slide 1">
                <div class="carousel-caption d-none d-md-block text-start left-12 bottom-12">
                    <span class="bg-white/90 text-pink-400 px-4 py-1 rounded-full text-xs font-bold uppercase tracking-widest">New Arrivals</span>
                    <h2 class="text-5xl font-bold text-white mt-4 drop-shadow-lg">koleksi tas <br> gemas.</h2>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://i.pinimg.com/736x/ee/14/8a/ee148ab7197ebb6a505fa191d6376b5b.jpg" alt="Slide 2">
                <div class="carousel-caption d-none d-md-block text-start left-12 bottom-12">
                    <span class="bg-white/90 text-pink-400 px-4 py-1 rounded-full text-xs font-bold uppercase tracking-widest">Limited Edition</span>
                    <h2 class="text-5xl font-bold text-white mt-4 drop-shadow-lg">pilihan <br> terbaikmu.</h2>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-black/20 rounded-full p-3" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-black/20 rounded-full p-3" aria-hidden="true"></span>
        </button>
    </div>
</div>

<!-- TITLE PRODUK -->
<div id="produk" class="max-w-7xl mx-auto mt-20 px-6 flex justify-between items-end pt-12">
    <div>
        <h2 class="text-3xl font-bold text-gray-800">untuk <span class="text-pink-300">kamu</span></h2>
        <p class="text-gray-400 mt-2">produk pilihan yang bikin harimu makin ceria</p>
    </div>
</div>

<!-- SLIDER PRODUK -->
<div class="max-w-7xl mx-auto mt-10 px-6 mb-20">
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            @php
                $filteredProduk = $produk;
                if(request()->has('kategori') && request('kategori') != 'Semua') {
                    $filteredProduk = $produk->where('kategori', request('kategori'));
                }
            @endphp

            @forelse($filteredProduk as $item)
            <div class="swiper-slide">
                <div class="glass-card rounded-[35px] overflow-hidden shadow-xl shadow-pink-50/50 border border-white h-full flex flex-col group transition-all duration-500 hover:-translate-y-2">
                    <div class="relative h-72 m-3 overflow-hidden rounded-[28px]">
                        <img src="{{ $item->poto ? asset('storage/' . $item->poto) : 'https://via.placeholder.com/300' }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    </div>
                    <div class="p-6 pt-2 flex-1 flex flex-col">
                        <p class="text-pink-300 text-[10px] font-bold uppercase tracking-widest mb-1">{{ $item->kategori }}</p>
                        <h3 class="text-lg font-bold text-gray-800 leading-tight">{{ $item->nama }}</h3>
                        <p class="text-xl font-bold text-gray-900 mt-4 mb-6">Rp {{ number_format($item->harga,0,',','.') }}</p>

                        <button 
                            @click='selectedProduct = {
                                id: "{{ $item->id }}",
                                nama: "{{ $item->nama }}",
                                harga: "{{ $item->harga }}",
                                stok: "{{ $item->stok }}",
                                kategori: "{{ $item->kategoriDetail ? $item->kategoriDetail->nama : $item->kategori }}",
                                poto: "{{ $item->poto }}",
                                deskripsi: "{{ $item->deskripsi }}"
                            }; qty = 1; openDetail = true'
                            class="w-full mt-auto bg-gray-50 text-gray-800 py-3 rounded-[20px] font-bold hover:bg-pink-400 hover:text-white transition-all duration-300 border border-pink-100">
                            detail produk
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-20 w-full text-gray-400">Belum ada produk.</div>
            @endforelse
        </div>
        <div class="swiper-pagination mt-10"></div>
    </div>
</div>

<!-- SEKSI TENTANG -->
<div id="tentang" class="max-w-7xl mx-auto px-6 pt-16 mt-10">
    <div class="glass-card rounded-[40px] shadow-2xl shadow-pink-100/50 border border-white p-10 md:p-12 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
        <div>
            <span class="text-pink-400 text-xs font-bold uppercase tracking-widest bg-pink-50 px-4 py-1.5 rounded-full">Tentang Kami</span>
            <h2 class="text-4xl font-bold text-gray-800 mt-4 tracking-tight">tasya<span class="text-pink-400">azahra.</span> studio</h2>
            <p class="text-gray-500 text-sm mt-5 leading-relaxed font-medium">
                Kami merupakan UMKM lokal yang berfokus menghadirkan koleksi tas gemas berkualitas tinggi untuk menunjang keceriaan aktivitas harianmu. Setiap produk dirancang dengan penuh cinta dan material pilihan terbaik agar awet sekaligus membuat penampilanmu semakin percaya diri.
            </p>
        </div>
        <div class="h-80 rounded-[30px] overflow-hidden shadow-xl border border-pink-100/40">
            <img src="https://i.pinimg.com/736x/ee/14/8a/ee148ab7197ebb6a505fa191d6376b5b.jpg" alt="Tentang Studio" class="w-full h-full object-cover">
        </div>
    </div>
</div>

<!-- SEKSI KONTAK -->
<div id="kontak" class="max-w-7xl mx-auto px-6 pt-16 mt-10 mb-10">
    <div class="glass-card rounded-[40px] shadow-2xl shadow-pink-100/50 border border-white p-12 text-center relative overflow-hidden">
        <div class="absolute -top-10 -left-10 w-32 h-32 bg-pink-100 rounded-full blur-2xl opacity-40"></div>
        <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-pink-200 rounded-full blur-2xl opacity-40"></div>
        
        <span class="text-pink-400 text-xs font-bold uppercase tracking-widest bg-pink-50 px-4 py-1.5 rounded-full">Hubungi Kami</span>
        <h2 class="text-3xl font-bold text-gray-800 mt-5 tracking-tight">ada pertanyaan mengenai produk?</h2>
        <p class="text-gray-400 text-sm mt-2 font-medium">Tim Customer Service kami siap melayani kamu sepenuh hati</p>
        
        <div class="mt-10 flex flex-wrap justify-center gap-6 relative z-10">
            <div class="bg-white/90 border border-pink-100 rounded-full px-6 py-3 flex items-center gap-3 shadow-md transition hover:scale-105 duration-300">
                <span class="text-lg">📍</span>
                <span class="text-xs font-bold text-gray-700">Cirebon, Jawa Barat</span>
            </div>
            <div class="bg-white/90 border border-pink-100 rounded-full px-6 py-3 flex items-center gap-3 shadow-md transition hover:scale-105 duration-300">
                <span class="text-lg">📞</span>
                <span class="text-xs font-bold text-gray-700">+62 812-3456-7890</span>
            </div>
            <div class="bg-white/90 border border-pink-100 rounded-full px-6 py-3 flex items-center gap-3 shadow-md transition hover:scale-105 duration-300">
                <span class="text-lg">✉️</span>
                <span class="text-xs font-bold text-gray-700">support@tasyaazahra.com</span>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DETAIL PRODUK -->
<div x-show="openDetail" x-transition.opacity x-cloak class="fixed inset-0 z-[2000] flex items-center justify-center bg-gray-900/40 backdrop-blur-md p-4">
    <div @click.away="openDetail = false" class="bg-white rounded-[40px] overflow-hidden max-w-4xl w-full shadow-2xl flex flex-col md:flex-row relative">
        <button @click="openDetail = false" class="absolute top-6 right-6 z-10 bg-white/80 w-10 h-10 rounded-full flex items-center justify-center text-gray-500 hover:text-pink-400 shadow-md">✕</button>
        
        <div class="md:w-1/2 h-[400px] md:h-auto p-4">
            <img :src="selectedProduct.poto ? '/storage/' + selectedProduct.poto : 'https://via.placeholder.com/300'" 
                 class="w-full h-full object-cover rounded-[30px]">
        </div>

        <div class="md:w-1/2 p-10 flex flex-col justify-center">
            <span class="text-pink-300 text-xs font-bold uppercase tracking-widest" x-text="selectedProduct.kategori"></span>
            <h2 class="text-3xl font-bold text-gray-800 mt-4" x-text="selectedProduct.nama"></h2>
            <p class="text-gray-500 mt-4 text-sm leading-relaxed" x-text="selectedProduct.deskripsi || 'Tidak ada deskripsi produk.'"></p>
            
            <div class="mt-8">
                <p class="text-3xl font-bold text-gray-900" x-text="'Rp ' + (parseInt(selectedProduct.harga || 0) * qty).toLocaleString('id-ID')"></p>
                <p class="text-gray-400 text-xs mt-1" x-text="'Sisa stok: ' + selectedProduct.stok"></p>
            </div>

            <div class="mt-8 flex items-center gap-4">
                <p class="text-sm font-bold text-gray-700">Jumlah:</p>
                <div class="flex items-center border-2 border-pink-100 rounded-full overflow-hidden bg-white">
                    <button @click="if(qty > 1) qty--" class="px-4 py-2 hover:bg-pink-50 text-pink-400 transition font-bold">−</button>
                    <span class="px-4 py-2 text-gray-800 font-bold min-w-[40px] text-center" x-text="qty"></span>
                    <button @click="if(qty < selectedProduct.stok) qty++" class="px-4 py-2 hover:bg-pink-50 text-pink-400 transition font-bold">+</button>
                </div>
            </div>

            <!-- Kondisi Tombol Pembelian di Modal -->
            @auth
                <a :href="'/add-cart/' + selectedProduct.id + '?qty=' + qty" class="mt-8 bg-gray-900 hover:bg-pink-400 text-white py-4 rounded-[25px] font-bold transition-all text-center shadow-lg shadow-gray-200">
                    masukkan ke keranjang
                </a>
            @else
                <a href="{{ route('login') }}" class="mt-8 bg-gray-900 hover:bg-pink-400 text-white py-4 rounded-[25px] font-bold transition-all text-center shadow-lg shadow-gray-200">
                    masuk untuk membeli
                </a>
            @endauth
        </div>
    </div>
</div>

@endif

<footer class="bg-white py-12 text-center mt-10">
    <p class="text-gray-400 text-xs tracking-widest uppercase font-bold">© 2026 TasyaAzahra Studio — UMKM TAS</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 25,
            pagination: { el: ".swiper-pagination", clickable: true },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 4 },
            },
        });
    });
</script>

</body>
</html>