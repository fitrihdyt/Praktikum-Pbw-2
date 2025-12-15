<?php

use App\Http\Controllers\ProfileController; 
use App\Http\Controllers\BukuController; 
use App\Http\Controllers\CategoryController; 
use App\Http\Controllers\PenerbitController; 
use App\Http\Controllers\PenulisController; 
use Illuminate\Support\Facades\Route; 
use Illuminate\Http\Request; 
use Maatwebsite\Excel\Facades\Excel; 
use App\Exports\ExportBook; 
use App\Imports\ImportBook; 
use Spatie\Permission\Middleware\RoleMiddleware;

Route::get('/', function () {
    return view('tampilan-guest');
})->name('landing');

/*
|--------------------------------------------------------------------------
| Authenticated Users (Admin & Guest)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // View buku (user & admin)
    Route::get('/buku', [BukuController::class, 'index'])
        ->name('buku.index');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Create & Update)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/buku/create', [BukuController::class, 'create'])
        ->name('buku.create');
    Route::post('/buku', [BukuController::class, 'store'])
        ->name('buku.store');
    Route::get('/buku/{buku}/edit', [BukuController::class, 'edit'])
        ->name('buku.edit');
    Route::put('/buku/{buku}', [BukuController::class, 'update'])
        ->name('buku.update');
    Route::get('/category', [CategoryController::class, 'index'])
        ->name('category.index');
    Route::get('/category/create', [CategoryController::class, 'create'])
        ->name('category.create');
    Route::post('/category', [CategoryController::class, 'store'])
        ->name('category.store');
    Route::get('/category/{category}/edit', [CategoryController::class, 'edit'])
        ->name('category.edit');
    Route::put('/category/{category}', [CategoryController::class, 'update'])
        ->name('category.update');
    Route::delete('/category/{category}', [CategoryController::class, 'destroy'])
        ->name('category.destroy');

    Route::get('/penerbit', [PenerbitController::class, 'index'])
        ->name('penerbit.index');
    Route::get('/penerbit/create', [PenerbitController::class, 'create'])
        ->name('penerbit.create');
    Route::post('/penerbit', [PenerbitController::class, 'store'])
        ->name('penerbit.store');
    Route::get('/penerbit/{penerbit}/edit', [PenerbitController::class, 'edit'])
        ->name('penerbit.edit');
    Route::put('/penerbit/{penerbit}', [PenerbitController::class, 'update'])
        ->name('penerbit.update');
    Route::delete('/penerbit/{penerbit}', [PenerbitController::class, 'destroy'])
        ->name('penerbit.destroy');
    Route::get('/penulis', [PenulisController::class, 'index'])
        ->name('penulis.index');
    Route::get('/penulis/create', [PenulisController::class, 'create'])
        ->name('penulis.create');
    Route::post('/penulis', [PenulisController::class, 'store'])
        ->name('penulis.store');
    Route::get('/penulis/{penulis}/edit', [PenulisController::class, 'edit'])
        ->name('penulis.edit');
    Route::put('/penulis/{penulis}', [PenulisController::class, 'update'])
        ->name('penulis.update');
    Route::delete('/penulis/{penulis}', [PenulisController::class, 'destroy'])
        ->name('penulis.destroy');

    Route::get('/book/export', function () {
        return Excel::download(new ExportBook, 'book.xlsx');
    })->name('book.export');

    Route::post('/book/import', function (Request $request) {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new ImportBook, $request->file('file'));

        return back()->with('success', 'Import berhasil!');
    })->name('book.import');
});

Route::middleware(['auth', 'verified', 'permission:delete book'])->group(function () {
    Route::delete('/buku/{buku}', [BukuController::class, 'destroy'])
        ->name('buku.destroy');
});

require __DIR__ . '/auth.php';