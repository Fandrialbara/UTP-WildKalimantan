@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-16 px-4">
    <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-xl overflow-hidden transform transition duration-300 hover:scale-105">
        <div class="p-8 space-y-6">
            <h1 class="text-3xl md:text-4xl font-extrabold text-green-500">{{ $habitat->nama }}</h1>
            
            @if($habitat->lokasi)
            <p class="text-gray-600 text-lg"><span class="font-semibold">Lokasi:</span> {{ $habitat->lokasi }}</p>
            @endif

            @if($habitat->keterangan)
            <div class="bg-gray-50 p-6 rounded-xl shadow-inner">
                <h3 class="font-semibold text-gray-700 mb-2">Keterangan:</h3>
                <p class="text-gray-600">{{ $habitat->keterangan }}</p>
            </div>
            @endif

            <a href="{{ route('habitats.index') }}" class="inline-block mt-4 px-6 py-3 bg-green-600 text-white rounded-xl font-medium shadow-md transition hover:bg-green-700 hover:shadow-lg">
                Kembali ke Daftar Habitat
            </a>
        </div>
    </div>
</div>
@endsection
