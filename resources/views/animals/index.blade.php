@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <h1 class="text-2xl font-bold text-green-400">Daftar Hewan</h1>

    @if(session('success'))
    <div class="my-2 p-2 bg-green-200 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    @if(auth()->user()->role === 'admin')
    <a href="{{ route('admin.animals.create') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 mt-4 inline-block">Tambah Hewan</a>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
        @foreach($hewans as $h)
        <div class="border p-4 rounded shadow">
            <h2 class="font-bold text-lg">{{ $h->nama }}</h2>
            <p class="text-sm text-gray-700">{{ $h->jenis }} - Habitat: {{ $h->habitat->nama ?? '-' }}</p>
            <p class="text-sm">{{ Str::limit($h->deskripsi, 50) }}</p>

            <a href="{{ route('animals.show', $h->id) }}" class="text-green-600 hover:underline">Detail</a>

            @if(auth()->user()->role === 'admin')
            <div class="mt-2 space-x-2">
                <a href="{{ route('admin.animals.edit', $h->id) }}" class="px-2 py-1 bg-yellow-500 text-white rounded">Edit</a>
                <form action="{{ route('admin.animals.destroy', $h->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded">Hapus</button>
                </form>
            </div>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endsection