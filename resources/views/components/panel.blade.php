@props([
    'span'    => 1,
    'heading' => null,
    'padding' => true,
])
@php
    $spanClass = match ((int)$span) {
        4 => 'col-span-4',
        3 => 'col-span-3',
        2 => 'col-span-2',
        default => 'col-span-1',
    };
    $class = "$spanClass border border-border [:where(&)]:border-b-border-strong [:where(&)]:bg-surface rounded-2xl shadow-xs shadow-zinc-950/5 corner-squircle";
    if ($padding) {
        $class .= ' p-6';
    }
@endphp
<div {{ $attributes->class($class) }}>
    <div class="flex items-start justify-between">
        @if ($heading)
            <h2 class="font-medium text-lg text-zinc-800">{{ $heading }}</h2>
        @endif
    </div>
    {{ $slot }}
</div>
