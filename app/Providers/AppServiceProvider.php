<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::share('navItems', [
            ['label' => 'Dashboard',   'route' => 'dashboard',      'activePattern' => 'dashboard',      'icon' => 'heroicon-o-squares-2x2',        'icon_color' => 'zinc-800'],
            ['label' => 'Sites',       'route' => 'sites.index',   'activePattern' => 'sites.*',        'icon' => 'heroicon-o-server-stack',       'icon_color' => 'orange-600'],
            ['label' => 'Maintenance', 'route' => 'maintenance',   'activePattern' => 'maintenance',    'icon' => 'heroicon-o-wrench-screwdriver', 'icon_color' => 'amber-600'],
            ['label' => 'Customers',   'route' => 'customers',     'activePattern' => 'customers',      'icon' => 'heroicon-o-users',              'icon_color' => 'blue-600'],
            ['label' => 'Accounts',    'route' => 'accounts.index', 'activePattern' => 'accounts.*',   'icon' => 'heroicon-o-user-group',         'icon_color' => 'teal-600'],
        ]);
    }
}
