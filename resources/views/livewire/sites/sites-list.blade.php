<div>
    @php
        $statusConfig = [
            'active'   => ['dot' => 'bg-emerald-500', 'text' => 'text-emerald-700', 'bg' => 'bg-emerald-50', 'label' => 'Active'],
            'inactive' => ['dot' => 'bg-zinc-400',    'text' => 'text-zinc-500',    'bg' => 'bg-zinc-100',   'label' => 'Inactive'],
        ];
        $typeConfig = [
            'wordpress'    => ['label' => 'WordPress',    'icon' => 'si-wordpress'],
            'wp-orion'     => ['label' => 'WP Orion',     'icon' => 'si-wordpress'],
            'bedrock-sage' => ['label' => 'Bedrock/Sage', 'icon' => 'si-roots'],
        ];
    @endphp

    {{-- Toolbar --}}
    <div class="flex items-center mb-4">
        <div class="flex-1">
            <div class="relative max-w-xs">
                <x-heroicon-o-magnifying-glass class="size-4 text-zinc-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input
                    wire:model.live.debounce.150ms="search"
                    type="text"
                    placeholder="Search sites…"
                    class="w-full h-10 pl-9 pr-4 text-sm bg-white border border-zinc-200 rounded-xl corner-squircle focus:outline-none focus:border-zinc-400"
                />
            </div>
        </div>

        <x-tabs variant="default">
            @foreach (['' => 'All', 'active' => 'Active', 'inactive' => 'Inactive'] as $value => $label)
                <x-tabs.item variant="default" :active="$status === $value" wire:click="$set('status', '{{ $value }}')">
                    {{ $label }}
                    <span class="ml-1 text-xs opacity-50">{{ $value === '' ? $counts->sum() : $counts->get($value, 0) }}</span>
                </x-tabs.item>
            @endforeach
        </x-tabs>

        <div class="flex-1 flex justify-end">
            <x-button href="{{ route('sites.create') }}" icon="heroicon-o-plus" variant="primary">New Site</x-button>
        </div>
    </div>

    {{-- Sites list --}}
    <div class="bg-white border border-zinc-200 rounded-2xl corner-squircle overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-zinc-200 text-zinc-500 font-medium">
                    <th class="text-left px-6 py-4 w-px"></th>
                    <th class="text-left py-4 pr-12">
                        <button wire:click="sort('domain')" class="flex items-center gap-1.5 hover:text-zinc-700 cursor-pointer">
                            Site
                            @if ($sortBy === 'domain')
                                <x-heroicon-m-chevron-up-down class="size-3.5 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" />
                            @else
                                <x-heroicon-m-chevron-up-down class="size-3.5 opacity-30" />
                            @endif
                        </button>
                    </th>
                    <th class="text-left w-px pr-12 whitespace-nowrap"></th>
                    <th class="text-left w-px pr-12 whitespace-nowrap">
                        <button wire:click="sort('type')" class="flex items-center gap-1.5 hover:text-zinc-700 cursor-pointer">
                            Type
                            @if ($sortBy === 'type')
                                <x-heroicon-m-chevron-up-down class="size-3.5 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" />
                            @else
                                <x-heroicon-m-chevron-up-down class="size-3.5 opacity-30" />
                            @endif
                        </button>
                    </th>
                    <th class="text-left w-px pr-12 whitespace-nowrap">
                        <button wire:click="sort('php_version')" class="flex items-center gap-1.5 hover:text-zinc-700 cursor-pointer">
                            PHP
                            @if ($sortBy === 'php_version')
                                <x-heroicon-m-chevron-up-down class="size-3.5 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" />
                            @else
                                <x-heroicon-m-chevron-up-down class="size-3.5 opacity-30" />
                            @endif
                        </button>
                    </th>
                    <th class="text-right w-px px-6 whitespace-nowrap">
                        <button wire:click="sort('status')" class="flex items-center gap-1.5 hover:text-zinc-700 cursor-pointer ml-auto">
                            Status
                            @if ($sortBy === 'status')
                                <x-heroicon-m-chevron-up-down class="size-3.5 {{ $sortDirection === 'asc' ? 'rotate-180' : '' }}" />
                            @else
                                <x-heroicon-m-chevron-up-down class="size-3.5 opacity-30" />
                            @endif
                        </button>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($sites as $site)
                    @php $status = $statusConfig[$site->status] ?? $statusConfig['inactive']; @endphp
                    <tr class="group hover:bg-zinc-50 transition-colors">
                        <td class="pl-6 py-4 w-px">
                            @if ($site->iconUrl())
                                <img src="{{ $site->iconUrl() }}" class="size-9 rounded-xl corner-squircle object-cover shrink-0">
                            @else
                                <div class="flex items-center justify-center size-9 rounded-xl corner-squircle text-white font-medium text-sm shrink-0" style="background-color: var(--color-{{ $site->color }})">
                                    {{ strtoupper($site->domain[0]) }}
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <a href="{{ route('sites.show', $site->domain) }}" class="block">
                                <span class="font-medium text-zinc-900">{{ $site->domain }}</span>
                            </a>
                        </td>
                        <td class="pr-12 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <x-button size="sm" icon="heroicon-o-globe-alt">Visit</x-button>
                                <x-button size="sm" icon="heroicon-o-arrow-down-tray" variant="primary">Deploy</x-button>
                            </div>
                        </td>
                        <td class="pr-12 py-4 text-zinc-500 whitespace-nowrap">
                            @if ($site->type && isset($typeConfig[$site->type]))
                                <div class="flex items-center gap-1.5">
                                    @svg($typeConfig[$site->type]['icon'], 'size-3.5 shrink-0')
                                    {{ $typeConfig[$site->type]['label'] }}
                                </div>
                            @endif
                        </td>
                        <td class="pr-12 py-4 text-zinc-500 whitespace-nowrap">
                            {{ $site->php_version }}
                        </td>
                        <td class="pr-6 py-4 text-right whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 font-medium px-2 py-0.5 rounded-full {{ $status['bg'] }} {{ $status['text'] }}">
                                <span class="size-1.5 rounded-full {{ $status['dot'] }}"></span>
                                {{ $status['label'] }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-sm text-zinc-400">
                            No sites found matching "{{ $search }}".
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($sites->hasPages())
        <div class="mt-4">
            {{ $sites->links() }}
        </div>
    @endif
</div>
