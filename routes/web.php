<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/alumni', function () {
    return view('alumni');
});

Route::get('/anggota', function () {
    return view('anggota_aslab');
});

Route::get('/dashboard-aslab', function () {
    return view('dashboard_aslab');
});

Route::get('/dashboard-admin', function () {
    return view('dashboard_admin');
});