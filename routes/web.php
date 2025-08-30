<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LuggageController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('luggage', LuggageController::class);