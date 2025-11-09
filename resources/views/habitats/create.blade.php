@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <h1 class="text-2xl font-bold text-green-400">Tambah Habitat Baru</h1>

    <form action="{{ route('admin.habitats.store') }}" method="POST" class="mt-4 space-y-4">
        @csrf
        <input type="text" name="nama" placeholder="Nama Habitat" class="w-full p-2 border rounded" required>
        <input type="text" name="lokasi" placeholder="Lokasi" class="w-full p-2 border rounded">
        <textarea name="keterangan" placeholder="Keterangan" class="w-full p-2 border rounded"></textarea>

        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Simpan</button>
    </form>
</div>
@endsection
