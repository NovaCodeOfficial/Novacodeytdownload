
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DownloaderController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::post('/analyze', [DownloaderController::class, 'analyze'])
    ->name('download.analyze');
