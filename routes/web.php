<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactInboxController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'));
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1');

Route::get('/messages/login', [ContactInboxController::class, 'create'])->name('messages.login');
Route::post('/messages/login', [ContactInboxController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('messages.authenticate');
Route::get('/messages', [ContactInboxController::class, 'index'])->name('messages.index');
Route::post('/messages/logout', [ContactInboxController::class, 'destroy'])->name('messages.logout');
