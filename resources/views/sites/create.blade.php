<x-layouts.app centered :breadcrumbs="[
    \App\Support\Breadcrumbs::navSegment($navItems, 'sites.index'),
    ['label' => 'New Site', 'url' => route('sites.create'), 'icon' => null, 'icon_color' => 'zinc-400', 'siblings' => null],
]">
    @push('subnav')
        <x-subnavs.top-level />
    @endpush
    <h1 class="font-medium text-2xl mb-6">New Site</h1>

    <livewire:sites.create-site />
</x-layouts.app>