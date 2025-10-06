<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FantasticStoreController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/fantasticstore', [FantasticStoreController::class, 'index'])->name('fantasticstore');
