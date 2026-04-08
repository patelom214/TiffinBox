<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminController;

// ─── Public Routes ────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ─── Auth Routes ─────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',[AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',[AuthController::class, 'login'])->name('login.post');
    Route::get('/register',[AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');

    // Password Reset
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout',[AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── User Routes ──────────────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard',[DashboardController::class, 'userDashboard'])->name('user.dashboard');
    Route::get('/profile',[UserController::class,'profile'])->name('user.profile');
    Route::post('/profile',[UserController::class,'updateProfile'])->name('user.profile.update');

    // Plans
    Route::get('/plans',[PlanController::class, 'index'])->name('plans.index');
    Route::get('/plans/{plan}/subscribe', fn(\App\Models\Plan $plan) => view('plans.subscribe', compact('plan')))->name('plans.subscribe');
    Route::post('/plans/{plan}/subscribe',[PlanController::class, 'subscribe'])->name('plans.subscribe.post');
    Route::patch('/subscriptions/{subscription}/cancel',[PlanController::class, 'cancel'])->name('subscriptions.cancel');
    Route::patch('/subscriptions/{subscription}/pause',[PlanController::class, 'pause'])->name('subscriptions.pause');
    Route::patch('/subscriptions/{subscription}/resume',[PlanController::class, 'resume'])->name('subscriptions.resume');

    // My Subscriptions & Meals
    Route::get('/my-subscriptions',[UserController::class, 'mySubscriptions'])->name('user.subscriptions');
    Route::get('/meal-selections',[UserController::class, 'mealSelections'])->name('user.meal-selections');
    Route::patch('/meal/{mealSelection}/skip',[UserController::class, 'skipMeal'])->name('meal.skip');
    Route::patch('/meal/{mealSelection}/unskip',[UserController::class, 'unskhipMeal'])->name('meal.unskip');

    // Payments & Wallet
    Route::get('/payments',[UserController::class, 'paymentHistory'])->name('user.payments');
    Route::get('/wallet',[UserController::class, 'walletTopup'])->name('wallet.index');
    Route::post('/wallet/add',[UserController::class, 'addWallet'])->name('wallet.add');
});

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::middleware(['auth',\App\Http\Middleware\AdminMiddleware::class])
    ->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard',[DashboardController::class, 'adminDashboard'])->name('dashboard');

        // Plans CRUD
        Route::get('/plans',[AdminController::class, 'plans'])->name('plans');
        Route::get('/plans/create',[AdminController::class, 'createPlan'])->name('plans.create');
        Route::post('/plans',[AdminController::class, 'storePlan'])->name('plans.store');
        Route::get('/plans/{plan}/edit',[AdminController::class, 'editPlan'])->name('plans.edit');
        Route::put('/plans/{plan}',[AdminController::class, 'updatePlan'])->name('plans.update');
        Route::delete('/plans/{plan}',[AdminController::class, 'deletePlan'])->name('plans.delete');

        // Meals CRUD
        Route::get('/meals',[AdminController::class, 'meals'])->name('meals');
        Route::get('/meals/create',[AdminController::class, 'createMeal'])->name('meals.create');
        Route::post('/meals',[AdminController::class, 'storeMeal'])->name('meals.store');
        Route::get('/meals/{meal}/edit',[AdminController::class, 'editMeal'])->name('meals.edit');
        Route::put('/meals/{meal}', [AdminController::class, 'updateMeal'])->name('meals.update');
        Route::delete('/meals/{meal}',[AdminController::class, 'deleteMeal'])->name('meals.delete');

        // Users
        Route::get('/users',[AdminController::class, 'users'])->name('users');
        Route::patch('/users/{user}/toggle',[AdminController::class, 'toggleUser'])->name('users.toggle');

        // Subscriptions
        Route::get('/subscriptions',[AdminController::class, 'subscriptions'])->name('subscriptions');

        // Weekly Menu
        Route::get('/weekly-menu',[AdminController::class, 'weeklyMenu'])->name('weekly-menu');
        Route::post('/weekly-menu',[AdminController::class, 'storeWeeklyMenu'])->name('weekly-menu.store');

        // Reports
        Route::get('/reports',[AdminController::class, 'reports'])->name('reports');

        // Payments verification
        Route::get('/payments',[AdminController::class, 'payments'])->name('payments');
        Route::patch('/payments/{payment}/approve',[AdminController::class, 'approvePayment'])->name('payments.approve');
        Route::patch('/payments/{payment}/reject',[AdminController::class, 'rejectPayment'])->name('payments.reject');
    });
