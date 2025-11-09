@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <h1 class="text-2xl font-bold text-green-400">Edit Hewan: {{ $animal->nama }}</h1>

    <form action="{{ route('admin.animals.update', $animal) }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nama" class="block text-sm font-medium text-gray-700">Nama Hewan</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama', $animal->nama) }}" placeholder="Nama Hewan" class="w-full p-2 border rounded" required>
        </div>

        <div>
            <label for="nama_latin" class="block text-sm font-medium text-gray-700">Nama Latin</label>
            <input type="text" name="nama_latin" id="nama_latin" value="{{ old('nama_latin', $animal->nama_latin) }}" placeholder="Nama Latin" class="w-full p-2 border rounded">
        </div>

        <div>
            <label for="jenis" class="block text-sm font-medium text-gray-700">Jenis</label>
            <input type="text" name="jenis" id="jenis" value="{{ old('jenis', $animal->jenis) }}" placeholder="Jenis" class="w-full p-2 border rounded">
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" placeholder="Deskripsi" class="w-full p-2 border rounded" rows="4">{{ old('deskripsi', $animal->deskripsi) }}</textarea>
        </div>

        <div>
            <label for="habitat_id" class="block text-sm font-medium text-gray-700">Habitat</label>
            <select name="habitat_id" id="habitat_id" class="w-full p-2 border rounded">
                <option value="">Pilih Habitat</option>
                @foreach($habitats as $h)
                <option value="{{ $h->id }}" @if(old('habitat_id', $animal->habitat_id) == $h->id) selected @endif>{{ $h->nama }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="gambar" class="block text-sm font-medium text-gray-700">Gambar</label>
            <input type="file" name="gambar" id="gambar" class="w-full p-2 border rounded">
            @if($animal->gambar)
            <div class="mt-2">
                <img src="{{ asset('storage/'.$animal->gambar) }}" alt="Gambar Hewan" class="w-32 h-32 object-cover border rounded">
                <p class="text-sm text-gray-500 mt-1">Gambar saat ini</p>
            </div>
            @endif
        </div>

        <div class="flex space-x-4">
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Update</button>
            <a href="{{ route('admin.animals.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Batal</a>
        </div>
    </form>
</div>
@endsection