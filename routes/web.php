<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;

Route::get('/', [RoomController::class, 'index'])->name('rooms.index');
Route::post('/book', [RoomController::class, 'book'])->name('rooms.book');
Route::post('/reset', [RoomController::class, 'reset'])->name('rooms.reset');
Route::post('/randomize', [RoomController::class, 'randomize'])->name('rooms.randomize');