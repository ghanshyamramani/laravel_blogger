<?php

// use App\Http\Controllers\Auth\ForgotController;
// use App\Http\Controllers\Auth\LoginController;
// use App\Http\Controllers\Auth\ResetController;
// use App\Http\Controllers\Auth\SignupController;
// use App\Http\Controllers\Auth\verifyController;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\Auth\UserController;
use App\Http\Controllers\ErrorController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});



Route::view('/404', '404.index')->name('404.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [UserController::class, 'login'])->name('auth.login');
    Route::post('/login', [UserController::class, 'loginPost'])->name('auth.login.post');
    
    Route::get('/signup', [UserController::class, 'signup'])->name('auth.signup');
    Route::post('/signup', [UserController::class, 'signupPost'])->name('auth.signup.post');

    Route::get('/forgot', [UserController::class, 'forgot'])->name('auth.forgot');
    Route::get('/reset', [UserController::class, 'reset'])->name('auth.reset');
    
    Route::get('/verify', [UserController::class, 'verify'])->name('auth.verify');
    Route::post('/verify', [UserController::class, 'verifyConfirm'])->name('auth.verify.confirm');
});

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('pages.home');
    Route::get('/contacts', [ContactController::class, 'index'])->name('pages.contacts');
    Route::get('/blogs', [BlogController::class, 'index'])->name('pages.blogs.index');
    Route::get('/posts', [PostController::class, 'index'])->name('pages.posts.index');
    Route::get('/categories', [CategoryController::class, 'index'])->name('pages.categories.index');

   
    Route::post('/logout', [UserController::class, 'logout'])->name('auth.logout');
    
});


