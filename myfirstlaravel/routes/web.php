<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('HOME');
    })->name('HOME');

Route::get('/contact', function () {
    return view('CONTACT');
})->name('CONTACT');

Route::get('/aboutme', function () {
    return view('ABOUTME');
})->name('ABOUTME');