<?php

use App\Http\Controllers\NsfwController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('/detect',[NsfwController::class,'apidetect']);

// Route::get('/phpinfo', function () {
//     phpinfo();
// });