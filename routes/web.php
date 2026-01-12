<?php

use App\Http\Controllers\AuthController;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::post('/login', [AuthController::class, 'login'])->name('login');
// Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/only_admin', [AuthController::class, 'onlyAdmins'])->name('only_admin');

Route::get('/only_user', [AuthController::class, 'onlyUsers'])->name('only_user');

Route::get('/delete', [AuthController::class, 'delete'])->name('delete');
