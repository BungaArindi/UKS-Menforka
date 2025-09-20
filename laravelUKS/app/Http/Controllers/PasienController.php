<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pasien = Pasien::all();
        return view('pasiens.index', compact('pasien'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pasiens.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis_nip'       => 'nullable|string|unique:pasiens,nis_nip|max:50',
            'name'          => 'required|string|max:150',
            'dob'           => 'nullable|date',
            'gender'        => 'nullable|in:Perempuan,laki-laki',
        ]);

        Pasien::create($request->all());

        return redirect()->route('pasiens.index')
                        ->with('success', 'Data pasien berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pasien $pasien)
    {
        return view('pasiens.show', compact('pasien'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pasien $pasien)
    {
        return view('pasiens.edit', compact('pasien'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nis_nip'       => 'nullable|string|unique:pasiens,nis_nip,' . $pasien->id . '|max:50',
            'name'          => 'required|string|max:150',
            'dop'           => 'nullable|date',
            'gender'        => 'nullable|in:Perempuan,laki-laki',
        ]);

        $pasien->update($request->all());

        return redirect()->route('pasiens.index')
                        ->with('success', 'Data pasien berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pasien $pasien)
    {
        $pasien->delete();

        return redirect()->route('pasiens.index')
                        ->with('success', 'Data pasien berhasil dihapus!');
    }
}
