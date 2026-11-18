<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/chi-siamo', function () {
    return view('about-us');
})->name('about');

Route::get('/contatti', function () {
    return view('contatti');
})->name('contatti');
