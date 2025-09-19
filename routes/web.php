<?php

use App\Http\Controllers\studentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('form', [studentController::class, 'create']);
Route::post('data-insert', [studentController::class, 'store']);

Route::get('show-data', [studentController::class , 'index']);
<<<<<<< HEAD
Route::get('delete-data/{id}', [studentController::class , 'destroy']);
Route::get('edit-data/{id}', [studentController::class , 'edit']);
Route::post('update-data/{id}', [studentController::class, 'update']);
=======

>>>>>>> ae1127a9e6599e60f5873302b45061660f977fc1

