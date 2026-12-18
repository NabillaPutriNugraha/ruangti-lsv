<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/preview-mahasiswa', 'preview.mahasiswa');
Route::view('/preview-admin', 'preview.admin');
