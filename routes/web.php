<?php

use App\Http\Controllers\ExamController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ResultController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/exams');
Route::resource('exams', ExamController::class)->except(['show', 'destroy']);
Route::resource('bookings', BookingController::class)->only(['index', 'create', 'store']);
Route::post('bookings/{booking}/rebook', [BookingController::class, 'rebook'])->name('bookings.rebook');
Route::resource('results', ResultController::class)->except(['show', 'destroy']);