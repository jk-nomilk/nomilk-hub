@props([
    'span' => 1,
    'heading' => null
])
@php
    $spanClass = match ((int)$span) {
        4 => 'col-span-4',
        3 => 'col-span-3',
        2 => 'col-span-2',
        default => 'col-span-1',
    };
    $class = "$spanClass border border-border border-b-border-strong bg-surface rounded-2xl shadow-xs shadow-slate-950/5 corner-squircle p-6 dark:shadow-none";
@endphp
<div {{ $attributes->class($class) }}>
    <div class="flex items-start justify-between">
        @if ($heading)
            <h2 class="font-medium text-lg text-content-strong">{{ $heading }}</h2>
        @endif
    </div>
    {{ $slot }}
</div>
