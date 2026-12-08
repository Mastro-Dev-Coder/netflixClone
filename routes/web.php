<?php

use App\Http\Controllers\Admin\AdController;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\MovieController as AdminMovie;
use App\Http\Controllers\Admin\PageController as AdminPage;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscription;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\InstallerController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\MovieListController;
use App\Http\Controllers\PageController as FrontPageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// Installer Routes
Route::prefix('install')->name('installer.')->group(function () {
    Route::get('/', [InstallerController::class, 'index'])->name('index');
    Route::get('/{step}', [InstallerController::class, 'step'])->name('step');
    Route::post('/step', [InstallerController::class, 'postStep'])->name('postStep');
    Route::post('/test-db', [InstallerController::class, 'testDatabase'])->name('testDb');
    Route::post('/install', [InstallerController::class, 'install'])->name('install');
    Route::get('/complete', [InstallerController::class, 'complete'])->name('complete');
    Route::get('/status', [InstallerController::class, 'status'])->name('status');
});

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

// Frontend Routes
Route::middleware(['auth'])->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/', [MovieController::class, 'index'])->name('home');
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/series', [MovieController::class, 'series'])->name('series');
    Route::get('/movies', [MovieController::class, 'movies'])->name('movies');
    Route::get('/trending', [MovieController::class, 'trending'])->name('trending');
    Route::get('/mylist', [MovieController::class, 'mylist'])->name('mylist');
    Route::get('/search', [MovieController::class, 'search'])->name('search');
    Route::get('/watch/{movie:slug}', [MovieController::class, 'watch'])->name('watch');
    Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions');
    Route::post('/subscriptions/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscriptions.subscribe');

    // Movie List Routes
    Route::post('/movie-list/add', [MovieListController::class, 'addToList'])->name('movie-list.add');
    Route::get('/movie-list/check/{movieId}', [MovieListController::class, 'checkStatus'])->name('movie-list.check');
    Route::get('/my-list', [MovieListController::class, 'myList'])->name('my-list');
    Route::get('/liked', [MovieListController::class, 'liked'])->name('liked');
    
    // Reviews Route
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

// Admin Routes
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::resource('movies', AdminMovie::class);
    Route::get('movies/import', [AdminMovie::class, 'importView'])->name('movies.importView');
    Route::post('movies/import', [AdminMovie::class, 'import'])->name('movies.import');
    Route::get('movies/export', [AdminMovie::class, 'export'])->name('movies.export');
    Route::get('movies/search-omdb', [ImportController::class, 'searchOmdb'])->name('movies.searchOmdb');
    Route::get('movies/get-omdb-details', [ImportController::class, 'getOmdbDetails'])->name('movies.getOmdbDetails');
    Route::resource('categories', AdminCategory::class);
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('settings/email', [SettingsController::class, 'email'])->name('settings.email');
    Route::put('settings/email', [SettingsController::class, 'updateEmail'])->name('settings.updateEmail');
    Route::post('settings/email/test', [SettingsController::class, 'testEmail'])->name('settings.testEmail');
    Route::get('settings/seo', [SettingsController::class, 'seo'])->name('settings.seo');
    Route::put('settings/seo', [SettingsController::class, 'updateSeo'])->name('settings.updateSeo');
    Route::get('settings/social', [SettingsController::class, 'social'])->name('settings.social');
    Route::put('settings/social', [SettingsController::class, 'updateSocial'])->name('settings.updateSocial');
    Route::get('settings/design', [SettingsController::class, 'design'])->name('settings.design');
    Route::put('settings/design', [SettingsController::class, 'updateDesign'])->name('settings.updateDesign');
    Route::get('import', [ImportController::class, 'index'])->name('import.index');
    Route::post('import', [ImportController::class, 'import'])->name('import.store');
    Route::post('import/keys', [ImportController::class, 'saveApiKeys'])->name('import.saveKeys');
    Route::get('import/search', [ImportController::class, 'search'])->name('import.search');
    Route::resource('users', UserController::class);
    Route::resource('subscriptions', AdminSubscription::class);
    Route::resource('pages', AdminPage::class);
    Route::resource('ads', AdController::class);
    Route::post('ads/{ad}/toggle', [AdController::class, 'toggle'])->name('ads.toggle');
    Route::get('ads/{ad}/click', [AdController::class, 'click'])->name('ads.click');
});

// Auth & Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Password Update Route
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    // Email Verification Routes
    Route::get('verify-email', [EmailVerificationPromptController::class, '__invoke'])->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])->middleware('signed')->name('verification.verify');
    Route::post('verification/send', [EmailVerificationNotificationController::class, '__invoke'])->name('verification.send');
});

// Public page routes (for legal pages) - must be last
Route::get('/{slug}', [FrontPageController::class, 'show']);
