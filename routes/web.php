<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/pdf-view', [PortfolioController::class, 'portfolioPdfView'])->name('portfolio.pdf.view');
Route::get('/portfolio/download', [PortfolioController::class, 'downloadPortfolioPdf'])->name('portfolio.pdf.download');
Route::get('/cv', [PortfolioController::class, 'cv'])->name('portfolio.cv');
Route::get('/cv/file', [PortfolioController::class, 'cvFile'])->name('portfolio.cv.file');
Route::get('/cv/download', [PortfolioController::class, 'downloadCv'])->name('portfolio.cv.download');
