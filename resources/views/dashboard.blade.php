@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-12 text-center">
    <h1 class="text-3xl font-bold text-green-400">Selamat Datang, {{ auth()->user()->name }}</h1>
    <p class="mt-2 text-gray-700">
        @if(auth()->user()->role === 'admin')
        Anda login sebagai Admin
        @else
        Anda login sebagai User
        @endif
    </p>

    @if(auth()->user()->role === 'admin')
    <div class="mt-6 space-x-4">
        <a href="{{ route('admin.animals.index') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Kelola Hewan</a>
        <a href="{{ route('admin.habitats.index') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Kelola Habitat</a>
    </div>
    @endif

    @if(auth()->user()->role === 'user')
    <div class="mt-6 space-x-4">
        <a href="{{ route('animals.index') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Lihat Hewan</a>
        <a href="{{ route('habitats.index') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Lihat Habitat</a>
    </div>
    @endif
</div>
@endsection