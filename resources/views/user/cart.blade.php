<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Cantik - TasyaAzahra</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    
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
    </style>
</head>

<body class="pb-20">

<nav class="bg-white/80 backdrop-blur-md border-b border-pink-50 py-5 px-12 flex justify-between items-center sticky top-0 z-50">
    <div class="flex items-center gap-2">
        <div class="w-8 h-8 bg-pink-200 rounded-full flex items-center justify-center">
            <span class="text-white text-xs">✨</span>
        </div>
        <div class="text-xl font-bold tracking-tight text-gray-800 lowercase">
            tasya<span class="text-pink-400">azahra.</span>
        </div>
    </div>
    
    <a href="{{ route('user.index') }}"
       class="bg-gray-900 hover:bg-pink-500 text-white px-8 py-2 rounded-full text-sm font-bold transition-all duration-300 shadow-lg shadow-gray-200">
        kembali
    </a>
</nav>

<div class="max-w-5xl mx-auto px-6 py-14">

    <div class="mb-12">
        <h1 class="text-4xl font-bold text-gray-800">keranjang <span class="text-pink-300">belanja.</span></h1>
        <p class="text-gray-400 mt-2">Pastikan barang pilihanmu sudah benar ya!</p>
    </div>

    @php $total = 0; @endphp

    <div class="grid grid-cols-1 gap-6">
        @forelse($cart as $item)
            @if($item->produk)
                @php 
                    // Hitung akumulasi total harga
                    $total += $item->produk->harga * $item->qty; 
                @endphp
                
                <div class="glass-card rounded-[35px] p-6 shadow-xl shadow-pink-50/50 flex flex-col md:flex-row items-center justify-between transition-all hover:-translate-y-1">
                    
                    <div class="flex flex-col md:flex-row items-center gap-8">
                        <div class="relative w-32 h-32 overflow-hidden rounded-[25px] shadow-inner">
                            <img src="{{ asset('storage/' . ($item->produk->poto ?? 'default.jpg')) }}" 
                                 class="w-full h-full object-cover">
                        </div>

                        <div class="text-center md:text-left">
                            <span class="text-pink-300 text-[10px] font-bold uppercase tracking-widest">{{ $item->produk->kategori }}</span>
                            <h2 class="text-xl font-bold text-gray-800 mt-1 uppercase">
                                {{ $item->produk->nama_produk ?? $item->produk->nama }}
                            </h2>
                            <p class="text-pink-500 font-bold mt-2 text-lg">
                                Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col items-center md:items-end gap-4 mt-6 md:mt-0">
                        
                        <div class="flex items-center border border-pink-100 rounded-2xl overflow-hidden bg-white shadow-sm">
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="m-0">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="action" value="decrease">
                                <button type="submit" class="px-4 py-2 hover:bg-pink-50 text-pink-400 transition font-black text-base">−</button>
                            </form>

                            <span class="px-4 py-2 text-gray-800 font-bold min-w-[45px] text-center text-sm bg-pink-50/30">
                                {{ $item->qty }}
                            </span>

                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="m-0">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="action" value="increase">
                                <button type="submit" class="px-4 py-2 hover:bg-pink-50 text-pink-400 transition font-black text-base">+</button>
                            </form>
                        </div>
                        
                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-300 hover:text-red-500 text-xs font-bold uppercase tracking-widest transition duration-300 underline underline-offset-4">
                                hapus item
                            </button>
                        </form>
                    </div>

                </div>
            @else
                <div class="glass-card rounded-[35px] p-6 shadow-xl shadow-pink-50/50 flex flex-col md:flex-row items-center justify-between opacity-70">
                    <div class="flex flex-col md:flex-row items-center gap-8">
                        <div class="w-32 h-32 bg-gray-100 rounded-[25px] flex items-center justify-center italic text-gray-400 text-xs">
                            Kosong
                        </div>
                        <div class="text-center md:text-left">
                            <h2 class="text-xl font-bold text-red-400 italic">Produk Tidak Tersedia</h2>
                            <p class="text-gray-400 text-sm">Item ini sudah dihapus dari toko.</p>
                        </div>
                    </div>
                    
                    <div class="mt-6 md:mt-0">
                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-600 text-xs font-bold uppercase tracking-widest transition duration-300 underline underline-offset-4">
                                Bersihkan Item
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        @empty
            <div class="glass-card rounded-[40px] p-20 text-center border-2 border-dashed border-pink-100">
                <span class="text-5xl">🛍️</span>
                <p class="text-gray-400 text-lg mt-4 font-medium italic">
                    Wah, keranjangmu masih sepi nih..
                </p>
                <a href="{{ route('user.index') }}" class="mt-6 inline-block bg-pink-400 text-white px-10 py-3 rounded-full font-bold shadow-lg shadow-pink-100 hover:bg-pink-500 transition-all">
                    Cari Tas Cantik
                </a>
            </div>
        @endforelse
    </div>

    @if(count($cart) > 0)
    <div class="glass-card rounded-[40px] p-10 mt-12 shadow-2xl shadow-pink-100/50 border border-white">
        
<form action="{{ route('checkout.proses') }}" method="POST" id="formCheckout">            @csrf
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">

                <div class="text-center md:text-left">
                    <p class="text-pink-300 uppercase text-xs font-bold tracking-[0.3em]">Total Pembayaran</p>
                    <h2 class="text-4xl font-bold text-gray-900 mt-2">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </h2>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-4 w-full md:w-auto">
                    <select name="ekspedisi" id="ekspedisi" required
                        class="w-full sm:w-48 border-2 border-pink-50 bg-white px-5 py-4 rounded-[25px] focus:outline-none focus:ring-2 focus:ring-pink-200 text-gray-700 font-bold cursor-pointer text-sm">
                        <option value="">Pilih Pengiriman</option>
                        <option value="J&T Express">📦 J&T Express</option>
                        <option value="JNE Reguler">📦 JNE Reguler</option>
                        <option value="Sicepat">📦 Sicepat</option>
                    </select>

                    <select name="metode_pembayaran" id="paymentMethod" required
                        class="w-full md:w-64 border-2 border-pink-50 bg-white px-6 py-4 rounded-[25px] focus:outline-none focus:ring-2 focus:ring-pink-200 text-gray-700 font-bold cursor-pointer text-sm">
                        <option value="">Pilih Pembayaran</option>
                        <option value="Transfer Bank">🌸 Transfer Bank</option>
                        <option value="COD">🚚 COD (Bayar di Tempat)</option>
                        <option value="E-Wallet">📱 E-Wallet</option>
                    </select>

                    <button type="button" onclick="validasiDanSubmit()"
                        class="w-full md:w-auto bg-gray-900 hover:bg-pink-400 text-white px-14 py-4 rounded-[25px] transition-all duration-300 font-bold shadow-xl shadow-gray-200 text-center">
                        checkout sekarang
                    </button>
                </div>

            </div>
        </form>
    </div>
    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function validasiDanSubmit() {
    const ekspedisi = document.getElementById('ekspedisi').value;
    const method = document.getElementById('paymentMethod').value;

    if (!ekspedisi) {
        Swal.fire({
            title: 'Oops!',
            text: 'Pilih opsi pengiriman dulu ya, Cantik! ✨',
            icon: 'warning',
            confirmButtonColor: '#ffb6b6',
            customClass: { popup: 'rounded-[30px]' }
        });
        return;
    }

    if (!method) {
        Swal.fire({
            title: 'Oops!',
            text: 'Pilih metode pembayaran dulu ya! ✨',
            icon: 'warning',
            confirmButtonColor: '#ffb6b6',
            customClass: { popup: 'rounded-[30px]' }
        });
        return;
    }

    // Eksekusi submit form jika validasi berhasil
    document.getElementById('formCheckout').submit();
}
</script>

</body>
</html>