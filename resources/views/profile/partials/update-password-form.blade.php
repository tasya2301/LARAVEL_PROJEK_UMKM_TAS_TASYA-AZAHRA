<section>
    <h3 class="text-pink-400 text-xs font-bold uppercase tracking-widest mb-6">🔑 ganti password</h3>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <label class="text-xs font-bold text-gray-600 uppercase tracking-wider block mb-2 px-1">sandi sekarang</label>
            <input type="password" name="current_password" class="w-full bg-white/60 border border-pink-100 rounded-[20px] px-4 py-3 text-sm focus:outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100 transition">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1 text-xs" />
        </div>

        <div>
            <label class="text-xs font-bold text-gray-600 uppercase tracking-wider block mb-2 px-1">sandi baru</label>
            <input type="password" name="password" class="w-full bg-white/60 border border-pink-100 rounded-[20px] px-4 py-3 text-sm focus:outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100 transition">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1 text-xs" />
        </div>

        <div>
            <label class="text-xs font-bold text-gray-600 uppercase tracking-wider block mb-2 px-1">konfirmasi sandi</label>
            <input type="password" name="password_confirmation" class="w-full bg-white/60 border border-pink-100 rounded-[20px] px-4 py-3 text-sm focus:outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100 transition">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1 text-xs" />
        </div>

        <div class="pt-2 flex items-center gap-4">
            <button type="submit" class="w-full bg-gray-900 hover:bg-pink-400 text-white py-3 rounded-[20px] text-xs font-bold uppercase tracking-wider transition-all duration-300 shadow-md">
                perbarui sandi
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-xs text-emerald-500 font-semibold whitespace-nowrap">
                    🔒 Sandi diperbarui!
                </p>
            @endif
        </div>
    </form>
</section>