<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - TasyaAzahra</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght=400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { 
            font-family: 'Quicksand', sans-serif; 
            background-color: #fff9f9; 
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        a { text-decoration: none !important; }
    </style>
</head>
<body>

<!-- NAVBAR MINIMALIS (KHUSUS HALAMAN PROFIL) -->
<nav class="bg-white/80 backdrop-blur-md border-b border-pink-50 py-4 px-10 flex justify-end items-center sticky top-0 z-[1050]">
    
    <!-- Semua menu digabung di dalam flex container ini agar otomatis merapat ke kanan -->
    <div class="flex items-center gap-5">
        <a href="/home" class="text-xs font-bold text-gray-500 hover:text-pink-400 transition uppercase tracking-wider">
            &larr; kembali ke toko
        </a>
        
        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="bg-gray-900 hover:bg-red-500 text-white px-5 py-2 rounded-full transition-all duration-300 text-xs font-bold uppercase tracking-wider">
                logout
            </button>
        </form>
    </div>
</nav>

<!-- KONTEN UTAMA PROFIL -->
<div class="max-w-5xl mx-auto px-6 mt-12 mb-20 space-y-8">
    
    <!-- TAMPILAN FOTO PROFIL & CIRI KHAS PENGGUNA -->
    <div class="glass-card rounded-[35px] shadow-xl shadow-pink-50/50 border border-white p-8 text-center relative overflow-hidden">
    <div class="absolute -top-10 -left-10 w-32 h-32 bg-pink-100 rounded-full blur-2xl opacity-50"></div>
    <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-pink-200 rounded-full blur-2xl opacity-40"></div>

    <div class="w-24 h-24 bg-pink-100 rounded-full p-1 overflow-hidden">
    @if(Auth::user()->foto)
        <img src="{{ asset('storage/' . Auth::user()->foto) }}" 
             alt="Foto Profil" 
             class="w-full h-full object-cover rounded-full"
             onerror="this.onerror=null;this.src='https://api.dicebear.com/7.x/adventurer/svg?seed={{ Auth::user()->nama }}';">
    @else
        <img src="https://api.dicebear.com/7.x/adventurer/svg?seed={{ Auth::user()->nama }}" 
             class="w-full h-full object-cover">
    @endif
</div>
        
        <h2 class="text-2xl font-bold text-gray-800 lowercase">{{ Auth::user()->nama }}</h2>
        <p class="text-sm text-gray-400 mt-1">{{ Auth::user()->email }}</p>
        
        <span class="mt-3 bg-pink-100 text-pink-500 text-[10px] font-extrabold uppercase tracking-widest px-4 py-1.5 rounded-full">
            Pelanggan Setia ✨
        </span>
    </div>
</div>

    <!-- BANNER MENU RIWAYAT TRANSAKSI -->
    <div class="glass-card rounded-[35px] overflow-hidden shadow-xl shadow-pink-50/50 border border-white p-6 flex flex-col sm:flex-row justify-between items-center gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center text-pink-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <div class="text-center sm:text-left">
                <h3 class="text-base font-bold text-gray-800 leading-tight">riwayat belanja kamu</h3>
                <p class="text-xs text-gray-400 mt-0.5">lihat total transaksi, detail nota pembelian, dan status pengiriman tas kamu</p>
            </div>
        </div>
        <a href="{{ route('user.riwayat') }}" class="w-full sm:w-auto bg-gray-900 hover:bg-pink-400 text-white px-6 py-3 rounded-[20px] font-bold text-xs transition-all duration-300 text-center uppercase tracking-wider">
            lihat riwayat &rarr;
        </a>
    </div>

    <!-- Grid Pengaturan Form Akun -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- FORM 1: DATA PRIBADI + UPLOAD FOTO (MENGGUNAKAN PARTIALS) -->
        <div class="lg:col-span-2 glass-card rounded-[35px] shadow-xl shadow-pink-50/50 border border-white p-8">
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- FORM 2: GANTI PASSWORD (MENGGUNAKAN PARTIALS) -->
        <div class="glass-card rounded-[35px] shadow-xl shadow-pink-50/50 border border-white p-8">
            @include('profile.partials.update-password-form')
        </div>

    </div>

    <!-- OPSI TAMBAHAN: HAPUS AKUN (MENGGUNAKAN PARTIALS) -->
    <div class="glass-card rounded-[35px] shadow-xl shadow-pink-50/50 border border-white p-8">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h4 class="text-sm font-bold text-gray-800">Hapus Akun Permanen</h4>
                <p class="text-xs text-gray-400 mt-1">Setelah akun dihapus, semua data pesanan dan riwayat belanja kamu akan hilang selamanya.</p>
            </div>
            <div>
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>

</div>

<!-- FOOTER -->
<footer class="bg-white py-12 text-center mt-20">
    <p class="text-gray-400 text-xs tracking-widest uppercase font-bold">© 2026 TasyaAzahra Studio — UMKM TAS</p>
</footer>

</body>
</html>