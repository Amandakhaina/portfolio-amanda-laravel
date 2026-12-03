<?php

use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Portfolio
Route::get('/', [PortfolioController::class, 'home'])
    ->name('home');

Route::get('/about', [PortfolioController::class, 'about'])
    ->name('about');

Route::get('/project', [ProjectController::class, 'index'])
    ->name('project');

Route::get('/layanan', [PortfolioController::class, 'layanan'])
    ->name('layanan');

Route::get('/contact', [PortfolioController::class, 'contact'])
    ->name('contact');

Route::post('/contact', [PortfolioController::class, 'sendMessage'])
    ->name('contact.send');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route yang membutuhkan login
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Admin
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::resource('categories', CategoryController::class)
            ->except('show');

        Route::resource('projects', AdminProjectController::class)
            ->except('show');

        Route::resource('services', AdminServiceController::class)
            ->except('show');

    });
});

require __DIR__.'/auth.php';
