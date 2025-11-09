@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-16 px-4">
    <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-xl overflow-hidden transform transition duration-300 hover:scale-105">
        @if($hewan->gambar)
        <div class="overflow-hidden">
            <img src="{{ asset('storage/' . $hewan->gambar) }}" alt="{{ $hewan->nama }}" class="w-full h-72 object-cover transition-transform duration-500 hover:scale-110">
        </div>
        @endif

        <div class="p-8 space-y-6">
            <h1 class="text-4xl font-extrabold text-gray-800 mb-2">{{ $hewan->nama }}</h1>

            @if($hewan->nama_latin)
            <p class="text-lg text-gray-500 italic">{{ $hewan->nama_latin }}</p>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 p-6 rounded-xl shadow-inner">
                <div>
                    <h3 class="font-semibold text-gray-700 mb-1">Jenis:</h3>
                    <p class="text-gray-600">{{ $hewan->jenis }}</p>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-700 mb-1">Habitat:</h3>
                    <p class="text-green-600 font-medium">{{ $hewan->habitat->nama ?? 'Tidak diketahui' }}</p>
                </div>
            </div>

            @if($hewan->deskripsi)
            <div class="bg-gray-50 p-6 rounded-xl shadow-inner">
                <h3 class="font-semibold text-gray-700 mb-2">Deskripsi:</h3>
                <p class="text-gray-600">{{ $hewan->deskripsi }}</p>
            </div>
            @endif

            <a href="{{ route('animals.index') }}" class="inline-block mt-4 px-6 py-3 bg-green-600 text-white rounded-xl font-medium shadow-md transition hover:bg-green-700 hover:shadow-lg">Kembali ke Daftar Hewan</a>
        </div>
    </div>
</div>
@endsection
