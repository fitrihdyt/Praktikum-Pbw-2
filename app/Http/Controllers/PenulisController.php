<?php

namespace App\Http\Controllers;

use App\Models\Penulis;
use Illuminate\Http\Request;

class PenulisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $penulises = Penulis::all();
        return view('penulis.index', compact('penulises'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('penulis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nama'  =>  'required'
        ]);

        Penulis::create([
            'nama'  =>  $request->nama
        ]);

        return redirect()->route('penulis.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Penulis $penulis)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penulis $penulis)
    {
        //
        return view('penulis.edit', compact('penulis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penulis $penulis)
    {
        //
        $validated = $request->validate([
            'nama'  =>  "required|string|max:255",
        ]);

        $penulis->update($validated);
        return redirect()->route('penulis.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penulis $penulis)
    {
        //
        $penulis->delete();
        return redirect()->route('penulis.index');
    }
}
