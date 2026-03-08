<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::view('/contact', 'contact');


Route::get('/home', [HomeController::class, 'index']);
Route::view('/contact', [HomeController::class, 'contact']);
