<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', function (Request $request) {
    return response()->json([
        'status' => 'healthy',
        'service' => 'Product Service (Laptop 2)',
        'timestamp' => now()->toIso8601String(),
        'database' => 'PostgreSQL',
    ]);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
