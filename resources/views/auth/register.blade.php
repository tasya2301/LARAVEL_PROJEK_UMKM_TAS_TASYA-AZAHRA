<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- 1. Nama Lengkap (Sesuai kolom 'nama' di DB) -->
        <div>
            <x-input-label for="nama" :value="__('Nama Lengkap')" />
            <x-text-input id="nama" class="block mt-1 w-full" type="text" name="nama" :value="old('nama')" required autofocus />
            <x-input-error :messages="$errors->get('nama')" class="mt-2" />
        </div>

        <!-- 2. Username (Sesuai kolom 'username' di DB) -->
        <div class="mt-4">
            <x-input-label for="username" :value="__('Username')" />
            <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')" required />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- 3. Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- 4. No HP (Sesuai kolom 'hp' di DB) -->
        <div class="mt-4">
            <x-input-label for="hp" :value="__('Nomor Handphone')" />
            <x-text-input id="hp" class="block mt-1 w-full" type="text" name="hp" :value="old('hp')" required />
            <x-input-error :messages="$errors->get('hp')" class="mt-2" />
        </div>

        <!-- 5. Alamat (Sesuai kolom 'alamat' di DB) -->
        <div class="mt-4">
            <x-input-label for="alamat" :value="__('Alamat Lengkap')" />
            <textarea id="alamat" name="alamat" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('alamat') }}</textarea>
            <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
        </div>

        <!-- 6. Role (Sesuai kolom 'role' di DB) -->
        <div class="mt-4">
            <x-input-label for="role" :value="__('Daftar Sebagai')" />
            <select name="role" id="role" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                <option value="pelanggan">Pelanggan (Ingin Belanja)</option>
                <option value="admin">Admin (Kelola Toko)</option>
            </select>
        </div>

        <!-- 7. Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- 8. Konfirmasi Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                {{ __('Sudah punya akun?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Daftar') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>