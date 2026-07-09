@php
    $site = request()->route('site');

    $navItems = [
        ['label' => 'Logs',      'icon' => 'heroicon-o-document-text', 'route' => 'sites.monitoring',           'pattern' => 'sites.monitoring'],
        ['label' => 'Observers', 'icon' => 'heroicon-o-eye',           'route' => 'sites.monitoring-observers', 'pattern' => 'sites.monitoring-observers'],
    ];
@endphp

<h1 class="font-semibold text-xl mb-6">Monitoring</h1>
<nav>
    <ul class="space-y-0.5 text-sm font-medium">
        @foreach ($navItems as $item)
            <li>
                <a
                    href="{{ route($item['route'], $site) }}"
                    wire:navigate
                    class="flex items-center gap-x-2 px-3 py-2 rounded-xl corner-squircle {{ request()->routeIs($item['pattern']) ? 'bg-zinc-100 text-content' : 'text-content/60 hover:bg-zinc-100 hover:text-content' }}"
                >
                    @svg($item['icon'], 'size-4')
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
