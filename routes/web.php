<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Admin\AdminController;

// Route for the homepage
Route::get('/', [SearchController::class, 'index'])->name('home');

// Route for the form submission and results page
Route::get('/result', [SearchController::class, 'showResult'])->name('search.result');

// ... (your existing routes for the main site)


// --- ADMIN ROUTES ---
Route::prefix('admin')
     ->name('admin.')
     ->middleware('auth')
     ->group(function () {
    
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    Route::get('/add', function () { 
        return "This is the page to ADD new products."; 
    })->name('add');

    // UPDATE the /view route to point to the new controller method
    Route::get('/view', [AdminController::class, 'viewProducts'])->name('view');
    
    // ADD the /fetch route for our AJAX calls
    Route::post('/fetch', [AdminController::class, 'fetchProducts'])->name('fetch');

    // Routes for adding products
Route::get('/add', [AdminController::class, 'showAddForm'])->name('add'); // Shows the form
Route::post('/add', [AdminController::class, 'storeProduct'])->name('add.store'); // Handles form submission

Route::get('/products/{product}/edit', [AdminController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [AdminController::class, 'update'])->name('products.update');

    // ADD THIS ROUTE FOR DELETING
    Route::delete('/products/{product}', [AdminController::class, 'destroy'])->name('products.destroy');

});

use App\Http\Controllers\Auth\AuthController;

// --- AUTHENTICATION ROUTES ---

// Registration Routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Login Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');