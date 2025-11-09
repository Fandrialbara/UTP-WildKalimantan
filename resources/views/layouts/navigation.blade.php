<nav class="bg-gray-800 text-white p-4 flex justify-between items-center">
    <a href="{{ route('dashboard') }}" class="font-bold text-green-400 text-xl">WILD KALIMANTAN</a>

    <div class="space-x-4 flex items-center">
        @auth
        <a href="{{ route('dashboard') }}" class="hover:text-green-300">Dashboard</a>
        <a href="{{ route('animals.index') }}" class="hover:text-green-300">Hewan</a>
        <a href="{{ route('habitats.index') }}" class="hover:text-green-300">Habitat</a>



        {{-- Logout harus pakai POST --}}
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="hover:text-green-300">Logout</button>
        </form>
        @else
        <a href="{{ route('login') }}" class="hover:text-green-300">Login</a>
        <a href="{{ route('register') }}" class="hover:text-green-300">Register</a>
        @endauth
    </div>
</nav>