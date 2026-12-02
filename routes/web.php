<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConferenceController;
use App\Http\Controllers\AuthenticationController;

Route::get('/app', function () {
    return view('layout.app');
});

//Route::get('/', function() {
//    return view('layout.test');
//});

Route::prefix('login')->group(function () {

    Route::get('/', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/', [AuthenticationController::class, 'login'])->name('login.submit');

});

Route::post('/logout', [AuthenticationController::class, 'logout'])->name('logout.submit');

Route::get('/list', [ConferenceController::class, 'index']);


Route::prefix('conferences')->group(function () {

    Route::get('/', [ConferenceController::class, 'index']);

    Route::get('/create', function () {
        return view('conferences.create');
    })->middleware('auth');

    Route::post('/create/', [ConferenceController::class, 'store'])->middleware('auth');

    Route::get('/{id}', [ConferenceController::class, 'show'])->whereNumber('id')->middleware('auth');

    Route::prefix('/{id}')->group(function () {

        Route::get('/edit', [ConferenceController::class, 'edit'])->whereNumber('id')->middleware('auth');

        Route::patch('/', [ConferenceController::class, 'update'])->whereNumber('id')->middleware('auth');

        Route::delete('/edit', [ConferenceController::class, 'destroy'])->whereNumber('id')->middleware('auth');
    });
});

Route::get('/egg', function () {
    return view('layout.test');
});
