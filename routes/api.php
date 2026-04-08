<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;

// Route::get('/test', function () {
//     return "API working";
// });

Route::post('/upload-image', [ImageController::class, 'upload']);
Route::post('/crop-image', [ImageController::class, 'cropFromOriginal']);