<?php

use App\Models\Site;
use App\Models\SiteUpdateRun;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/sites/create', function () {
        return view('sites.create');
    })->name('sites.create');

    Route::get('/sites', fn () => view('sites.index'))->name('sites.index');

    Route::prefix('/sites/{site}')->name('sites.')->group(function () {
        Route::get('/', fn (string $site) => view('sites.show', compact('site')))->name('show');
        Route::get('/server', fn (string $site) => view('sites.server', compact('site')))->name('server');
        Route::get('/server/php', fn (string $site) => view('sites.server-php', compact('site')))->name('server-php');
        Route::get('/server/database', fn (string $site) => view('sites.database', compact('site')))->name('server-database');
        Route::get('/env', fn (string $site) => view('sites.env', compact('site')))->name('env');
        Route::get('/server/workers', fn (string $site) => view('sites.server-workers', compact('site')))->name('server-workers');
        Route::get('/wordpress', fn (string $site) => view('sites.wordpress', compact('site')))->name('wordpress');
        Route::get('/wordpress/plugins', fn (string $site) => view('sites.wordpress-plugins', compact('site')))->name('wordpress-plugins');
        Route::get('/wordpress/search-replace', fn (string $site) => view('sites.wordpress-search-replace', compact('site')))->name('wordpress-search-replace');
        Route::get('/deployments', fn (string $site) => view('sites.deployments', compact('site')))->name('deployments');
        Route::get('/deployments/script', fn (string $site) => view('sites.deployment-script', compact('site')))->name('deployment-script');
        Route::get('/monitoring', fn (string $site) => view('sites.monitoring', compact('site')))->name('monitoring');
        Route::get('/monitoring/observers', fn (string $site) => view('sites.observers', compact('site')))->name('monitoring-observers');
        Route::get('/logs', fn (string $site) => redirect()->route('sites.monitoring', $site));
        Route::get('/backups', fn (string $site) => view('sites.backups', compact('site')))->name('backups');
        Route::get('/server/domains', fn (string $site) => view('sites.domains', compact('site')))->name('server-domains');
        Route::get('/observers', fn (string $site) => redirect()->route('sites.monitoring-observers', $site));
        Route::get('/maintenance', function (string $site) {
            $siteModel = Site::where('domain', $site)->firstOrFail();
            $runs = $siteModel->updateRuns()->with('logs')->latest('started_at')->get();

            return view('sites.maintenance', compact('site', 'siteModel', 'runs'));
        })->name('site-maintenance');
        Route::get('/maintenance/auto-update', fn (string $site) => view('sites.maintenance-auto-update', compact('site')))->name('site-maintenance-auto-update');
        Route::get('/maintenance/runs/{run}', function (string $site, SiteUpdateRun $run) {
            $siteModel = Site::where('domain', $site)->firstOrFail();
            abort_if($run->site_id !== $siteModel->id, 404);
            $logs = $run->logs()->orderBy('type')->get();

            return view('sites.maintenance-run', compact('site', 'siteModel', 'run', 'logs'));
        })->name('site-maintenance-run');
        Route::get('/settings', fn (string $site) => view('sites.settings', compact('site')))->name('site-settings');
        Route::get('/settings/notes', fn (string $site) => view('sites.notes', compact('site')))->name('site-notes');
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

    Route::get('/plans', function () {
        return view('plans');
    })->name('plans');

    Route::get('/accounts', function () {
        return view('accounts.index');
    })->name('accounts.index');

    Route::get('/accounts/create', function () {
        return view('accounts.create');
    })->name('accounts.create');

    Route::get('/accounts/{account}', function (User $account) {
        if ($account->is(auth()->user())) {
            return redirect()->route('account');
        }

        return view('accounts.show', compact('account'));
    })->name('accounts.show');

    Route::get('/settings', function () {
        return view('settings');
    })->name('settings');

    Route::get('/forge', fn () => view('forge'));
    Route::get('/new-forge', fn () => view('new-forge'));
    Route::get('/new-forge-2', fn () => view('new-forge-2'));

    Route::get('/account', function () {
        return view('account');
    })->name('account');

    Route::get('/extension/connect', function (Request $request) {
        return view('extension.connect', ['extId' => $request->query('ext_id')]);
    })->name('extension.connect');

    Route::get('/account/security', function () {
        return view('account-security');
    })->name('account.security');

    Route::get('/account/notifications', function () {
        return view('account-notifications');
    })->name('account.notifications');
});

require __DIR__.'/auth.php';
