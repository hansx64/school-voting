<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\VoteController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('elections', ElectionController::class);
Route::resource('positions', PositionController::class);
Route::resource('admins', AdminController::class);
Route::resource('students', StudentController::class);
Route::resource('votes', VoteController::class)->only(['index','store','show']);
