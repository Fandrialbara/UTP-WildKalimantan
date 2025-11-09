<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="w-full max-w-5xl bg-gray-200 rounded-2xl shadow-2xl flex flex-col md:flex-row overflow-hidden">

            <!-- Gambar Kiri -->
            <div class="hidden md:flex md:w-1/2 items-center justify-center bg-gray-300">
                <img src="{{ asset('images\pagelogin.jpg') }}"
                    class="object-cover w-full h-full rounded-l-2xl">

            </div>

            <!-- Form Kanan -->
            <div class="w-full md:w-1/2 p-10 flex flex-col justify-center bg-white">
                <div class="text-center mb-6">
                    <h1 class="text-4xl font-bold text-green-600 mb-2">WILD KALIMANTAN</h1>
                    <p class="text-gray-500 text-sm">Masuk untuk melanjutkan</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mt-4">
                        <x-input-label for="email" :value="__('Email')" class="text-gray-700" />
                        <x-text-input id="email"
                            class="block mt-1 w-full text-gray-800 border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"
                            type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
                    </div>

                    <!-- Password -->
                    <div class="mt-4">
                        <x-input-label for="password" :value="__('Password')" class="text-gray-700" />
                        <x-text-input id="password"
                            class="block mt-1 w-full text-gray-800 border-gray-300 rounded-md focus:border-green-500 focus:ring-green-500"
                            type="password" name="password" required autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
                    </div>

                    <!-- Remember + Lupa Password -->
                    <div class="flex justify-between items-center mt-4">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox"
                                class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500"
                                name="remember">
                            <span class="ms-2 text-sm text-gray-600">{{ __('Ingat Saya') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-green-600 hover:text-green-700">
                            {{ __('Lupa Password?') }}
                        </a>
                        @endif
                    </div>

                    <!-- Tombol Masuk -->
                    <div class="mt-6 flex justify-end">
                        <x-primary-button class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-md shadow-md transition duration-200">
                            {{ __('Masuk') }}
                        </x-primary-button>
                    </div>
                </form>

                <!-- Link Daftar -->
                <p class="text-center text-gray-600 text-sm mt-6">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-green-600 hover:text-green-700 font-semibold">Daftar Sekarang</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>