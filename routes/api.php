<?php

use App\Http\Controllers\Api\MataKuliahApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::get('/mata-kuliah', [MataKuliahApiController::class, 'index']);
    Route::post('/mata-kuliah', [MataKuliahApiController::class, 'store']);
    Route::get('/mata-kuliah/{mataKuliah}', [MataKuliahApiController::class, 'show']);
    Route::put('/mata-kuliah/{mataKuliah}', [MataKuliahApiController::class, 'update']);
    Route::delete('/mata-kuliah/{mataKuliah}', [MataKuliahApiController::class, 'destroy']);
    Route::post('/kelas/ketersediaan', [MataKuliahApiController::class, 'available']);
    Route::get('/user', fn(Request $request) => $request->user());
});
