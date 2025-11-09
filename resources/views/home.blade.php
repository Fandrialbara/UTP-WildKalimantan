@extends('layouts.app')

@section('content')
<div class="relative py-20 overflow-hidden">
    <!-- Background gambar -->
    <div class="absolute inset-0">
        <img src="{{ asset('images/homepage.jpg') }}" alt="Hewan Kalimantan" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40"></div> <!-- overlay hitam transparan -->
    </div>

    <!-- Konten teks -->
    <div class="container mx-auto text-center relative z-10 text-white">
        <h1 class="text-5xl font-extrabold leading-tight mb-4">Learn, Explore, Value</h1>
        <p class="text-xl text-green-200">the magnificent diversity of the animal kingdom</p>
    </div>

    <!-- Elemen dekoratif -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-yellow-400 rounded-full opacity-20 blur-3xl transform translate-x-24 -translate-y-12"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-green-700 rounded-full opacity-30 blur-2xl transform -translate-x-16 translate-y-16"></div>
</div>

<div class="container mx-auto mt-16 mb-20">
    <h1 class="text-4xl font-extrabold text-green-600 text-center mb-12 uppercase tracking-wide">Daftar Hewan Kalimantan</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
        @foreach($hewans as $hewan)
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
            @if($hewan->gambar)
            <div class="relative">
                <img src="{{ asset('storage/' . $hewan->gambar) }}" alt="{{ $hewan->nama }}" class="w-full h-64 object-cover">
                <div class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-black/60 to-transparent p-4">
                    <h3 class="text-2xl font-bold text-white drop-shadow">{{ $hewan->nama }}</h3>
                </div>
            </div>
            @else
            <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
                <span class="text-gray-400 text-lg font-medium">No Image</span>
            </div>
            @endif

            <div class="p-6 space-y-2">
                @if($hewan->nama_latin)
                <p class="text-sm text-gray-500 italic">{{ $hewan->nama_latin }}</p>
                @endif
                <p class="text-gray-700 mt-2"><span class="font-semibold">Jenis:</span> {{ $hewan->jenis }}</p>
                <p class="text-green-600 font-medium"><span class="font-semibold">Habitat:</span> {{ $hewan->habitat->nama ?? 'Tidak diketahui' }}</p>

                <a href="{{ route('animals.show', $hewan->id) }}" class="mt-4 inline-block w-full text-center px-4 py-2 bg-green-600 text-white rounded-xl font-medium transition hover:bg-green-700 hover:shadow-md">Lihat Detail</a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
