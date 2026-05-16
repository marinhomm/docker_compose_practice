<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/info-by-laravel', function () {
    return 'This info comes from Laravel, application running on containers!';
});
