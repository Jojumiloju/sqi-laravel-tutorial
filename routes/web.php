<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\userController;
use App\Http\Middleware\EnsureUserIsAuthenticated;
use Illuminate\Http\Request as Request ;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [userController::class, 'index']);
Route::post('/register', [userController::class, 'register']);
Route::get('/login' , [userController::class, 'displayLogin']);
Route::post('login', [userController::class, 'login']);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware(EnsureUserIsAuthenticated::class);
Route::post('/upload', [DashboardController::class, 'upload']);