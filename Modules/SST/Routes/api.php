<?php

use Illuminate\Support\Facades\Route;

// Rutas API reservadas para futuras integraciones autenticadas del módulo SST.
// Se removió apiResource('ssts') porque SSTController es un controlador web sin métodos REST.
Route::middleware(['auth:sanctum'])->prefix('v1/sst')->name('sst.api.')->group(function () {
    Route::get('/health', fn () => response()->json(['status' => 'ok', 'module' => 'SST']))->name('health');
});
