<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - UMKM TAS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50/20 antialiased min-h-screen">
    @include('layouts.navbar')

    <div class="max-w-xl mx-auto px-4 py-16">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-black text-gray-900">Hubungi Kami</h1>
            <p class="text-sm text-gray-500 mt-2">Ada pertanyaan seputar produk atau pesanan grosir kustom? Jangan ragu hubungi admin kami!</p>
        </div>

        <div class="bg-white p-8 rounded-2xl border border-pink-100 shadow-sm space-y-6">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-pink-100 flex items-center justify-center text-pink-500 font-bold">📍</div>
                <div>
                    <h4 class="font-bold text-gray-900 text-sm">Alamat Galeri</h4>
                    <p class="text-xs text-gray-500">Jl. Premium Bags No. 23, Jawa Barat, Indonesia</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-pink-100 flex items-center justify-center text-pink-500 font-bold">💬</div>
                <div>
                    <h4 class="font-bold text-gray-900 text-sm">WhatsApp Chat</h4>
                    <p class="text-xs text-gray-500">+62 812-3456-7890 (Fast Response)</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-pink-100 flex items-center justify-center text-pink-500 font-bold">✉️</div>
                <div>
                    <h4 class="font-bold text-gray-900 text-sm">Email Layanan</h4>
                    <p class="text-xs text-gray-500">support@umkmtas.com</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>