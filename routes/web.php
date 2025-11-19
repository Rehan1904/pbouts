<?php

use App\Http\Controllers\StaycationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('staycations', StaycationController::class);