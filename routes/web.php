<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookPageController;

Route::get('/', [BookPageController::class, 'index']);
Route::post('/books', [BookPageController::class, 'store']);


