<?php 
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\ProfileController;

use Illuminate\Support\Facades\Route;

// الصفحة الرئيسية
Route::get('/', [HomeController::class, 'index'])->name('home');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// موارد محمية بالمصادقة
Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('meals', MealController::class);
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/category/{id}', [HomeController::class, 'category'])->name('category.filter');
});

// تصفية حسب التصنيف

require __DIR__ . '/auth.php';
