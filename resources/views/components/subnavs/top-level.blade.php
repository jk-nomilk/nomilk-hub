@php
    $items = [
        1 => ['label' => 'Dashboard', 'route' => 'dashboard'],
        2 => ['label' => 'Sites',     'route' => 'sites.index'],
        3 => ['label' => 'Recipes',   'route' => 'recipes.index'],
        4 => ['label' => 'Settings',  'route' => 'settings'],
    ];
    $active = collect($items)->search(fn ($item) => request()->routeIs($item['route'])) ?? 1;
@endphp

<div class="flex items-center gap-2 text-sm border-t border-t-zinc-950/10 pl-2 pr-4">
    <nav class="mr-auto">
        <ul class="flex relative font-medium text-zinc-500" x-data="{ active: {{ $active }} }">
            <div class="anchored/menu-active absolute bottom-0 left-anchor-left right-anchor-right h-0.5 bg-blue-950 mx-4 duration-200"></div>
            @foreach($items as $i => $item)
                <li class="py-3">
                    <a href="{{ route($item['route']) }}" class="flex px-4 py-2 hover:bg-zinc-100 hover:text-zinc-600 rounded-xl corner-squircle" :class="{ 'anchor/menu-active text-zinc-950': active === {{ $i }} }" @click="active = {{ $i }}">{{ $item['label'] }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
</div>
