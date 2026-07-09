@props([
    'items'       => [],
    'active'      => 0,
    'routeParam'  => null,
    'indicator'   => 'bg-zinc-800',
])

<div class="flex items-center gap-2 text-sm border-t border-t-zinc-950/10 pl-2 pr-4">
    <nav class="mr-auto overflow-x-auto scrollbar-none" x-data="{ active: {{ $active }} }">
        <ul class="flex relative font-medium text-zinc-500 whitespace-nowrap">
            <div class="anchored/menu-active absolute bottom-0 left-anchor-left right-anchor-right h-0.5 {{ $indicator }} mx-4 duration-200"></div>
            @foreach($items as $i => $item)
                <li class="py-3">
                    <a
                        href="{{ $routeParam ? route($item['route'], $routeParam) : route($item['route']) }}"
                        wire:navigate
                        class="flex px-4 py-2 hover:bg-zinc-100 hover:text-zinc-600 rounded-xl corner-squircle"
                        :class="{ 'anchor/menu-active text-zinc-950': active === {{ $i }} }"
                        @click="active = {{ $i }}"
                    >{{ $item['label'] }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
    {{ $slot }}
</div>
