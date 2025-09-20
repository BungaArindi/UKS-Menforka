<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ObatController extends Controller
{
    /**
     * Menampilkan daftar semua obat.
     */
    public function index()
    {
        $obats = Obat::all(); 
        return view('obats.index', compact('obats'));
    }

    /**
     * Menampilkan form untuk membuat obat baru.
     */
    public function create()
    {
        return view('obats.create');
    }

    /**
     * Menyimpan obat baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi data
        $validatedData = $request->validate([
            'code'          => 'required|string|unique:obats,code|max:50',
            'name'          => 'required|string|max:100',
            'category'      => 'nullable|string|max:50',
            'unit'          => 'nullable|string|max:20',
            'stock_current' => 'nullable|integer|min:0',
            'exp_date'      => 'nullable|date',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048'
        ]);

        // Upload gambar kalau ada
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imageName = time() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('images/obat'), $imageName);
            $validatedData['image'] = 'images/obat/' . $imageName;
        }

        Obat::create($validatedData);

        return redirect()->route('obats.index')
                        ->with('success', 'Data obat berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail obat.
     */
    public function show(Obat $obat)
    {
        return view('obats.show', compact('obat'));
    }

    /**
     * Menampilkan form untuk mengedit obat.
     */
    public function edit(Obat $obat)
    {
        return view('obats.edit', compact('obat'));
    }

    /**
     * Memperbarui data obat di database.
     */
    public function update(Request $request, Obat $obat)
    {
        // Validasi data
        $validatedData = $request->validate([
            'code'          => 'required|string|unique:obats,code,' . $obat->id . '|max:50',
            'name'          => 'required|string|max:100',
            'category'      => 'nullable|string|max:50',
            'unit'          => 'nullable|string|max:20',
            'stock_current' => 'nullable|integer|min:0',
            'exp_date'      => 'nullable|date',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048'
        ]);

        // Upload gambar baru jika ada
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // hapus gambar lama
            if ($obat->image && File::exists(public_path($obat->image))) {
                File::delete(public_path($obat->image));
            }

            $imageName = time() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('images/obat'), $imageName);
            $validatedData['image'] = 'images/obat/' . $imageName;
        } else {
            // kalau tidak upload gambar, gunakan gambar lama
            $validatedData['image'] = $obat->image;
        }

        $obat->update($validatedData);

        return redirect()->route('obats.index')
                        ->with('success', 'Data obat berhasil diubah!');
    }

    /**
     * Menghapus obat dari database.
     */
    public function destroy(Obat $obat)
    {
        // Hapus file gambar jika ada
        if ($obat->image && File::exists(public_path($obat->image))) {
            File::delete(public_path($obat->image));
        }

        $obat->delete();

        return redirect()->route('obats.index')
                        ->with('success', 'Data obat berhasil dihapus');
    }
}
