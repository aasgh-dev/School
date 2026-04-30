<?php

use App\Http\Controllers\SchollController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/studentInfo/{name}/{age}/{score}',[SchollController::class,'StudentInfo']);