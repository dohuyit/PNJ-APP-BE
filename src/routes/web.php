<?php

use Illuminate\Support\Facades\Route;

Route::get('/file/download', [\App\Http\Controllers\V1\File\FileDownloadController::class, 'singleDownload'])->name('file.download');
Route::get('/file/preview', [\App\Http\Controllers\V1\File\FilePreviewController::class, 'singlePreview'])->name('file.preview');
