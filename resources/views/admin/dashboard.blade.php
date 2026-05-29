<x-app-layout>
<head>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Quicksand', sans-serif; background-color: #fff9f9; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3); }
        [x-cloak] { display: none !important; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        
        nav { display: none !important; }
        .min-h-screen { padding-top: 0 !important; }
    </style>
</head>

<div x-data="{ 
    activeTab: localStorage.getItem('activeTab') || 'dashboard',
    openModal: false, 
    editMode: false, 
    actionUrl: '', 
    formData: { id: '', nama: '', harga: '', stok: '', kategori: '', poto: '', deskripsi: '' },
    
    openAdd() {
        this.editMode = false;
        this.formData = { id: '', nama: '', harga: '', stok: '', kategori: 'Ransel', deskripsi: '', poto: '' };
        this.actionUrl = '{{ route('produk.store') }}';
        this.openModal = true;
    },

    openEdit(item) {
        this.editMode = true;
        this.formData = { ...item };
        this.actionUrl = '/produk/' + item.id;
        this.openModal = true;
    }
}" class="flex min-h-screen">

    <aside class="w-72 bg-white/80 backdrop-blur-md border-r border-pink-50 fixed h-full z-50">
        <div class="p-10 flex items-center gap-2">
            <div class="w-8 h-8 bg-pink-200 rounded-full flex items-center justify-center">
                <span class="text-white text-xs">✨</span>
            </div>
            <div class="text-xl font-bold tracking-tight text-gray-800 lowercase">
                admin<span class="text-pink-400">azahra.</span>
            </div>
        </div>
        
        <nav class="mt-4 px-6 space-y-3 !block">
            <button @click="activeTab = 'dashboard'" 
                :class="activeTab === 'dashboard' ? 'bg-pink-400 text-white shadow-lg shadow-pink-100' : 'text-gray-500 hover:bg-pink-50'" 
                class="w-full flex items-center gap-3 px-6 py-4 rounded-[25px] transition-all duration-300 text-sm font-bold text-left">
                🏠 Dashboard
            </button>
            <button @click="activeTab = 'produk'" 
                :class="activeTab === 'produk' ? 'bg-pink-400 text-white shadow-lg shadow-pink-100' : 'text-gray-500 hover:bg-pink-50'" 
                class="w-full flex items-center gap-3 px-6 py-4 rounded-[25px] transition-all duration-300 text-sm font-bold text-left">
                📦 Produk
            </button>
            <button @click="activeTab = 'kategori'" 
                :class="activeTab === 'kategori' ? 'bg-pink-400 text-white shadow-lg shadow-pink-100' : 'text-gray-500 hover:bg-pink-50'" 
                class="w-full flex items-center gap-3 px-6 py-4 rounded-[25px] transition-all duration-300 text-sm font-bold text-left">
                🏷️ Kategori
            </button>
            <button @click="activeTab = 'transaksi'" 
                :class="activeTab === 'transaksi' ? 'bg-pink-400 text-white shadow-lg shadow-pink-100' : 'text-gray-500 hover:bg-pink-50'" 
                class="w-full flex items-center gap-3 px-6 py-4 rounded-[25px] transition-all duration-300 text-sm font-bold text-left">
                💰 Transaksi
            </button>
            <button @click="activeTab = 'pelanggan'" 
                :class="activeTab === 'pelanggan' ? 'bg-pink-400 text-white shadow-lg shadow-pink-100' : 'text-gray-500 hover:bg-pink-50'" 
                class="w-full flex items-center gap-3 px-6 py-4 rounded-[25px] transition-all duration-300 text-sm font-bold text-left">
                👤 Pelanggan
            </button>
        </nav>

        <div class="absolute bottom-10 px-6 w-full">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full bg-gray-900 hover:bg-pink-500 text-white py-4 rounded-full text-xs font-bold transition-all shadow-lg shadow-gray-200 uppercase tracking-widest">
                    keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 ml-72 p-12">

        @if(session('success')) 
        
        <div class="mb-6 bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-[25px] font-bold"> 
            {{ session('success') }} 
        </div> 
        
        @endif
        
        <!-- DASHBOARD -->
        <div x-show="activeTab === 'dashboard'" x-transition x-cloak>
            <div class="mb-12">
                <h3 class="text-4xl font-bold text-gray-800 tracking-tight">halo, admin <span class="text-pink-300">✨</span></h3>
                <p class="text-gray-400 mt-2 text-sm">Berikut adalah ringkasan tokomu hari ini.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <div class="glass-card p-8 rounded-[45px] border-white shadow-sm">
                    <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center mb-6 text-xl">💰</div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Total Pendapatan</p>
                    <h4 class="text-3xl font-black text-gray-800 mt-2">Rp{{ number_format($transaksi->sum('total_biaya') ?? 0, 0, ',', '.') }}</h4>
                </div>

                <div class="glass-card p-8 rounded-[45px] border-white shadow-sm">
                    <div class="w-12 h-12 bg-pink-100 rounded-2xl flex items-center justify-center mb-6 text-xl">📦</div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Koleksi Barang</p>
                    <h4 class="text-3xl font-black text-gray-800 mt-2">{{ $produk->count() }} <span class="text-sm font-medium text-gray-400">Pcs</span></h4>
                </div>

                <div class="glass-card p-8 rounded-[45px] border-white shadow-sm">
                    <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center mb-6 text-xl">👤</div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Pelanggan Aktif</p>
                    <h4 class="text-3xl font-black text-gray-800 mt-2">{{ $pelanggan->count() }} <span class="text-sm font-medium text-gray-400">Orang</span></h4>
                </div>
            </div>

            <div class="glass-card p-10 rounded-[50px] border-white shadow-sm">
                <h4 class="font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <span class="w-2 h-2 bg-pink-400 rounded-full"></span> Pesanan Terbaru
                </h4>
                <div class="space-y-4">
                    @foreach($transaksi->take(5) as $t)
                    <div class="flex items-center justify-between p-4 bg-white/50 rounded-[25px] border border-pink-50">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-gray-900 text-white rounded-full flex items-center justify-center text-[10px] font-bold">
                                {{ strtoupper(substr($t->user->nama ?? 'U', 0, 2)) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">{{ $t->user->nama ?? '-' }}</p>
                                
                                <p class="text-[10px] text-gray-400">
                                    Membeli produk senilai 
                                    <span class="font-bold text-gray-700">Rp{{ number_format($t->total_biaya, 0, ',', '.') }}</span>
                                </p>
                                <p class="text-[10px] text-pink-400 font-medium mt-0.5">
                                    🚚 Kurir: {{ $t->kurir ?? 'Belum memilih' }} | 💳 Bayar: {{ $t->metode_bayar ?? '-' }}
                                </p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-pink-400">{{ $t->created_at->diffForHumans() }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>


    <!-- PRODUK -->
        <div x-show="activeTab === 'produk'" x-transition x-cloak>

            <div class="flex justify-between items-end mb-12">
                <div>
                    <h3 class="text-4xl font-bold text-gray-800 tracking-tight">
                        kelola koleksi <span class="text-pink-300">❤</span>
                    </h3>

                    <p class="text-gray-400 mt-2 text-sm">
                        Atur barang yang tampil di katalog.
                    </p>
                </div>

                <button @click="openAdd()"
                    class="bg-gray-900 hover:bg-pink-400 text-white px-8 py-4 rounded-[25px] text-sm font-bold transition-all">
                    + barang baru
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">

                @foreach($produk as $item)
                <div class="glass-card rounded-[35px] overflow-hidden border border-white p-5">

                    <img src="{{ $item->poto ? asset('storage/' . $item->poto) : 'https://via.placeholder.com/400' }}"
                        class="w-full h-60 object-cover rounded-[25px]">

                    <div class="mt-5">

                        <p class="text-pink-400 text-xs uppercase font-bold tracking-widest">
                            {{ $item->kategori }}
                        </p>

                        <h3 class="font-bold text-lg text-gray-800 mt-1">
                            {{ $item->nama }}
                        </h3>

                        <p class="text-gray-400 text-sm mt-2 line-clamp-2">
                            {{ $item->deskripsi }}
                        </p>

                        <div class="flex justify-between items-center mt-5">
                            <h4 class="font-black text-2xl text-gray-800">
                                Rp{{ number_format($item->harga,0,',','.') }}
                            </h4>

                            <span class="text-xs text-gray-400">
                                Stok {{ $item->stok }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mt-6">

                            <button
                                @click='openEdit(@json($item))'
                                class="bg-pink-100 text-pink-500 py-3 rounded-full text-xs font-bold hover:bg-pink-400 hover:text-white transition-all">
                                EDIT
                            </button>

                            <form action="{{ route('produk.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="button"
                                    onclick="confirmDelete(this)"
                                    class="w-full bg-gray-100 text-gray-500 py-3 rounded-full text-xs font-bold hover:bg-red-400 hover:text-white transition-all">
                                    HAPUS
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>

        <!-- KATEGORI -->
           <div x-show="activeTab === 'kategori'" x-transition x-cloak>

    <div class="flex justify-between items-end mb-10">

        <div>
            <h3 class="text-4xl font-bold text-gray-800 tracking-tight">
                kategori produk 🏷️
            </h3>

            <p class="text-gray-400 mt-2 text-sm">
                Kelola kategori produk toko.
            </p>
        </div>

        <form action="{{ route('kategori.store') }}" method="POST" class="flex gap-3">
            @csrf

            <input type="text"
                name="nama"
                placeholder="Kategori baru..."
                class="px-5 py-3 rounded-full border border-pink-100 text-sm outline-none">

            <button class="bg-pink-400 text-white px-6 py-3 rounded-full text-sm font-bold">
                Tambah
            </button>
        </form>

    </div>

    <div class="glass-card rounded-[40px] overflow-hidden border border-white">

        <table class="w-full">

            <thead class="bg-pink-50/50">

                <tr>
                    <th class="p-5 text-left text-pink-400 text-xs uppercase">Kategori</th>
                    <th class="p-5 text-center text-pink-400 text-xs uppercase">Jumlah Produk</th>
                    <th class="p-5 text-center text-pink-400 text-xs uppercase">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @foreach($kategori as $k)
                <tr class="border-t border-pink-50">

                    <td class="p-5 font-bold text-gray-700">
                        {{ $k->nama }}
                    </td>

                    <td class="p-5 text-center text-pink-400 font-bold">
                        {{ $k->produk_count }}
                    </td>

                    <td class="p-5 text-center">

                        <form action="{{ route('kategori.destroy', $k->id) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button class="bg-red-400 text-white px-4 py-2 rounded-full text-xs font-bold">
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>
                @endforeach

            </tbody>

        </table>

    </div>

</div>

    <!-- TRANSAKSI -->
        <div x-show="activeTab === 'transaksi'" x-transition x-cloak>

            <div class="mb-10">
                <h3 class="text-4xl font-bold text-gray-800 tracking-tight">
                    pesanan masuk <span class="text-pink-300">💰</span>
                </h3>

                <p class="text-gray-400 mt-2 text-sm">
                    Kelola transaksi pelanggan.
                </p>
            </div>

            <div class="glass-card rounded-[40px] overflow-hidden border border-white">

                <table class="w-full text-left">

                    <thead class="bg-pink-50/50">
                        <tr>
                            <th class="p-6 text-xs text-pink-400 uppercase">No</th>
                            <th class="p-6 text-xs text-pink-400 uppercase">Order</th>
                            <th class="p-6 text-xs text-pink-400 uppercase">Pelanggan</th>
                            <th class="p-6 text-xs text-pink-400 uppercase">Total</th>
                            <th class="p-6 text-xs text-pink-400 uppercase text-center">Invoice</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-pink-50">

                        @foreach($transaksi as $key => $t)
                        <tr class="hover:bg-pink-50/20">

                            <td class="p-6 text-sm text-gray-400">
                                {{ $key + 1 }}
                            </td>

                            <td class="p-6 font-bold text-gray-700">
                                #{{ $t->id }}
                            </td>

                            <td class="p-6 text-gray-700">
                                {{ $t->user->nama ?? '-' }}
                            </td>

                            <td class="p-6 font-bold text-gray-800">
                                Rp{{ number_format($t->total_biaya,0,',','.') }}
                            </td>

                            <td class="p-6 text-center">

                                <a href="/invoice/{{ $t->id }}"
                                    target="_blank"
                                    class="bg-gray-900 hover:bg-pink-400 text-white px-5 py-2 rounded-full text-xs font-bold transition-all">
                                    CETAK
                                </a>

                            </td>

                        </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>
        </div>


        <!-- PELANGGAN -->
        <div x-show="activeTab === 'pelanggan'" x-transition x-cloak>
    <div class="mb-10">
        <h3 class="text-4xl font-bold text-gray-800 tracking-tight">
            daftar pelanggan <span class="text-pink-300">👤</span>
        </h3>

        <p class="text-gray-400 mt-2 text-sm">
            Data pengguna terdaftar di TasyaAzahra.
        </p>
    </div>

    <div class="glass-card rounded-[40px] overflow-hidden border border-white">
        <table class="w-full text-left border-collapse">

            <thead class="bg-pink-50/50">
                <tr>
                    <th class="p-6 text-[10px] font-bold uppercase tracking-widest text-pink-400">
                        ID
                    </th>

                    <th class="p-6 text-[10px] font-bold uppercase tracking-widest text-pink-400">
                        Nama
                    </th>

                    <th class="p-6 text-[10px] font-bold uppercase tracking-widest text-pink-400">
                        Email
                    </th>

                    <th class="p-6 text-[10px] font-bold uppercase tracking-widest text-pink-400 text-center">
                        Total Pesanan
                    </th>

                    <th class="p-6 text-[10px] font-bold uppercase tracking-widest text-pink-400 text-center">
                        Total Belanja
                    </th>

                    <th class="p-6 text-[10px] font-bold uppercase tracking-widest text-pink-400 text-center">
                        Bergabung
                    </th>

                    <th class="p-6 text-[10px] font-bold uppercase tracking-widest text-pink-400 text-center">
                        Aksi
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-pink-50">
                @foreach($pelanggan as $user)
                <tr class="hover:bg-pink-50/20 transition-all">

                    <td class="p-6 text-sm text-gray-400">
                        #{{ $user->id }}
                    </td>

                    <td class="p-6 text-sm font-bold text-gray-700">
                        {{ $user->nama ?? $user->name }}
                    </td>

                    <td class="p-6 text-sm text-gray-500">
                        {{ $user->email }}
                    </td>

                    <td class="p-6 text-center text-sm font-bold text-pink-400">
                        {{ $user->transaksi->count() }}
                    </td>

                    <td class="p-6 text-center text-sm font-bold text-gray-800">
                        Rp{{ number_format($user->transaksi->sum('total_biaya'),0,',','.') }}
                    </td>

                    <td class="p-6 text-center text-xs text-gray-400">
                        {{ $user->created_at->format('d M Y') }}
                    </td>

                    <td class="p-6 text-center">
                        <form action="{{ route('admin.reset.password', $user->id) }}" method="POST" onsubmit="return confirmReset(event, this)">
                            @csrf
                            <button type="submit"
                                class="bg-pink-400 hover:bg-pink-500 text-white px-5 py-2 rounded-full text-[10px] font-bold transition-all">
                                RESET PASSWORD
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>
    </main>

    <div x-show="openModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-md p-4" x-cloak x-transition>
        <div class="bg-white p-10 w-full max-w-xl shadow-2xl rounded-[45px] border border-pink-50 max-h-[90vh] overflow-y-auto" @click.away="openModal = false">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800" x-text="editMode ? 'edit koleksi' : 'koleksi baru'"></h2>
                <button @click="openModal = false" class="bg-gray-50 w-10 h-10 rounded-full flex items-center justify-center text-gray-400 hover:text-pink-400 transition">✕</button>
            </div>
            
            <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>

                <div>
                    <label class="text-[10px] font-bold uppercase tracking-widest text-pink-300 ml-2">nama produk</label>
                    <input type="text" name="nama" x-model="formData.nama" required class="w-full border-pink-50 bg-pink-50/30 focus:bg-white focus:ring-2 focus:ring-pink-200 rounded-[22px] p-4 text-sm outline-none">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-bold uppercase tracking-widest text-pink-300 ml-2">harga (rp)</label>
                        <input type="number" name="harga" x-model="formData.harga" required class="w-full border-pink-50 bg-pink-50/30 focus:bg-white focus:ring-2 focus:ring-pink-200 rounded-[22px] p-4 text-sm outline-none">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold uppercase tracking-widest text-pink-300 ml-2">stok</label>
                        <input type="number" name="stok" x-model="formData.stok" required class="w-full border-pink-50 bg-pink-50/30 focus:bg-white focus:ring-2 focus:ring-pink-200 rounded-[22px] p-4 text-sm outline-none">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="text-xs font-bold uppercase tracking-widest text-pink-300 ml-2">Kategori Produk</label>
                    <select 
                        name="kategori" 
                        x-model="formData.kategori" 
                        class="block w-full border-0 border-b-2 border-pink-100 bg-transparent py-3 px-2 text-gray-800 text-sm focus:ring-0 focus:border-pink-400 font-medium transition-all mt-1"
                        required>
                        <option value="" disabled selected class="text-gray-400">-- Pilih Kategori --</option>
                        
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->nama }}">{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-[10px] font-bold uppercase tracking-widest text-pink-300 ml-2">deskripsi</label>
                    <textarea name="deskripsi" x-model="formData.deskripsi" rows="3" class="w-full border-pink-50 bg-pink-50/30 focus:bg-white focus:ring-2 focus:ring-pink-200 rounded-[22px] p-4 text-sm outline-none" placeholder="Contoh: Tas cantik dengan bahan premium..."></textarea>
                </div>

                <div>
                    <label class="text-[10px] font-bold uppercase tracking-widest text-pink-300 ml-2">foto produk</label>
                    <input type="file" name="poto" class="block w-full text-xs text-gray-400 file:mr-4 file:py-2.5 file:px-6 file:rounded-full file:border-0 file:bg-pink-100 file:text-pink-500 hover:file:bg-pink-200 cursor-pointer mt-2">
                </div>

                <div class="flex gap-4 pt-6">
                    <button type="button" @click="openModal=false" class="flex-1 bg-gray-50 py-4 rounded-full font-bold text-xs text-gray-400 uppercase tracking-widest">batal</button>
                    <button type="submit" class="flex-1 bg-gray-900 text-white py-4 rounded-full font-bold text-xs uppercase tracking-widest hover:bg-pink-400 transition-all">simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(el) {
        Swal.fire({
            title: 'Hapus barang?',
            text: "Koleksi ini akan hilang dari katalog.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ffb6b6',
            cancelButtonColor: '#f1f5f9',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-[3rem] font-quicksand' }
        }).then(res => { if(res.isConfirmed) el.closest('form').submit(); })
    }

    function confirmReset(event, form) {
        event.preventDefault();
        Swal.fire({
            title: 'Reset Password?',
            text: "Password pelanggan ini akan diubah total menjadi '12345678'",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ffb6b6',
            cancelButtonColor: '#f1f5f9',
            confirmButtonText: 'Ya, Reset!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-[3rem] font-quicksand' }
        }).then((res) => { if(res.isConfirmed) form.submit(); })
    }
</script>

</x-app-layout>