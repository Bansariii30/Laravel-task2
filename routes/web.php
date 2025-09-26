<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ImportExportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes (role-specific entry points)
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::get('/login', [AuthController::class, 'showUserLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::get('/sale/login', [AuthController::class, 'showSellerLogin'])->name('seller.login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Profile and password
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $subscription = $user->subscription()->with('plan')->first();
        return view('dashboard', ['subscription' => $subscription]);
    })->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/password/change', [ProfileController::class, 'changePassword'])->name('password.change');
});

// Products
Route::middleware('auth')->group(function () {
    // View products for all authenticated users
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->whereNumber('product')->name('products.show');

    // Seller CRUD
    Route::middleware('role:Seller|Admin')->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->whereNumber('product')->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->whereNumber('product')->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->whereNumber('product')->name('products.destroy');

        // Import/Export (Excel)
        Route::post('/products/import', [ImportExportController::class, 'import'])->name('products.import');
        Route::get('/products/export', [ImportExportController::class, 'export'])->name('products.export');
    });

    // Admin can manage any product and users
    Route::middleware('role:Admin')->group(function () {
        Route::get('/admin/users', [ProfileController::class, 'listUsers'])->name('admin.users.index');
        Route::post('/admin/users', [ProfileController::class, 'createUser'])->name('admin.users.store');
        Route::put('/admin/users/{user}', [ProfileController::class, 'updateUser'])->name('admin.users.update');
        Route::delete('/admin/users/{user}', [ProfileController::class, 'deleteUser'])->name('admin.users.destroy');
        Route::post('/admin/users/{user}/role', [ProfileController::class, 'assignRole'])->name('admin.users.role');
    });
});

// Plans & Stripe checkout
Route::middleware('auth')->group(function () {
    Route::get('/plans', [PlanController::class, 'listPlans'])->name('plans.index');
    Route::post('/plans/checkout/{plan}', [PlanController::class, 'checkout'])->name('plans.checkout');
    Route::get('/plans/checkout/success', [PlanController::class, 'success'])->name('plans.success');
    Route::get('/plans/checkout/cancel', [PlanController::class, 'cancel'])->name('plans.cancel');
});
