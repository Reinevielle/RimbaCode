
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\JalurController;
use App\Http\Controllers\Api\HewanController;
use App\Http\Controllers\Api\FoodChainController;

// TEST API
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'project' => 'Rimba Code',
        'message' => 'Rimba Code API berhasil dijalankan!',
        'version' => '1.0.0'
    ]);
});

// DATA HEWAN
Route::get('/hewan', [HewanController::class, 'index']);

Route::get('/hewan/{id}', [HewanController::class, 'show'])
    ->whereNumber('id');

// DATA RANTAI MAKANAN
Route::get('/food-chains', [FoodChainController::class, 'index']);

Route::get('/food-chains/{slug}', [FoodChainController::class, 'show']);
