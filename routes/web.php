<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;

// Site

Route::get('/', [SiteController::class, 'index']);


// Login

Route::get('/login', [LoginController::class, 'index'])->name('login');


