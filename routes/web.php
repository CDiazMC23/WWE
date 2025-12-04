<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperstarController;

Route::get('/', function () {
    return redirect()->route('superstars.index');
});

Route::resource('superstars', SuperstarController::class);