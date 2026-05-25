<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
 |--------------------------------------------------------------------------
 | API Routes
 |--------------------------------------------------------------------------
 |
 | Enterprise plan requires Sanctum token auth + API Resources.
 | This file provides a starting seam for future API implementation.
 */

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', function (Request $request) {
        return response()->json([
            'id' => $request->user()->id,
            'name' => $request->user()->name,
            'email' => $request->user()->email,
            'role' => $request->user()->role,
        ]);
    })->name('api.me');

    Route::apiResource('lost-items', \App\Http\Controllers\Api\LostItemApiController::class)
        ->names('api.lost-items')
        ->only(['index', 'store', 'show']);
    Route::apiResource('found-items', \App\Http\Controllers\Api\FoundItemApiController::class)
        ->names('api.found-items')
        ->only(['index', 'store', 'show']);
});

// Unprotected health check for routing verification.
Route::get('/health', function () {
    return response()->json(['ok' => true]);
});


