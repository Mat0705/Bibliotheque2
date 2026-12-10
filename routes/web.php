<?php

use App\Http\Controllers\BibliothequeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

// Chargement de la page d'accueil via BibliothequeController, méthode index
Route::get('/', [BibliothequeController::class, 'index'])->name('acceuil');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/book/{book}', [BibliothequeController::class, 'Reservation'])->name('book.reservation');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
 Route::get('/search', [SearchController::class, 'search'])->name('search');

require __DIR__.'/auth.php';