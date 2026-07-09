@props([
    'icon'  => null,
    'label' => null,
    'color' => 'emerald-600',
])
<div {{ $attributes->class('flex items-center justify-center size-6 text-white text-xs rounded-xl corner-squircle shrink-0') }} style="background-color: var(--color-{{ $color }})">
    @if ($label)
        {{ strtoupper(substr($label, 0, 1)) }}
    @elseif ($icon)
        @svg($icon, 'size-3.5')
    @endif
</div>
