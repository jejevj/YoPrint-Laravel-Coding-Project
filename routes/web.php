<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UploadController;

Route::get('/', [UploadController::class, 'index'])->name('welcome');
Route::post('/upload', [UploadController::class, 'handleUpload'])->name('upload.handle');
Route::get('/upload/status/{uploadId}', [UploadController::class, 'getUploadStatus']);

// Info
Route::get('/info', [UploadController::class, 'info'])->name('info');
