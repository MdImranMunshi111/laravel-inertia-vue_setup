<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/home1',[UserController::class,'Home11']);
Route::get('/Profile1',[UserController::class,'profile11']);

// Route::get('/', function () {
//     return view('welcome');
// });
