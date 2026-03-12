<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Yayasan;


class YayasanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $yayasans = Yayasan::all();
        return view('yayasan.index', compact('yayasans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('yayasan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_yayasan' => 'required|max:100',
            'alamat' => 'required',
            'no_telp' => 'required|max:15',
        ]);

        Yayasan::create($validated);
        return redirect()->route('yayasan.index')->with('success', 'Yayasan berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('yayasan.edit', compact('yayasan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_yayasan' => 'required|max:100',
            'alamat' => 'required',
            'no_telp' => 'required|max:15',
        ]);

        $yayasan->update($validated);
        return redirect()->route('yayasan.index')->with('success', 'Yayasan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $yayasan->delete();
        return redirect()->route('yayasan.index')->with('success', 'Yayasan berhasil dihapus');
    }
}
