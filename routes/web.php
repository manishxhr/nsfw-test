<?php

use App\Http\Controllers\NsfwController;
use Illuminate\Support\Facades\Route;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('nsfw-home',[NsfwController::class, 'index']);
Route::post('nsfw-home',[NsfwController::class, 'detect'])->name('detect');
