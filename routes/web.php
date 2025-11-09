<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\HabitatController;

require __DIR__ . '/auth.php';

// Root route redirects to login if not authenticated, or dashboard if authenticated
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    } else {
        return redirect()->route('login');
    }
});

// Dashboard
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return view('dashboard');
    } else {
        $hewans = \App\Models\Hewan::with('habitat')->get();
        return view('home', compact('hewans'));
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// User routes (read-only)
Route::middleware(['auth'])->group(function () {
    Route::get('/animals', [HewanController::class, 'index'])->name('animals.index');
    Route::get('/animals/{hewan}', [HewanController::class, 'show'])->name('animals.show');

    Route::get('/habitats', [HabitatController::class, 'index'])->name('habitats.index');
    Route::get('/habitats/{habitat}', [HabitatController::class, 'show'])->name('habitats.show');
});

// Admin routes (CRUD)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::resource('animals', HewanController::class)->names([
        'index' => 'admin.animals.index',
        'create' => 'admin.animals.create',
        'store' => 'admin.animals.store',
        'edit' => 'admin.animals.edit',
        'update' => 'admin.animals.update',
        'destroy' => 'admin.animals.destroy'
    ])->except(['show']);

    Route::resource('habitats', HabitatController::class)->names([
        'index' => 'admin.habitats.index',
        'create' => 'admin.habitats.create',
        'store' => 'admin.habitats.store',
        'edit' => 'admin.habitats.edit',
        'update' => 'admin.habitats.update',
        'destroy' => 'admin.habitats.destroy'
    ])->except(['show']);
});
