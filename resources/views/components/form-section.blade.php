@props([
    'heading'     => null,
    'description' => null,
])

<x-panel :padding="false" class="overflow-hidden dbg-zinc-50">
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
    <div class="[&>*]:px-6 [&>*]:py-5 divide-y divide-border">
        {{ $slot }}
    </div>
    @if (isset($footer) && $footer->isNotEmpty())
        {{ $footer }}
    @endif
</x-panel>
