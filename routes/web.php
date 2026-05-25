<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('lost-items', \App\Http\Controllers\LostItemController::class);
    Route::resource('found-items', \App\Http\Controllers\FoundItemController::class);

    Route::post('lost-items/{lostItem}/mark-returned', [\App\Http\Controllers\ReportStatusController::class, 'markLostReturned'])
        ->name('lost-items.mark-returned');
    Route::post('found-items/{foundItem}/mark-claimed', [\App\Http\Controllers\ReportStatusController::class, 'markFoundClaimed'])
        ->name('found-items.mark-claimed');

    Route::post('claims', [\App\Http\Controllers\ClaimController::class, 'store'])->name('claims.store');
});

require __DIR__.'/auth.php';

require __DIR__.'/admin.php';
