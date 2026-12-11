<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\Auth\PasswordController;
Route::middleware('guest')->group(function () {
    Route::get('/login',[SessionController::class,'create'])->name('login');
    Route::get('/login/student',[SessionController::class,'student'])->name('login.student');
    Route::get('/login/admin',[SessionController::class,'admin'])->name('login.admin');
    Route::post('/login/student',[SessionController::class,'store'])->middleware('throttle:5,1')->name('login.student.store');
    Route::post('/login/admin',[SessionController::class,'store'])->middleware('throttle:5,1')->name('login.admin.store');
    Route::post('/login',[SessionController::class,'store'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/forgot-password',[PasswordController::class,'forgot'])->name('password.request');
    Route::post('/forgot-password',[PasswordController::class,'send'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}',[PasswordController::class,'reset'])->name('password.reset');
    Route::post('/reset-password',[PasswordController::class,'update'])->middleware('throttle:5,1')->name('password.update');
});
Route::post('/logout',[SessionController::class,'destroy'])->middleware('auth')->name('logout');

require __DIR__.'/eduvelis-passwords.php';
