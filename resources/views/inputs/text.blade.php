@props([
    'label' => null,
    'icon' => null,
    'iconTrailing' => null,
])
@php
    $class = "h-12 w-full px-5 border border-border [:where(&)]:border-b-border-strong [:where(&)]:bg-surface-raised [:where(&)]:text-content placeholder:text-content/40 shadow-xs shadow-slate-950/5 rounded-xl corner-squircle focus-within:bg-emerald-600/5 focus-within:outline-4 focus-within:outline-emerald-600/15 focus-within:border-emerald-600";
    if ($icon) {
        $class .= " ps-12";
    }
    if ($iconTrailing) {
        $class .= " pe-12";
    }
@endphp
<div>
    @if ($label)
        <label class="block font-medium text-content/50 mb-2">{{ $label }}</label>
    @endif
    <div class="w-full relative block group/input">
        <input {{ $attributes->class($class) }} />
        @if ($icon)
            <div class="flex items-center text-content/40 absolute top-0 bottom-0 left-0 ps-4">
                @svg($icon, 'size-4')
            </div>
        @endif
        @if ($iconTrailing)
            <div class="flex items-center text-content/40 absolute top-0 bottom-0 right-0 pe-4">
                @svg($iconTrailing, 'size-4')
            </div>
        @endif
    </div>
</div>
