<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RequestController;



Route::controller(RequestController::class)->group(function() {
    Route::get('', 'index')->name('home');
    Route::post('create', 'store')->name('create');
    Route::put('update={id}', 'update')->name('update');
    Route::delete('{id}', 'delete')->name('delete');
});

