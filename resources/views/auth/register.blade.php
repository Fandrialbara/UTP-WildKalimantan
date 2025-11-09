<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 border border-gray-200">
            
            <!-- Judul -->
            <h2 class="text-3xl font-bold text-center mb-6 text-green-600">
                🌿 Sistem Hewan Endemik Kalimantan
            </h2>
            <h3 class="text-xl font-semibold mb-4 text-center text-gray-600">
                Buat Akun Baru
            </h3>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Nama Lengkap')" class="text-gray-700" />
                    <x-text-input id="name"
                                  class="block mt-1 w-full text-gray-800 border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"
                                  type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500" />
                </div>

                <!-- Email -->
                <div class="mt-4">
                    <x-input-label for="email" :value="__('Email')" class="text-gray-700" />
                    <x-text-input id="email"
                                  class="block mt-1 w-full text-gray-800 border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"
                                  type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-gray-700" />
                    <x-text-input id="password"
                                  class="block mt-1 w-full text-gray-800 border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"
                                  type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-gray-700" />
                    <x-text-input id="password_confirmation"
                                  class="block mt-1 w-full text-gray-800 border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"
                                  type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500" />
                </div>

                <!-- Tombol & Link -->
                <div class="flex items-center justify-between mt-6">
                    <a class="text-sm text-green-600 hover:text-green-700 transition" href="{{ route('login') }}">
                        {{ __('Sudah punya akun?') }}
                    </a>

                    <x-primary-button class="ms-3 bg-green-600 hover:bg-green-700 text-white rounded-md px-4 py-2 shadow-md transition duration-200">
                        {{ __('Daftar') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
