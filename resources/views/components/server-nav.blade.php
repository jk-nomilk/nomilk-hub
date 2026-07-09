@php
    $site = request()->route('site');
    $siteModel = \App\Models\Site::where('domain', $site)->first();
    $isBedrock = $siteModel && str_contains($siteModel->type ?? '', 'bedrock');

    $navItems = [
        ['label' => 'General',  'icon' => 'heroicon-o-server',       'route' => 'sites.server',        'pattern' => 'sites.server'],
        ['label' => 'Workers',  'icon' => 'heroicon-o-cpu-chip',     'route' => 'sites.server-workers', 'pattern' => 'sites.server-workers'],
        ['label' => 'Database', 'icon' => 'heroicon-o-circle-stack', 'route' => 'sites.database',       'pattern' => 'sites.database'],
        ...($isBedrock ? [['label' => 'Env', 'icon' => 'heroicon-o-code-bracket', 'route' => 'sites.env', 'pattern' => 'sites.env']] : []),
        ['label' => 'Domains',  'icon' => 'heroicon-o-globe-alt',    'route' => 'sites.domains',        'pattern' => 'sites.domains'],
    ];
@endphp

<h1 class="font-semibold text-xl mb-6">Server</h1>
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
