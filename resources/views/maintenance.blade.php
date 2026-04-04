<x-layouts.app :breadcrumbs="[\App\Support\Breadcrumbs::navSegment($navItems)]">
@push('subnav')
    <x-subnavs.top-level />
@endpush
    <h1 class="font-medium text-2xl">Maintenance</h1>
</x-layouts.app>
