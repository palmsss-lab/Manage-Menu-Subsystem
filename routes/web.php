<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MenuItemController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('admin.dashboard');
});


Route::resource('menu-items', MenuItemController::class);
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');