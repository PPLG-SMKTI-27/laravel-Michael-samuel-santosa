<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;


Route::get('/project', function () {
    return view('project');
})->name('project');

Route::get('/', [ProjectController::class, 'index']);