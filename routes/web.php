<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/students', [StudentController::class,'index']);
Route::get('/students/details/{id}', [StudentController::class,'show']);
Route::get('/students/create', [StudentController::class,'create']);
Route::post('/students/store', [StudentController::class,'store']);
Route::get('/students/edit/{id}', [StudentController::class,'edit']);
Route::post('/students/update/{id}', [StudentController::class,'update']);
Route::get('/students/delete/{id}', [StudentController::class,'destroy']);
Route::get('/students/by-class', [StudentController::class,'byClass']);
Route::get('/students/statistics', [StudentController::class,'statistics']);
