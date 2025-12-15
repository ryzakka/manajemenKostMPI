<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Halaman Depan (Landing Page)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Redirect jika ada yang nyasar
Route::get('/login', function () {
    return redirect('/portal/login');
});
