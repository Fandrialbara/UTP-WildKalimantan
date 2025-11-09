@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold text-green-400 mb-4">{{ isset($hewan) ? 'Edit' : 'Tambah' }} Hewan</h2>

<form action="{{ isset($hewan) ? route('admin.animals.update', $hewan->id) : route('admin.animals.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
    @csrf
    @if(isset($hewan))
        @method('PUT')
    @endif

    <div class="mb-4">
        <label class="block mb-1">Nama</label>
        <input type="text" name="name" class="w-full border p-2 rounded" value="{{ old('name', $hewan->name ?? '') }}">
        @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1">Nama Ilmiah</label>
        <input type="text" name="scientific_name" class="w-full border p-2 rounded" value="{{ old('scientific_name', $hewan->scientific_name ?? '') }}">
        @error('scientific_name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1">Deskripsi</label>
        <textarea name="description" class="w-full border p-2 rounded">{{ old('description', $hewan->description ?? '') }}</textarea>
        @error('description') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1">Gambar</label>
        <input type="file" name="image">
        @error('image') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>

    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Simpan</button>
</form>
@endsection
