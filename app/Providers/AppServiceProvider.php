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
            ['label' => 'Dashboard',   'route' => 'dashboard',     'icon' => 'heroicon-o-squares-2x2',       'icon_color' => 'zinc-800'],
            ['label' => 'Sites',       'route' => 'sites.index',   'icon' => 'heroicon-o-server-stack',      'icon_color' => 'orange-600'],
            ['label' => 'Recipes',     'route' => 'recipes.index', 'icon' => 'heroicon-o-command-line',      'icon_color' => 'violet-600'],
            ['label' => 'Maintenance', 'route' => 'maintenance',   'icon' => 'heroicon-o-wrench-screwdriver', 'icon_color' => 'amber-600'],
            ['label' => 'Customers',   'route' => 'customers',     'icon' => 'heroicon-o-users',             'icon_color' => 'blue-600'],
            ['label' => 'Accounts',    'route' => 'accounts.index', 'icon' => 'heroicon-o-user-group',        'icon_color' => 'teal-600'],
            ['label' => 'Settings',    'route' => 'settings',      'icon' => 'heroicon-o-cog-6-tooth',       'icon_color' => 'zinc-600'],
        ]);
    }
}
