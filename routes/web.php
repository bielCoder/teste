<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TestController::class, 'create'])->name('form.create');
Route::post('/', [TestController::class, 'store'])->name('form.store');
