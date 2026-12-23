<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('portal', [
        'company' => config('portal.company'),
        'applications' => config('portal.applications'),
    ]);
})->name('portal.home');
