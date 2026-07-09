<div>
    @php
        $statusConfig = [
            'active'    => ['dot' => 'bg-emerald-500', 'text' => 'text-emerald-700', 'bg' => 'bg-emerald-50', 'label' => 'Active'],
            'deploying' => ['dot' => 'bg-sky-500',      'text' => 'text-sky-700',     'bg' => 'bg-sky-50',     'label' => 'Deploying'],
            'error'     => ['dot' => 'bg-rose-500',     'text' => 'text-rose-700',    'bg' => 'bg-rose-50',    'label' => 'Error'],
            'inactive'  => ['dot' => 'bg-zinc-400',     'text' => 'text-zinc-500',    'bg' => 'bg-zinc-100',   'label' => 'Inactive'],
        ];
    @endphp

    {{-- Greeting --}}
    <div class="flex items-end justify-between gap-5 mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-zinc-900">{{ $greeting }}, {{ auth()->user()->name }}</h1>
            <p class="text-sm text-zinc-500 mt-1">
                {{ ucfirst(now()->locale('da')->translatedFormat('l \d. j. F')) }}
                · her er status på dine {{ Str::plural('site', $recentSites->count()) }}.
            </p>
        </div>
        <x-button href="{{ route('sites.create') }}" icon="heroicon-o-plus" variant="primary">New Site</x-button>
    </div>

    {{-- Recent sites --}}
    <div class="border border-zinc-200 bg-white rounded-2xl corner-squircle shadow-xs shadow-zinc-950/5 overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4">
            <h2 class="text-sm font-semibold text-zinc-900">Seneste sites</h2>
            <a href="{{ route('sites.index') }}" wire:navigate class="text-xs text-zinc-500 hover:text-zinc-700">Se alle &rarr;</a>
        </div>
        <div class="divide-y divide-zinc-100">
            @forelse ($recentSites as $site)
                @php $status = $statusConfig[$site->status] ?? $statusConfig['inactive']; @endphp
                <a href="{{ route('sites.show', $site->domain) }}" wire:navigate class="flex items-center gap-3 px-5 py-3 hover:bg-zinc-50 transition-colors">
                    @if ($site->iconUrl())
                        <img src="{{ $site->iconUrl() }}" class="size-9 rounded-xl corner-squircle object-cover shrink-0">
                    @else
                        <div class="flex items-center justify-center size-9 rounded-xl corner-squircle text-white font-medium text-sm shrink-0" style="background-color: var(--color-{{ $site->color }})">
                            {{ strtoupper($site->domain[0]) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <div class="text-sm font-medium text-zinc-900 truncate">{{ $site->domain }}</div>
                        <div class="text-xs text-zinc-500">
                            {{ $site->deployed_at ? 'deployet ' . $site->deployed_at->diffForHumans() : 'endnu ikke deployet' }}
                        </div>
                    </div>
                    <span class="ml-auto inline-flex items-center gap-1.5 font-medium px-2 py-0.5 rounded-full text-xs {{ $status['bg'] }} {{ $status['text'] }}">
                        <span class="size-1.5 rounded-full {{ $status['dot'] }}"></span>
                        {{ $status['label'] }}
                    </span>
                </a>
            @empty
                <div class="px-5 py-10 text-center text-sm text-zinc-400">Ingen sites endnu.</div>
            @endforelse
        </div>
    </div>
</div>
