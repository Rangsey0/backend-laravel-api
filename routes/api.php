<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NovelController;
use App\Http\Controllers\ChapterController;

/*
|--------------------------------------------------------------------------
| Public APIs (Frontend)
|--------------------------------------------------------------------------
*/

Route::get('/novels', [NovelController::class, 'index']);
Route::get('/novels/{id}', [NovelController::class, 'show']);
Route::get('/novels/{id}/chapters', [ChapterController::class, 'byNovel']);
Route::get('/chapters/{id}', [ChapterController::class, 'show']);

/*
|--------------------------------------------------------------------------
| Admin APIs (CRUD)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::post('/novels', [NovelController::class, 'store']);
    Route::put('/novels/{id}', [NovelController::class, 'update']);
    Route::delete('/novels/{id}', [NovelController::class, 'destroy']);
});
