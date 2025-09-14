<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\CarController as WebCarController;
use App\Http\Controllers\Web\CarTypeController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\CarController as AdminCarController;
use App\Http\Controllers\Admin\CarTypeController as AdminCarTypeController;

// Public Web Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cars', [WebCarController::class, 'index'])->name('cars.index');
Route::get('/cars/all', [WebCarController::class, 'index'])->name('cars.all');
Route::get('/cars/{id}', [WebCarController::class, 'show'])->name('cars.show')->where('id', '[0-9]+');
Route::get('/cars/{type}', [WebCarController::class, 'byType'])->name('cars.by-type');
Route::get('/car-types', [CarTypeController::class, 'index'])->name('car-types.index');
Route::get('/car-types/{id}', [CarTypeController::class, 'show'])->name('car-types.show');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/search', [WebCarController::class, 'search'])->name('cars.search');

// Auth Web Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Web Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Car Management
    Route::get('/cars/create', [WebCarController::class, 'create'])->name('cars.create');
    Route::post('/cars', [WebCarController::class, 'store'])->name('cars.store');
    Route::get('/cars/{id}/edit', [WebCarController::class, 'edit'])->name('cars.edit');
    Route::put('/cars/{id}', [WebCarController::class, 'update'])->name('cars.update');
    Route::delete('/cars/{id}', [WebCarController::class, 'destroy'])->name('cars.destroy');
    Route::get('/my-cars', [WebCarController::class, 'myCars'])->name('cars.my');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');
});

// Admin Routes - No auth required for now
// Dashboard
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Car Management
Route::resource('admin/cars', AdminCarController::class)->names([
    'index' => 'admin.cars.index',
    'create' => 'admin.cars.create',
    'store' => 'admin.cars.store',
    'show' => 'admin.cars.show',
    'edit' => 'admin.cars.edit',
    'update' => 'admin.cars.update',
    'destroy' => 'admin.cars.destroy'
]);

// Car Image Management
Route::delete('/admin/cars/{car}/images/{image}', [AdminCarController::class, 'deleteImage'])
    ->name('admin.cars.images.delete');

// Car Type Management
Route::resource('admin/car-types', AdminCarTypeController::class)->names([
    'index' => 'admin.car-types.index',
    'create' => 'admin.car-types.create',
    'store' => 'admin.car-types.store',
    'show' => 'admin.car-types.show',
    'edit' => 'admin.car-types.edit',
    'update' => 'admin.car-types.update',
    'destroy' => 'admin.car-types.destroy'
]);