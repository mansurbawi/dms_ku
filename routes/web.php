<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DispositionController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\IncomingLetterController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('documents', [FolderController::class, 'index'])->name('documents.index');
    Route::get('documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::post('documents/folders', [FolderController::class, 'store'])->name('documents.folders.store');
    Route::get('documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    Route::put('documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::patch('documents/{document}', [DocumentController::class, 'update']);
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::get('folders/{folder}', [FolderController::class, 'show'])->name('folders.show');
    Route::post('folders/{folder}/children', [FolderController::class, 'storeChild'])->name('folders.children.store');
    Route::delete('folders/{folder}', [FolderController::class, 'destroy'])->name('folders.destroy');
    Route::get('incoming-letters', [IncomingLetterController::class, 'index'])->name('incoming-letters.index');
    Route::post('incoming-letters', [IncomingLetterController::class, 'store'])->name('incoming-letters.store');
    Route::post('documents/{document}/dispositions', [DispositionController::class, 'store'])->name('dispositions.store');
    Route::patch('dispositions/{disposition}/complete', [DispositionController::class, 'complete'])->name('dispositions.complete');
});
