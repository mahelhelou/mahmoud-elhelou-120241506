<?php

use App\Http\Controllers\ExamController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/exam/login', [ExamController::class, 'loginApi']);
Route::post('/exam/schedule', [ExamController::class, 'getScheduleApi']);