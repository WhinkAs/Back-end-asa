<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

Route::get('user', [UserController::class, 'index'])->name('userindex');
Route::get('user/create', [UserController::class, 'create'])->name('usercreate');
Route::post('user', [UserController::class, 'store'])->name('userstore');
Route::delete('user/{user}', [UserController::class, 'destroy'])->name('userdestroy');

});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
