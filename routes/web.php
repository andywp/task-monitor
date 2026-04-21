<?php

use Illuminate\Support\Facades\Route;

//Route::middleware(['guest:admin','PreventBackHistory'])->group(function(){
    Route::view('/','auth.login')->name('login');
    Route::post('/login',[App\Http\Controllers\Auth\LoginController::class,'check'])->name('login_check');
    Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
    Route::get('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
//});

