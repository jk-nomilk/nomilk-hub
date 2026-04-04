<x-layouts.app :breadcrumbs="[\App\Support\Breadcrumbs::navSegment($navItems)]">
    @push('subnav')
        <x-subnavs.top-level />
    @endpush
    <x-panel>
        Tester
    </x-panel>
</x-layouts.app>
