<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TajweedController;
use App\Http\Controllers\Juz30QuizController;

// Route::get('/', function () {
//     return view('/juz30');
// });

Route::get('/', function () {
    return redirect('/juz30');
});

Route::get('/juz30', [Juz30QuizController::class, 'index']);
Route::post('/juz30/check', [Juz30QuizController::class, 'check']);
Route::get('/juz30/summary', [Juz30QuizController::class, 'summary'])->name('juz30.summary');
Route::post('/juz30/reset', [Juz30QuizController::class, 'reset'])->name('juz30.reset');

Route::get('/juz30/rekap', [Juz30QuizController::class, 'rekap']);
Route::get('/juz30/restart', [Juz30QuizController::class, 'restart']);


Route::get('/tajweed/{surah}', [TajweedController::class, 'show']);
