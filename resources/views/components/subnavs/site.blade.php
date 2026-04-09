@php
    $site = request()->route('site');
    $items = [
        ['label' => 'Overview',     'route' => 'sites.show'],
        ['label' => 'Deployments',  'route' => 'sites.deployments'],
        ['label' => 'Logs',         'route' => 'sites.logs'],
        ['label' => 'Backups',      'route' => 'sites.backups'],
        ['label' => 'Domains',      'route' => 'sites.domains'],
        ['label' => 'Observers',    'route' => 'sites.observers'],
        ['label' => 'Maintenance',  'route' => 'sites.site-maintenance'],
        ['label' => 'Settings',     'route' => 'sites.site-settings'],
    ];
    $active = collect($items)->search(fn ($item) => request()->routeIs($item['route'])) ?? 0;
@endphp

<x-subnav :items="$items" :active="$active" :routeParam="$site">
    <x-button icon="si-wordpress">Log In</x-button>
</x-subnav>
