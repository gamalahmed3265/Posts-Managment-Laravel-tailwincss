<?php

use App\Http\Controllers\ImageUpload;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\PhoneController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserProfileController;
use App\Http\Middleware\CheckUser;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});


Route::prefix('imgs')
    ->name('imgs.')
    ->controller(ImageUploadController::class)
    ->group(function () {

        Route::get('/', action: 'index')->name('index');
        Route::get('/upload', 'create')->name('upload.form');
        Route::post('/upload-image', 'store')->name('image.upload');

    });

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::prefix('users')
    ->name('users.')
    ->controller(UserController::class)
    ->group(function () {

        // 🔹 Extra actions (لازم قبل resource)
        Route::get('trashed', 'trashed')->name('trashed');
        Route::get('restore/{id}', 'restore')->name('restore');
        Route::delete('/', 'destroyAll')->name('destroyAll');

        // 🔹 Resource routes
        Route::get('/', 'index')->name('index');
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{users}', 'show')->name('show');
        Route::get('{users}/edit', 'edit')->name('edit');
        Route::put('{users}', 'update')->name('update');
        Route::patch('{users}', 'update');
        Route::delete('{users}', 'destroy')->name('destroy');
        Route::delete('{users}/force-delete', 'forceDestroy')->name('forceDestroy');
    });

// Route::resource("users",UserController::class);
Route::get("users/{id}/phone",[UserController::class,'getUserPhone']);
Route::get("users/{id}/show",[UserController::class,'getUser']);


Route::prefix('posts')
    ->name('posts.')
    ->controller(PostController::class)
    ->group(function () {

        // 🔹 Extra actions (لازم قبل resource)
        Route::get('trashed', 'trashed')->name('trashed');
        Route::get('restore/{id}', 'restore')->name('restore');
        Route::delete('/', 'destroyAll')->name('destroyAll');

        // 🔹 Resource routes
        Route::get('/', 'index')->name('index');
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{post}', 'show')->name('show');
        Route::get('{post}/edit', 'edit')->name('edit');
        Route::put('{post}', 'update')->name('update');
        Route::patch('{post}', 'update');
        Route::delete('{post}', 'destroy')->name('destroy');
        Route::delete('{post}/force-delete', 'forceDestroy')->name('forceDestroy');
    })->middleware('check.user');

Route::get("user-profile",UserProfileController::class,);


Route::resource("phone",PhoneController::class);

Route::get('/test-email', function () {
    Mail::raw('Test email from Laravel', function ($message) {
        $message->to('test@example.com')
                ->subject('Test Email');
    });
    return 'Email sent';
});

require __DIR__.'/auth.php';
