<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Habitat;
use Illuminate\Http\Request;

class HewanController extends Controller
{
    // Read-only untuk user
    public function index()
    {
        $hewans = Hewan::with('habitat')->get();
        return view('animals.index', compact('hewans'));
    }

    public function show(Hewan $hewan)
    {
        return view('animals.show', compact('hewan'));
    }

    // CRUD untuk admin
    public function create()
    {
        $habitats = Habitat::all();
        return view('animals.create', compact('habitats'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nama_latin' => 'nullable|string|max:255',
            'jenis' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
            'habitat_id' => 'nullable|exists:habitats,id',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('hewan', 'public');
        }

        Hewan::create($data);
        return redirect()->route('admin.animals.index')->with('success', 'Hewan berhasil ditambahkan!');
    }

    public function edit(Hewan $animal)
    {
        $habitats = Habitat::all();
        return view('animals.edit', compact('animal', 'habitats'));
    }

    public function update(Request $request, Hewan $animal)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nama_latin' => 'nullable|string|max:255',
            'jenis' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
            'habitat_id' => 'nullable|exists:habitats,id',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('hewan', 'public');
        }

        $animal->update($data);
        return redirect()->route('admin.animals.index')->with('success', 'Hewan berhasil diupdate!');
    }

    public function destroy(Hewan $animal)
    {
        $animal->delete();
        return redirect()->route('admin.animals.index')->with('success', 'Hewan berhasil dihapus!');
    }
}
