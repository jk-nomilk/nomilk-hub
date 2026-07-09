@props(['active' => false, 'variant' => 'subtle'])

<button {{ $attributes->merge(['type' => 'button'])->class([
    'px-3 py-2 text-sm font-medium rounded-lg transition-all cursor-pointer',
    'bg-white text-zinc-900 shadow-xs' => $active && $variant === 'subtle',
    'bg-zinc-100 text-zinc-900' => $active && $variant === 'default',
    'text-zinc-500 hover:text-zinc-700' => ! $active,
]) }}>
    {{ $slot }}
</button>
