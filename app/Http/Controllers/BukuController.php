<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Category;
use App\Models\Penulis;
use App\Models\Penerbit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class BukuController extends Controller implements HasMiddleware
{
    /**
     * Controller Middleware (Laravel 12 way)
     */
    public static function middleware(): array
    {
        return [
            new Middleware('permission:add book', only: ['create', 'store']),
            new Middleware('permission:edit book', only: ['edit', 'update']),
            new Middleware('permission:delete book', only: ['destroy']),
        ];
    }

    public function index()
    {
        $bukus = Buku::with('category', 'penulis', 'penerbit')->get();
        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        $categories = Category::all();
        $penulises = Penulis::all();
        $penerbits = Penerbit::all();

        return view('buku.create', compact('categories', 'penulises', 'penerbits'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'category_id' => 'required',
            'penulis_id' => 'required',
            'penerbit_id' => 'required',
            'sampul' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('sampul')) {
            $validated['sampul'] = $request->file('sampul')->store('sampul', 'public');
        }

        Buku::create($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $categories = Category::all();
        $penulises = Penulis::all();
        $penerbits = Penerbit::all();

        return view('buku.edit', compact('buku', 'categories', 'penulises', 'penerbits'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required',
            'category_id' => 'required',
            'penulis_id' => 'required',
            'penerbit_id' => 'required',
            'sampul' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('sampul')) {
            if ($buku->sampul && Storage::disk('public')->exists($buku->sampul)) {
                Storage::disk('public')->delete($buku->sampul);
            }
            $validated['sampul'] = $request->file('sampul')->store('sampul', 'public');
        }

        $buku->update($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->sampul && Storage::disk('public')->exists($buku->sampul)) {
            Storage::disk('public')->delete($buku->sampul);
        }

        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}
