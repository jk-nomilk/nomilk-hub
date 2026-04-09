<?php

use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/sites/create', function () {
        return view('sites.create');
    })->name('sites.create');

    Route::get('/sites', function () {
        return view('sites.index');
    })->name('sites.index');

    Route::prefix('/sites/{site}')->name('sites.')->group(function () {
        Route::get('/', fn (string $site) => view('sites.show', compact('site')))->name('show');
        Route::get('/deployments', fn (string $site) => view('sites.deployments', compact('site')))->name('deployments');
        Route::get('/logs', fn (string $site) => view('sites.logs', compact('site')))->name('logs');
        Route::get('/backups', fn (string $site) => view('sites.backups', compact('site')))->name('backups');
        Route::get('/domains', fn (string $site) => view('sites.domains', compact('site')))->name('domains');
        Route::get('/observers', fn (string $site) => view('sites.observers', compact('site')))->name('observers');
        Route::get('/maintenance', fn (string $site) => view('sites.maintenance', compact('site')))->name('site-maintenance');
        Route::get('/settings', fn (string $site) => view('sites.settings', compact('site')))->name('site-settings');
    });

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

    Route::get('/account/notifications', function () {
        return view('account-notifications');
    })->name('account.notifications');
});

require __DIR__.'/auth.php';
