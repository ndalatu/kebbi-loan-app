<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ApproverController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LoanOfficerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RepaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/login'));

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Applicant routes
Route::middleware(['auth', 'role:applicant'])->prefix('applicant')->name('applicant.')->group(function () {
    Route::get('/dashboard', [ApplicantController::class, 'dashboard'])->name('dashboard');
    Route::get('/apply', [ApplicantController::class, 'create'])->name('create');
    Route::post('/apply', [ApplicantController::class, 'store'])->name('store');
    Route::get('/applications/{loan}', [ApplicantController::class, 'show'])->name('show');
    Route::get('/notifications', [ApplicantController::class, 'notifications'])->name('notifications');
});

// Loan Officer routes
Route::middleware(['auth', 'role:loan_officer'])->prefix('officer')->name('officer.')->group(function () {
    Route::get('/dashboard', [LoanOfficerController::class, 'dashboard'])->name('dashboard');
    Route::get('/applications/{loan}', [LoanOfficerController::class, 'show'])->name('show');
    Route::post('/applications/{loan}/recommend', [LoanOfficerController::class, 'recommend'])->name('recommend');
    Route::post('/applications/{loan}/reject', [LoanOfficerController::class, 'reject'])->name('reject');
});

// Approver / Manager routes
Route::middleware(['auth', 'role:approver'])->prefix('approver')->name('approver.')->group(function () {
    Route::get('/dashboard', [ApproverController::class, 'dashboard'])->name('dashboard');
    Route::get('/applications/{loan}', [ApproverController::class, 'show'])->name('show');
    Route::post('/applications/{loan}/approve', [ApproverController::class, 'approve'])->name('approve');
    Route::post('/applications/{loan}/reject', [ApproverController::class, 'reject'])->name('reject');
    Route::post('/applications/{loan}/disburse', [ApproverController::class, 'disburse'])->name('disburse');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::post('/users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');

    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');

    Route::get('/applications', [AdminController::class, 'applications'])->name('applications');
    Route::get('/applications/{loan}', [AdminController::class, 'showApplication'])->name('applications.show');
});

// Shared repayment routes (any authenticated role, access checked in controller)
Route::middleware('auth')->group(function () {
    Route::get('/loans/{loan}/repayment', [RepaymentController::class, 'show'])->name('repayment.show');
    Route::post('/repayment-schedules/{schedule}/pay', [RepaymentController::class, 'recordPayment'])->name('repayment.pay');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
