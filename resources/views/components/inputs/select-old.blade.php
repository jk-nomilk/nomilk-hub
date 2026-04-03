@props([
    'options' => [],
    'placeholder' => 'Select an option',
    'icon' => null,
])
@php
    $triggerClass = "h-12 w-full pe-12 px-5 border border-gray-200 border-b-gray-300/80 bg-white text-gray-800 shadow-xs shadow-gray-950/5 rounded-xl corner-squircle cursor-pointer flex items-center text-sm";
    if ($icon) {
        $triggerClass .= " ps-12";
    }
@endphp
<div
    class="w-full relative block"
    x-data="{
        open: false,
        selected: null,
        selectedLabel: null,
        select(value, label) {
            this.selected = value;
            this.selectedLabel = label;
            this.open = false;
        }
    }"
    @click.outside="open = false"
>
    <input type="hidden" {{ $attributes->only('name') }} x-bind:value="selected" />

    <button
        type="button"
        class="{{ $triggerClass }}"
        x-bind:class="open ? 'outline outline-emerald-600 border-emerald-600' : ''"
        @click="open = !open"
    >
        <span
            x-text="selectedLabel ?? '{{ $placeholder }}'"
            x-bind:class="selectedLabel ? 'text-gray-800' : 'text-gray-400'"
        ></span>
    </button>

    @if ($icon)
        <div class="flex items-center text-gray-800 absolute top-0 bottom-0 left-0 ps-4 pointer-events-none">
            @svg($icon, 'size-4')
        </div>
    @endif

    <div class="flex items-center text-gray-400 absolute top-0 bottom-0 right-0 pe-4 pointer-events-none transition-transform" x-bind:class="open ? 'rotate-180' : ''">
        @svg('heroicon-m-chevron-down', 'size-4')
    </div>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="absolute top-full left-0 right-0 mt-1.5 bg-white border border-gray-200 border-b-gray-300/80 rounded-xl corner-squircle shadow-xs shadow-gray-950/5 z-50 overflow-hidden py-1"
    >
        @foreach ($options as $value => $label)
            <button
                type="button"
                class="w-full text-left px-4 py-2.5 text-sm text-gray-800 hover:bg-gray-50 flex items-center justify-between gap-2"
                @click="select('{{ $value }}', '{{ $label }}')"
            >
                {{ $label }}
                <span x-show="selected === '{{ $value }}'">@svg('heroicon-m-check', 'size-4 text-emerald-600')</span>
            </button>
        @endforeach
    </div>
</div>