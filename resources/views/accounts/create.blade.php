<x-layouts.app centered :breadcrumbs="[
    \App\Support\Breadcrumbs::navSegment($navItems, 'accounts.index'),
    ['label' => 'New Account', 'url' => route('accounts.create'), 'icon' => null, 'icon_color' => 'zinc-400', 'siblings' => null],
]">
    @push('subnav')
        <x-subnavs.top-level />
    @endpush
    <h1 class="font-medium text-2xl mb-6">New Account</h1>

    <livewire:accounts.create-account />
</x-layouts.app>
