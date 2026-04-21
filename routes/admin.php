<?php
use Illuminate\Support\Facades\Route;

Route::prefix('dw-admin')
    //->middleware(['web'])
    ->as('admin.')
    ->group(function () {
      Route::get('/',[App\Http\Controllers\Admin\DashboardController::class,'index'])->name('home');
      //Route::get('my-diglink',[App\Http\Controllers\Admin\AdminController::class,'my_links'])->name('my_links');
      //Route::get('my-diglink/{page}',[App\Http\Controllers\Admin\AdminController::class,'my_links'])->name('my_links');

});