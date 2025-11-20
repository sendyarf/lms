<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\User\QuizController as UserQuizController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\User\MaterialController as UserMaterialController;

// Route untuk halaman welcome
Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Quiz Management Routes
    Route::controller(QuizController::class)->group(function () {
        Route::get('/quizzes', 'index')->name('quizzes.index');
        Route::get('/quizzes/create', 'create')->name('quizzes.create');
        Route::post('/quizzes', 'store')->name('quizzes.store');
        Route::get('/quizzes/{quiz}', 'show')->name('quizzes.show');
        Route::get('/quizzes/{quiz}/edit', 'edit')->name('quizzes.edit');
        Route::put('/quizzes/{quiz}', 'update')->name('quizzes.update');
        Route::delete('/quizzes/{quiz}', 'destroy')->name('quizzes.destroy');
        Route::get('/quizzes/{quiz}/attempts', 'showAttempts')->name('quizzes.attempts');
    });

    // Material Management Routes
    Route::controller(MaterialController::class)->group(function () {
        Route::get('/materials', 'index')->name('materials.index');
        Route::get('/materials/create', 'create')->name('materials.create');
        Route::post('/materials', 'store')->name('materials.store');
        Route::get('/materials/{material}', 'show')->name('materials.show');
        Route::get('/materials/{material}/edit', 'edit')->name('materials.edit');
        Route::put('/materials/{material}', 'update')->name('materials.update');
        Route::delete('/materials/{material}', 'destroy')->name('materials.destroy');
    });
});

// User Routes
Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {
    // Dashboard User
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

    // Quiz Routes untuk User
    Route::controller(UserQuizController::class)->group(function () {
        Route::get('/quizzes', 'index')->name('quizzes.index');
        Route::get('/quizzes/{quiz}', 'show')->name('quizzes.show');
        Route::post('/quizzes/{quiz}/submit', 'submit')->name('quizzes.submit');
        Route::get('/quizzes/{quiz}/result', 'result')->name('quizzes.result');
    });

    // Material Routes untuk User
    Route::controller(UserMaterialController::class)->group(function () {
        Route::get('/materials', 'index')->name('materials.index');
        Route::get('/materials/{material}', 'show')->name('materials.show');
    });
});