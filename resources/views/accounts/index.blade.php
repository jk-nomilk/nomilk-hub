<x-layouts.app :breadcrumbs="[\App\Support\Breadcrumbs::navSegment($navItems)]">
    @push('subnav')
        <x-subnavs.top-level />
    @endpush

    {{-- Toolbar --}}
    <div class="flex items-center gap-3 mb-4">
        <div class="relative flex-1 max-w-xs">
            <x-heroicon-o-magnifying-glass class="size-4 text-zinc-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
            <input type="text" placeholder="Search accounts…" class="w-full pl-9 pr-4 py-2 text-sm bg-white border border-zinc-200 rounded-xl corner-squircle focus:outline-none focus:border-zinc-400" />
        </div>
        <div class="ml-auto flex items-center gap-2">
            <x-button icon="heroicon-o-plus" variant="primary">New Account</x-button>
        </div>
    </div>

    {{-- Accounts list --}}
    <div class="bg-white border border-zinc-200 rounded-2xl corner-squircle overflow-hidden">
        <ul class="divide-y divide-zinc-100">
            <li class="flex items-center gap-4 px-6 py-4 text-sm text-zinc-400">
                No accounts yet.
            </li>
        </ul>
    </div>
</x-layouts.app>