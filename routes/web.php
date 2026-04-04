<?php

use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/sites/create', function () {
        return view('sites.create');
    })->name('sites.create');

    Route::get('/sites/site-a', function () {
        return view('sites.show');
    })->name('sites.show');

    Route::get('/sites', function () {
        return view('sites.index');
    })->name('sites.index');

    Route::get('/sites/{site}', function (string $site) {
        return view('sites.show', ['site' => $site]);
    })->name('sites.show');

    Route::get('/recipes', function () {
        return view('recipes.index');
    })->name('recipes.index');

    Route::get('/maintenance', function () {
        return view('maintenance');
    })->name('maintenance');

    Route::get('/customers', function () {
        return view('customers');
    })->name('customers');

    Route::get('/settings', function () {
        return view('settings');
    })->name('settings');

    Route::get('/forge', fn () => view('forge'));
    Route::get('/new-forge', fn () => view('new-forge'));
    Route::get('/new-forge-2', fn () => view('new-forge-2'));

    Route::get('/account', function () {
        return view('account');
    })->name('account');

    Route::get('/account/security', function () {
        return view('account-security');
    })->name('account.security');
});

require __DIR__.'/auth.php';
