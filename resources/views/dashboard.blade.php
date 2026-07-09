<x-layouts.app :breadcrumbs="[\App\Support\Breadcrumbs::navSegment($navItems)]">
    @push('subnav')
        <x-subnavs.top-level />
    @endpush
    <livewire:dashboard />
</x-layouts.app>
