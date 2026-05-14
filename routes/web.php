<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //MedicineController

    Route::get('/medicine', [MedicineController::class, 'index'])->name('medicine.index');
    Route::get('/medicine/create', [MedicineController::class, 'create'])->name('medicine.create');
    Route::post('/medicine/store', [MedicineController::class, 'store'])->name('medicine.store');

    Route::get('/medicine/pdf', [PdfController::class, 'pdf'])->name('medicine.pdf');

    Route::get('/medicine/{medicine}/edit', [MedicineController::class, 'edit'])->name('medicine.edit');
    Route::put('/medicine/{medicine}/update', [MedicineController::class, 'update'])->name('medicine.update');
    Route::get('/medicine/{medicine}/show', [MedicineController::class, 'show'])->name('medicine.show');
    Route::delete('/medicine/{medicine}/destroy', [MedicineController::class, 'destroy'])->name('medicine.destroy');

    
    
});

require __DIR__.'/auth.php';
