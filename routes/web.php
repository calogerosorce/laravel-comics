<?php

use Illuminate\Support\Facades\Route;

Route::get('/comics', function () {
    return view('home');
})->name("comics");

Route::get('/shops', function () {
    return view('shops');
})->name("shops");
