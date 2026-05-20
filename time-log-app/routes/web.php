<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TimeLogController;
use App\Http\Controllers\LeaveController;

Route::get('/', function () {
    return view('home');
});

Route::get('/time-log', [TimeLogController::class,'index'])->name('time-log');;
Route::post('/time-log', [TimeLogController::class,'store']);
Route::get('/leave', [LeaveController::class,'index'])->name('leave');
Route::post('/leave', [LeaveController::class,'store']);
