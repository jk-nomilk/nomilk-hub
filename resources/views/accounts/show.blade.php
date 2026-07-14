<x-layouts.app :breadcrumbs="[
    \App\Support\Breadcrumbs::navSegment($navItems, 'accounts.index'),
    ['label' => $account->name, 'url' => route('accounts.show', $account), 'icon' => null, 'icon_color' => $account->avatar_color ?? 'zinc-600', 'siblings' => null],
]">
    @push('subnav')
        <x-subnavs.top-level />
    @endpush

    <livewire:accounts.update-account :account="$account" />
</x-layouts.app>
