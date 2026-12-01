<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConferenceController;
use App\Http\Controllers\AuthenticationController;

Route::get('/app', function() {
    return view('layout.app');
});

Route::get('/', function() {
    return view('layout.test');
});

Route::prefix('login')->group(function() {
    Route::get('/', function() {
        return view('auth.login');
    })->name('login');

    Route::post('/', [AuthenticationController::class, 'login'])->name('login.submit');

});

Route::post('/logout', [AuthenticationController::class, 'logout'])->name('logout.submit');

Route::get('/list', [ConferenceController::class, 'index']);

Route::prefix('conferences')->group(function() {
    Route::get('/', [ConferenceController::class, 'index']);


    Route::get('/create', function() {
        return view('conferences.create');
    });

    Route::post('/create/', [ConferenceController::class, 'store']);

    Route::get('/{id}', [ConferenceController::class, 'show'])->whereNumber('id');

    Route::prefix('/{id}')->whereNumber('id')->group(function() {

        Route::patch('/edit', function() {
//            return view ('conferences.conference');
        });

        Route::post('/create', function() {
//            return view('conferences.conference');
        });

        Route::delete('/', function() {

        });
    });
});

Route::get('/test', function() {
    return view('layout.test');
});
