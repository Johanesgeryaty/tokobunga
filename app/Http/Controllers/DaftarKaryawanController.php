<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DaftarKaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::orderBy('created_at', 'desc')->get();
        return view('backend.v_karyawan.daftar_karyawan', [
            'judul' => 'Daftar Karyawan',
            'index' => $user,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.v_karyawan.create', [
            'judul' => 'Daftar Karyawan',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // VALIDASI
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|min:6',
            'role' => 'required|in:0,1',
            'status' => 'required|in:0,1',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // UPLOAD FOTO (JIKA ADA)
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('karyawan', 'public');
        }

        // SIMPAN KE DATABASE
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status,
            'photo' => $photoPath,
        ]);

        return redirect()->route('admin.daftarkaryawan')->with('success', 'Karyawan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $karyawan = User::findOrFail($id);
        return view('backend.v_karyawan.edit', compact('karyawan'), [
            'judul' => 'Edit Karyawan',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $karyawan = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|unique:users,username,' . $id,
            'password' => 'nullable|min:6',
            'role' => 'required|in:0,1',
            'status' => 'required|in:0,1',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // FOTO BARU
        if ($request->hasFile('photo')) {
            // hapus foto lama
            if ($karyawan->photo && Storage::disk('public')->exists($karyawan->photo)) {
                Storage::disk('public')->delete($karyawan->photo);
            }

            $karyawan->photo = $request->file('photo')->store('karyawan', 'public');
        }

        // PASSWORD OPSIONAL
        if ($request->filled('password')) {
            $karyawan->password = Hash::make($request->password);
        }

        // UPDATE DATA
        $karyawan->update([
            'name' => $request->name,
            'username' => $request->username,
            'role' => $request->role,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.daftarkaryawan')->with('success', 'Data karyawan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $karyawan = User::findOrFail($id);

        // HAPUS FOTO JIKA ADA
        if ($karyawan->photo && Storage::disk('public')->exists($karyawan->photo)) {
            Storage::disk('public')->delete($karyawan->photo);
        }

        // HAPUS DATA
        $karyawan->delete();

        return redirect()->route('admin.daftarkaryawan')->with('success', 'Karyawan berhasil dihapus');
    }
}
