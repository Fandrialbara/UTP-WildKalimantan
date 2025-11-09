<?php

namespace App\Http\Controllers;

use App\Models\Habitat;
use Illuminate\Http\Request;

class HabitatController extends Controller
{
    // User read-only
    public function index()
    {
        $habitats = Habitat::all();
        return view('habitats.index', compact('habitats'));
    }

    public function show(Habitat $habitat)
    {
        return view('habitats.show', compact('habitat'));
    }

    // Admin CRUD
    public function create()
    {
        return view('habitats.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'=>'required|string|max:255',
            'lokasi'=>'nullable|string|max:255',
            'keterangan'=>'nullable|string',
        ]);

        Habitat::create($data);
        return redirect()->route('admin.habitats.index')->with('success','Habitat berhasil ditambahkan!');
    }

    public function edit(Habitat $habitat)
    {
        return view('habitats.edit', compact('habitat'));
    }

    public function update(Request $request, Habitat $habitat)
    {
        $data = $request->validate([
            'nama'=>'required|string|max:255',
            'lokasi'=>'nullable|string|max:255',
            'keterangan'=>'nullable|string',
        ]);

        $habitat->update($data);
        return redirect()->route('admin.habitats.index')->with('success','Habitat berhasil diupdate!');
    }

    public function destroy(Habitat $habitat)
    {
        $habitat->delete();
        return redirect()->route('admin.habitats.index')->with('success','Habitat berhasil dihapus!');
    }
}
