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
        View::composer(
            ['components.subnavs.top-level', 'components.breadcrumbs'],
            function (\Illuminate\View\View $view) {
                $view->with('navItems', [
                    ['label' => 'Dashboard',   'route' => 'dashboard',   'icon' => 'heroicon-o-squares-2x2'],
                    ['label' => 'Sites',       'route' => 'sites.index', 'icon' => 'heroicon-o-server-stack'],
                    ['label' => 'Recipes',     'route' => 'recipes.index', 'icon' => 'heroicon-o-command-line'],
                    ['label' => 'Maintenance', 'route' => 'maintenance', 'icon' => 'heroicon-o-wrench-screwdriver'],
                    ['label' => 'Customers',   'route' => 'customers',   'icon' => 'heroicon-o-users'],
                    ['label' => 'Settings',    'route' => 'settings',    'icon' => 'heroicon-o-cog-6-tooth'],
                ]);
            }
        );
    }
}
