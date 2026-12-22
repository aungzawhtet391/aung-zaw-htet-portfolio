<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/resume', [ResumeController::class, 'show'])->name('resume.show');
Route::get('/resume/download', [ResumeController::class, 'download'])->name('resume.download');
Route::post('/resume/photo', [ResumeController::class, 'updatePhoto'])->name('resume.photo.update');
Route::post('/resume/content', [ResumeController::class, 'updateContent'])->name('resume.content.update');
Route::post('/resume/content/reset', [ResumeController::class, 'resetContent'])->name('resume.content.reset');
Route::post('/resume/file', [ResumeController::class, 'updateFile'])->name('resume.file.update');
Route::delete('/resume/file', [ResumeController::class, 'destroyFile'])->name('resume.file.destroy');
