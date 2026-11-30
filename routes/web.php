<?php

use Illuminate\Support\Facades\Route;

Route::get('/app', function() {
    return view('layout.app');
});

Route::prefix('login')->group(function() {
    Route::get('/', function() {
        return view('auth.login');
    });

    Route::post('/', function() {
        //return redirect()->route('conferences.list'); //conference list
    });

});

Route::post('/logout', function() {
    return view ('conferences.conference');
});

Route::prefix('conferences')->group(function() {
    Route::get('/', function() {
        return view('conferences.list');
    });

    Route::get('/create', function() {
        return view('conferences.conference');
    });

    Route::post('/create', function() {
       return view('conferences.conference');

    });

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
