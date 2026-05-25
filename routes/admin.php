<?php

use Illuminate\Support\Facades\Route;

// Placeholder until Filament is installed/configured.
// This file exists to provide a clean seam for future admin routes.
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.index');
    })->middleware('role:admin')->name('admin.index');

    Route::post('/admin/lost-items/{lostItem}/close', [\App\Http\Controllers\ReportStatusController::class, 'adminCloseLostItem'])
        ->middleware('role:admin')
        ->name('admin.lost-items.close');

    Route::delete('/admin/found-items/{foundItem}', [\App\Http\Controllers\ReportStatusController::class, 'adminDeleteFoundItem'])
        ->middleware('role:admin')
        ->name('admin.found-items.destroy');
});

