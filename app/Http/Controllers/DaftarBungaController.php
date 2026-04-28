<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Flower;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DaftarBungaController extends Controller
{
    public function index()
    {
        $flowers = Flower::latest()->get();
        return view('backend.v_bunga.daftar_bunga', compact('flowers'), [
            'judul' => 'Daftar Bunga',
        ]);
    }

    public function create()
    {
        return view('backend.v_bunga.create', [
            'judul' => 'Tambah Bunga',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoName = null;
        if ($request->hasFile('photo')) {
            $photoName = time() . '.' . $request->photo->extension();
            $request->photo->storeAs('flowers', $photoName, 'public');
        }

        Flower::create([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'photo' => $photoName,
        ]);

        return redirect()->route('daftarbunga.index')->with('success', 'Bunga berhasil ditambahkan');
    }

    public function edit(Flower $flower)
    {
        return view('backend.v_bunga.edit', compact('flower'), [
            'judul' => 'Edit',
        ]);
    }

    public function update(Request $request, Flower $flower)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoName = $flower->photo;

        if ($request->hasFile('photo')) {
            if ($flower->photo) {
                Storage::disk('public')->delete('flowers/' . $flower->photo);
            }

            $photoName = time() . '.' . $request->photo->extension();
            $request->photo->storeAs('flowers', $photoName, 'public');
        }

        $flower->update([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'photo' => $photoName,
        ]);

        return redirect()->route('daftarbunga.index')->with('success', 'Bunga berhasil diperbarui');
    }

    public function destroy(Flower $flower)
    {
        if ($flower->photo) {
            Storage::disk('public')->delete('flowers/' . $flower->photo);
        }

        $flower->delete();

        return redirect()->route('daftarbunga.index')->with('success', 'Bunga berhasil dihapus');
    }
}
