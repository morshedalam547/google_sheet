<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SheetController;


Route::get('/', [HomeController::class, 'index']);

Route::post('/form', [SheetController::class, 'store'])->name('form.store');
