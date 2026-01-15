<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('index');
});

Route::get('/project', function () {
    return view('project');
})->name('project');

Route::get('/api/project', [ProjectController::class, 'index']);

Route::get('/', function () {
    return view('index');
})->name('index');