@php
    $site = request()->route('site');
    $activeSite = collect(\App\Support\Breadcrumbs::allSites())->firstWhere('label', $site)
        ?? ['label' => $site, 'color' => 'sky-600'];
@endphp
<x-layouts.app :breadcrumbs="[
    \App\Support\Breadcrumbs::navSegment($navItems, 'sites.index'),
    \App\Support\Breadcrumbs::siteSegment($activeSite['label'], route('sites.show', $activeSite['label']), $activeSite['color'], \App\Support\Breadcrumbs::allSites()),
]">
    @push('subnav')
        <x-subnavs.site />
    @endpush
    {{ $slot }}
</x-layouts.app>
