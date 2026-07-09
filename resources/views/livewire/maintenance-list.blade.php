<div>
    @php
        $typeConfig = [
            'core'      => ['label' => 'WordPress','color' => 'text-sky-600 bg-sky-50'],
            'plugin'    => ['label' => 'Plugin',    'color' => 'text-violet-600 bg-violet-50'],
            'mu-plugin' => ['label' => 'MU Plugin', 'color' => 'text-indigo-600 bg-indigo-50'],
            'theme'     => ['label' => 'Theme',     'color' => 'text-pink-600 bg-pink-50'],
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
            <x-tabs.item variant="default" :active="$status === ''" wire:click="$set('status', '')">
                All
                <span class="ml-1 text-xs opacity-50">{{ $counts->total ?? 0 }}</span>
            </x-tabs.item>
            <x-tabs.item variant="default" :active="$status === 'updating'" wire:click="$set('status', 'updating')">
                In Progress
                <span class="ml-1 text-xs opacity-50">{{ $counts->updating ?? 0 }}</span>
            </x-tabs.item>
            <x-tabs.item variant="default" :active="$status === 'updated'" wire:click="$set('status', 'updated')">
                Up to date
                <span class="ml-1 text-xs opacity-50">{{ $counts->updated ?? 0 }}</span>
            </x-tabs.item>
            <x-tabs.item variant="default" :active="$status === 'failed'" wire:click="$set('status', 'failed')">
                Failed
                <span class="ml-1 text-xs opacity-50">{{ $counts->failing ?? 0 }}</span>
            </x-tabs.item>
        </x-tabs>

        <div class="flex-1"></div>
    </div>

    {{-- Table --}}
    <div class="bg-white border border-zinc-200 rounded-2xl corner-squircle overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-zinc-200 text-zinc-500 font-medium">
                    <th class="text-left px-6 py-4 w-px"></th>
                    <th class="text-left py-4 pr-12">
                        <button wire:click="sort('domain')" class="flex items-center gap-1.5 hover:text-zinc-700 cursor-pointer">
                            Site
                            <x-heroicon-m-chevron-up-down class="size-3.5 {{ $sortBy === 'domain' ? '' : 'opacity-30' }}" />
                        </button>
                    </th>
                    <th class="text-left pr-12 whitespace-nowrap">Last updated</th>
                    <th class="text-left pr-12 whitespace-nowrap">What was updated</th>
                    <th class="text-right pr-6 whitespace-nowrap">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($sites as $site)
                    @php
                        $latestRun = $site->latestUpdateRun;
                        $isFailing = $site->failed_count > 0;
                        $isRunning = $site->running_count > 0;

                        if ($isRunning) {
                            $statusDot = 'bg-blue-500 animate-pulse';
                            $statusText = 'text-blue-700';
                            $statusBg = 'bg-blue-50';
                            $statusLabel = 'In Progress';
                        } elseif ($isFailing) {
                            $statusDot = 'bg-red-500';
                            $statusText = 'text-red-700';
                            $statusBg = 'bg-red-50';
                            $statusLabel = 'Failed';
                        } else {
                            $statusDot = 'bg-emerald-500';
                            $statusText = 'text-emerald-700';
                            $statusBg = 'bg-emerald-50';
                            $statusLabel = 'Up to date';
                        }
                    @endphp
                    <tr class="group hover:bg-zinc-50 transition-colors cursor-pointer" onclick="window.location='{{ route('sites.site-maintenance', ['site' => $site->domain]) }}'">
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
                            <span class="font-medium text-zinc-900">{{ $site->domain }}</span>
                        </td>
                        <td class="pr-12 py-4 text-zinc-500 whitespace-nowrap">
                            {{ $latestRun?->completed_at?->diffForHumans() ?? '—' }}
                        </td>
                        <td class="pr-12 py-4">
                            @php
                                $summary = collect([
                                    'core' => [$site->core_count, $typeConfig['core']],
                                    'plugin'    => [$site->plugin_count,    $typeConfig['plugin']],
                                    'mu-plugin' => [$site->mu_plugin_count, $typeConfig['mu-plugin']],
                                ])->filter(fn ($v) => $v[0] > 0);
                            @endphp
                            @if ($summary->isNotEmpty())
                                <div class="flex items-center gap-2 flex-wrap">
                                    @foreach ($summary as $type => [$count, $config])
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium {{ $config['color'] }}">
                                            @if ($type === 'core')
                                                {{ $config['label'] }}
                                            @else
                                                {{ $count }}× {{ $config['label'] }}
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-zinc-400">—</span>
                            @endif
                        </td>
                        <td class="pr-6 py-4 text-right">
                            <span class="inline-flex items-center gap-1.5 font-medium px-2 py-0.5 rounded-full {{ $statusBg }} {{ $statusText }}">
                                <span class="size-1.5 rounded-full {{ $statusDot }}"></span>
                                {{ $statusLabel }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-sm text-zinc-400">
                            No sites found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($sites->hasPages())
        <div class="mt-4">
            {{ $sites->links() }}
        </div>
    @endif
</div>
