<section>
    <h3 class="text-pink-400 text-xs font-bold uppercase tracking-widest mb-6">🌸 ubah data akun</h3>
    
    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <label class="text-xs font-bold text-gray-600 uppercase tracking-wider block mb-2 px-1">Ganti Foto Profil (Galeri)</label>
            <input type="file" name="foto" accept="image/*" class="w-full bg-white/60 border border-pink-100 rounded-[20px] px-4 py-2.5 text-sm file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-pink-100 file:text-pink-500 hover:file:bg-pink-200 focus:outline-none transition">
            <p class="text-[11px] text-gray-400 mt-1 px-1">*Pilih file gambar dengan format JPG, JPEG, atau PNG</p>
            <x-input-error class="mt-1 text-xs" :messages="$errors->get('foto')" />
        </div>

        <div>
            <label class="text-xs font-bold text-gray-600 uppercase tracking-wider block mb-2 px-1">nama lengkap</label>
            <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required class="w-full bg-white/60 border border-pink-100 rounded-[20px] px-4 py-3 text-sm focus:outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100 transition">
            <x-input-error class="mt-1 text-xs" :messages="$errors->get('nama')" />
        </div>

        <div>
            <label class="text-xs font-bold text-gray-600 uppercase tracking-wider block mb-2 px-1">alamat email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-white/60 border border-pink-100 rounded-[20px] px-4 py-3 text-sm focus:outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100 transition">
            <x-input-error class="mt-1 text-xs" :messages="$errors->get('email')" />
        </div>

        <div class="pt-2 flex items-center gap-4">
            <button type="submit" class="bg-gray-900 hover:bg-pink-400 text-white px-6 py-3 rounded-[20px] text-xs font-bold uppercase tracking-wider transition-all duration-300 shadow-md">
                simpan perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-xs text-emerald-500 font-semibold">
                    ✨ Berhasil disimpan!
                </p>
            @endif
        </div>
    </form>
</section>