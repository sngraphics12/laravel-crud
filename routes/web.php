<?php

use App\Http\Controllers\studentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('form', [studentController::class, 'create']);
Route::post('data-insert', [studentController::class, 'store']);

Route::get('show-data', [studentController::class , 'index']);


