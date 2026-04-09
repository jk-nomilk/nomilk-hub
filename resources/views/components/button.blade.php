@props([
    'href' => null,
    'icon' => null,
    'iconTrailing' => null,
    'disabled' => false,
    'size' => 'default',
    'variant' => 'default',
    'loadingTarget' => null,
])
@php
    $iconOnly = $slot->isEmpty();
    $sizeClass = match ($size) {
        'xs' => $iconOnly ? 'size-6 text-xs' : 'h-6 text-xs px-3',
        'sm' => $iconOnly ? 'size-8 text-sm' : 'h-8 text-sm px-4',
        default => $iconOnly ? 'size-10 text-sm' : 'h-10 text-sm px-5',
    };

    $base = 'border border-border border-b-border-strong bg-surface-raised hover:bg-surface-tint shadow-xs shadow-slate-950/5 dark:shadow-none';
    $variantClass = match ($variant) {
        'danger'        => 'bg-rose-600 hover:bg-rose-700 [:where(&)]:text-white',
        'danger-text'   => "$base [:where(&)]:text-rose-600",
        'success'       => 'bg-emerald-600 hover:bg-emerald-700 [:where(&)]:text-white',
        'success-text'  => "$base [:where(&)]:text-emerald-600",
        'primary'       => 'bg-content-strong hover:bg-content-strong/80 [:where(&)]:text-surface',
        'primary-text'  => "$base [:where(&)]:text-content-strong",
        'filled'        => 'bg-content/10 hover:bg-content/20 [:where(&)]:text-content',
        'ghost'         => 'hover:bg-content/10 [:where(&)]:text-content',
        default         => "$base [:where(&)]:text-content",
    };

    $iconSize = match ($size) {
        'xs' => $iconOnly ? '[:where(&)]:size-3.5' : '[:where(&)]:size-3',
        'sm' => $iconOnly ? '[:where(&)]:size-4' : '[:where(&)]:size-3.5',
        default => $iconOnly ? '[:where(&)]:size-5' : '[:where(&)]:size-4',
    };

    $base = 'inline-flex items-center justify-center gap-2 font-medium whitespace-nowrap rounded-xl corner-squircle cursor-pointer disabled:opacity-75 disabled:cursor-default disabled:pointer-events-none';
    $disabledClass = $disabled ? 'opacity-75 cursor-default pointer-events-none' : '';
    $class = "$base $sizeClass $variantClass $disabledClass";
@endphp

@if ($href)
    <a
        href="{{ $disabled ? null : $href }}"
        aria-disabled="{{ $disabled ? 'true' : 'false' }}"
        {{ $attributes->class($class) }}
    >
        @if ($icon)
            @svg($icon, $iconSize)
        @endif
        {{ $slot }}
        @if ($iconTrailing)
            @svg($iconTrailing, $iconSize)
        @endif
    </a>
@else
    <button {{ $attributes->merge(['type' => 'button'])->class($class) }} @disabled($disabled)>
        @if ($loadingTarget)
            <svg wire:loading wire:target="{{ $loadingTarget }}" class="animate-spin size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            <span wire:loading.remove wire:target="{{ $loadingTarget }}">
                @if ($icon)@svg($icon, $iconSize)@endif
                {{ $slot }}
                @if ($iconTrailing)@svg($iconTrailing, $iconSize)@endif
            </span>
        @else
            @if ($icon)
                @svg($icon, $iconSize)
            @endif
            {{ $slot }}
            @if ($iconTrailing)
                @svg($iconTrailing, $iconSize)
            @endif
        @endif
    </button>
@endif
