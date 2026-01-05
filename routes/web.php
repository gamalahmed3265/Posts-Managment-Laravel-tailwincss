<?php

use App\Http\Controllers\PhoneController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.welcome');
});   

// Route::controller(PostsController::class)->group(function () {
//     Route::get('/posts', 'index')->name('posts.index');
//     Route::get('/posts/create', 'createPost')->name('posts.create');
//     Route::post('/posts/insert', 'insertPost')->name('posts.insert');
//     Route::get('/posts/{id}/edit', 'editPost')->name('posts.edit');
//     Route::post('/posts/{id}/update', 'updatePost')->name('posts.update');
//     Route::get('/posts/{id}', 'deletePost')->name('posts.delete');
//     Route::get('/posts/delete/all', 'deleteAllPost')->name('posts.delete-all');
// });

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
    });

Route::get("user-profile",UserProfileController::class,);


Route::resource("phone",PhoneController::class);
