@props([
    'align' => 'left',
    'size' => 'md',
])
@php
    $sizeClass = match ($size) {
        'sm' => 'min-w-36 max-w-42',
        'lg' => 'min-w-56 max-w-72',
        'xl' => 'min-w-72 max-w-96',
        '2xl' => 'min-w-96',
        default => 'min-w-42 max-w-56',
    };
    $alignClass = $align === 'right' ? 'anchored-bottom-span-left' : 'anchored-bottom-span-right';
@endphp

<div class="flex [anchor-scope:all]" x-data="{ open: false }" @click.outside="open = false">
    <div
        class="flex anchor/trigger rounded-xl corner-squircle"
        :class="{ 'bg-zinc-100': open }"
        @click="open = !open"
    >
        {{ $trigger }}
    </div>

    <div
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
        {{ $attributes->class([
            "anchored/trigger $alignClass top-anchor-bottom try-flip-x z-50 mt-2 p-1 bg-white border border-zinc-200 rounded-xl corner-squircle shadow-md $sizeClass",
        ]) }}
    >
        {{ $slot }}
    </div>
</div>
