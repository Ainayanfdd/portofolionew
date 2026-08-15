<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

/*
|--------------------------------------------------------------------------
| Document Management Project
|--------------------------------------------------------------------------
*/

Route::get('/projects/document-management', function () {
    return view('projects.document-management');
})->name('projects.document-management');

Route::get('/projects/geoportal-mobile', function () {
    return view('projects.geoportal-mobile');
})->name('projects.geoportal-mobile');

Route::get('/projects/book-rental', function () {
    return view('projects.book-rental');
})->name('projects.book-rental');

Route::get('/projects/laporaja', function () {
    return view('projects.laporaja');
})->name('projects.laporaja');