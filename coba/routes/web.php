<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;


Route::get('/project', function () {
    return view('project');
})->name('project');

Route::get('/login', [ProjectController::class, 'login'])->name('login');
Route::post('/login', [ProjectController::class, 'auth'])->name('login.auth');
Route::post('/logout', [ProjectController::class, 'logout'])->name('logout');
Route::get('/', [ProjectController::class, 'index'])->name('portfolio');