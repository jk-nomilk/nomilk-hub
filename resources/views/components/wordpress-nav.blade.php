@php
    $site = request()->route('site');

    $navItems = [
        ['label' => 'Options',        'icon' => 'heroicon-o-cog-6-tooth',       'route' => 'sites.wordpress',          'pattern' => 'sites.wordpress'],
        ['label' => 'Plugins',        'icon' => 'heroicon-o-puzzle-piece',       'route' => 'sites.wordpress-plugins',  'pattern' => 'sites.wordpress-plugins'],
        ['label' => 'Search Replace', 'icon' => 'heroicon-o-magnifying-glass',   'route' => 'sites.wordpress-search-replace', 'pattern' => 'sites.wordpress-search-replace'],
    ];
@endphp

<h1 class="font-semibold text-xl mb-6">WordPress</h1>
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