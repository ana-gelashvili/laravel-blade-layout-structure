<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('pages.home');
})-> name('home');

Route::get('/gallery', function () {
    return view('pages.gallery');
})-> name('gallery');

Route::get('/contact', function () {
    return view('pages.contact');
})-> name('contact');

Route::get('/portfolio', function () {
    return view('pages.portfolio');
})-> name('portfolio');

