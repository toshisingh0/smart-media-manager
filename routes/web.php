<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;


// Route::get('/', function () {
//     return view('welcome');
// });
Route::post('/upload-image', [ImageController::class, 'upload']);
Route::post('/crop-image', [ImageController::class, 'cropFromOriginal']);
Route::get('/', [ImageController::class, 'index']);
Route::delete('/delete/{id}', [ImageController::class, 'delete']);