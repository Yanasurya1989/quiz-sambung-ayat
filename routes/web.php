<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Juz30QuizController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/juz30', [Juz30QuizController::class, 'index']);
Route::post('/juz30/check', [Juz30QuizController::class, 'check']);
