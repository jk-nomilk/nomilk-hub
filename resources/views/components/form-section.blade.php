@props([
    'heading'     => null,
    'description' => null,
])
<div class="border border-border bg-surface rounded-2xl corner-squircle shadow-xs shadow-slate-950/5 overflow-hidden">
    @if ($heading || $description)
        <div class="px-6 py-5 border-b border-border">
            @if ($heading)
                <h3 class="font-medium text-zinc-900">{{ $heading }}</h3>
            @endif
            @if ($description)
                <p class="text-sm text-zinc-500 mt-0.5">{{ $description }}</p>
            @endif
        </div>
    @endif
    <div class="divide-y divide-zinc-100 [&>*]:px-6 [&>*]:py-5">
        {{ $slot }}
    </div>
</div>