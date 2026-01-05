<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
->middleware(['auth', 'verified'])
->name('home');

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

Route::get('/email/verify', function () {
    return view('auth.verify-email'); // dùng view verify-email.blade.php có sẵn
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect('/home')->with('message', 'Email đã được xác thực thành công!');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', 'Link xác thực đã được gửi lại!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::get('/verify-code', [VerifyCodeController::class, 'show'])
    ->middleware('auth')
    ->name('verification.notice');

Route::post('/verify-code/send', [VerifyCodeController::class, 'send'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('verification.send');

Route::post('/verify-code', [VerifyCodeController::class, 'verify'])
    ->middleware('auth')
    ->name('verification.verify');