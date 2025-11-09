@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <h1 class="text-2xl font-bold text-green-400">Edit Habitat: {{ $habitat->nama }}</h1>

    <form action="{{ route('admin.habitats.update', $habitat->id) }}" method="POST" class="mt-4 space-y-4">
        @csrf
        @method('PUT')

        <input type="text" name="nama" value="{{ $habitat->nama }}" placeholder="Nama Habitat" class="w-full p-2 border rounded" required>
        <input type="text" name="lokasi" value="{{ $habitat->lokasi }}" placeholder="Lokasi" class="w-full p-2 border rounded">
        <textarea name="keterangan" class="w-full p-2 border rounded">{{ $habitat->keterangan }}</textarea>

        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Update</button>
    </form>
</div>
@endsection
