<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConferenceController;

Route::get('/app', function() {
    return view('layout.app');
});

Route::get('/', function() {
    return view('layout.test');
});

Route::prefix('login')->group(function() {
    Route::get('/', function() {
        return view('auth.login');
    });

    Route::post('/', function() {

    });

});

Route::post('/logout', function() {
    return view ('conferences.conference');
});

Route::get('/list', [ConferenceController::class, 'index']);

Route::prefix('conferences')->group(function() {
    Route::get('/', [ConferenceController::class, 'index']);


    Route::get('/create', function() {
        return view('conferences.create');
    });

    Route::post('/create/', function() {

        //return conference/{id} naujai sukurto
    });
    Route::get('/{id}', [ConferenceController::class, 'show'])->whereNumber('id');

    Route::prefix('/edit')->group(function() {

        Route::patch('/{id}', function() {
//            return view ('conferences.conference');
        });

        Route::post('/{id}', function() {
//            return view('conferences.conference');
        });

        Route::delete('/{id}', function() {

        });
    });
});

Route::get('/test', function() {
    return view('layout.test');
});
