<x-layouts.app :breadcrumbs="[\App\Support\Breadcrumbs::navSegment($navItems)]">
    @push('subnav')
        <x-subnavs.top-level />
    @endpush

    <livewire:accounts.accounts-list />
</x-layouts.app>
