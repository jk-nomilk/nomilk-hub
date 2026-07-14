@props(['variant' => 'subtle'])

<div {{ $attributes->class([
    'flex items-center h-10 rounded-xl p-1 gap-0.5',
    'bg-zinc-100' => $variant === 'subtle',
    'bg-white border border-zinc-200' => $variant === 'default',
]) }}>
    {{ $slot }}
</div>
