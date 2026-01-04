<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, ProdukController, AdminProdukController, AccountController, CheckoutController, CartController, AdminController};

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [AdminProdukController::class, 'produk']);

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Login & Register)
|--------------------------------------------------------------------------
*/
// Login & Register USER
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// Login ADMIN
Route::get('/login_admin', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/login_admin', [AuthController::class, 'admins'])->name('admin.login.submit');

// Logout Global
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Guard: admin)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:admin')->prefix('admin')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Manajemen Produk Admin (Prefix /admin/produk)
    Route::get('/produk', [AdminProdukController::class, 'index'])->name('admin.produk.index');
    Route::get('/produk/create', [AdminProdukController::class, 'create'])->name('admin.produk.create');
    Route::post('/produk', [AdminProdukController::class, 'store'])->name('admin.produk.store');
    Route::get('/produk/{id}/edit', [AdminProdukController::class, 'edit'])->name('admin.produk.edit');
    Route::put('/produk/{id}', [AdminProdukController::class, 'update'])->name('admin.produk.update');
    Route::delete('/produk/{id}', [AdminProdukController::class, 'destroy'])->name('admin.produk.destroy');
});

/*
|--------------------------------------------------------------------------
| USER ROUTES (Guard: web)
|--------------------------------------------------------------------------
*/
    // Dashboard User (Sesuai permintaan Anda agar login user langsung ke sini)
    Route::get('/dashboard_user', [ProdukController::class, 'index'])
    ->middleware('auth');

    Route::get('/myaccount', [AccountController::class, 'index']);
    Route::get('/account', [AccountController::class, 'edit']);
    Route::post('/account/update', [AccountController::class, 'updateProfile']);
    Route::post('/account/password', [AccountController::class, 'updatePassword']);
    
    Route::get('/checkout', [CheckoutController::class, 'index']);
    Route::post('/checkout/proses', [CheckoutController::class, 'prosesCheckout']);
    Route::post('/add-to-cart', [CartController::class, 'addToCart']);
