@php
    $site = request()->route('site');
    $allSites = \App\Support\Breadcrumbs::allSites();
    $activeSite = collect($allSites)->firstWhere('label', $site)
        ?? ['label' => $site, 'color' => 'sky-600', 'icon_url' => null];
@endphp
<x-layouts.app :breadcrumbs="[
    \App\Support\Breadcrumbs::navSegment($navItems, 'sites.index'),
    \App\Support\Breadcrumbs::siteSegment($activeSite['label'], route('sites.show', $activeSite['label']), $activeSite['color'], $activeSite['icon_url'], $allSites),
]">
    @push('subnav')
        <x-subnavs.site />
    @endpush
    @isset($left)
        <x-slot:left>{{ $left }}</x-slot:left>
    @endisset
    {{ $slot }}
</x-layouts.app>
