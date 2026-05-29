<section class="space-y-6">
    <button type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-rose-50 hover:bg-rose-100 text-rose-600 px-5 py-2.5 rounded-[18px] text-xs font-bold uppercase tracking-wider transition">
        Hapus Akun
    </button>

    <!-- Modal Konfirmasi Hapus Akun -->
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8 bg-white rounded-[35px]">
            @csrf
            @method('delete')

            <h2 class="text-xl font-bold text-gray-800">
                Apakah kamu yakin ingin menghapus akun?
            </h2>

            <p class="mt-2 text-xs text-gray-400 leading-relaxed">
                Setelah akun kamu dihapus, seluruh data pelanggan beserta riwayat belanja kamu di TasyaAzahra Studio akan dihapus secara permanen[cite: 9]. Silakan masukkan password kamu untuk konfirmasi penutupan akun secara permanen[cite: 9].
            </p>

            <div class="mt-6">
                <label for="password" class="text-xs font-bold text-gray-600 uppercase tracking-wider block mb-2 px-1">Konfirmasi Password Anda</label>
                <input id="password" name="password" type="password" placeholder="Masukkan password akun kamu" class="w-full bg-white/60 border border-pink-100 rounded-[20px] px-4 py-3 text-sm focus:outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100 transition">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-xs" />
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-5 py-2.5 rounded-[18px] text-xs font-bold uppercase tracking-wider transition">
                    Batal
                </button>

                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-5 py-2.5 rounded-[18px] text-xs font-bold uppercase tracking-wider transition shadow-lg shadow-red-100">
                    Hapus Permanen
                </button>
            </div>
        </form>
    </x-modal>
</section>