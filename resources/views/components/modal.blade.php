@props([
    'open'     => 'open',
    'title'    => null,
    'maxWidth' => 'max-w-md',
    'padding'  => true,
])

<template x-teleport="body">
    <div
        x-show="{{ $open }}"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center"
    >
        {{-- Backdrop --}}
        <div
            x-show="{{ $open }}"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-black/30 backdrop-blur-xs"
            @click="{{ $open }} = false"
        ></div>

        {{-- Panel --}}
        <div
            x-show="{{ $open }}"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-1"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-1"
            class="relative w-full {{ $maxWidth }} rounded-2xl corner-squircle shadow-xl bg-zinc-50 p-1 outline outline-border/50"
        >
            <div class="border border-zinc-300 bg-white rounded-2xl corner-squircle {{ $padding ? 'p-6' : '' }}">
                @if ($title)
                    <h3 class="font-medium text-zinc-900 mb-4">{{ $title }}</h3>
                @endif
                {{ $slot }}
            </div>
        </div>
    </div>
</template>
