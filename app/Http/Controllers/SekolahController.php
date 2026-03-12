<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sekolah;
use App\Models\Yayasan;

class SekolahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sekolahs = Sekolah::with('yayasan')->get();
        return view('sekolah.index', compact('sekolahs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $yayasans = Yayasan::all();
        return view('sekolah.create', compact('yayasans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'yayasan_id' => 'required|exists:yayasans,id',
            'nama_sekolah' => 'required|max:100',
            'alamat' => 'required',
            'no_telp' => 'required|max:15',
        ]);

        Sekolah::create($validated);
        return redirect()->route('sekolah.index')->with('success', 'Sekolah berhasil ditambahkan');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $yayasans = Yayasan::all();
        return view('sekolah.edit', compact('sekolah', 'yayasans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'yayasan_id' => 'required|exists:yayasans,id',
            'nama_sekolah' => 'required|max:100',
            'alamat' => 'required',
            'no_telp' => 'required|max:15',
        ]);

        $sekolah->update($validated);
        return redirect()->route('sekolah.index')->with('success', 'Sekolah berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $sekolah->delete();
        return redirect()->route('sekolah.index')->with('success', 'Sekolah berhasil dihapus');
    }
}
