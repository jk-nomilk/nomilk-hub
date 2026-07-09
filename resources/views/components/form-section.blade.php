@props([
    'heading'       => null,
    'headingClass'  => '',
    'description'   => null,
])

<x-panel :padding="false" class="overflow-hidden bg-zinc-50 p-1">
    @if ($heading || $description)
        <div class="px-6 py-5">
            @if ($heading)
                <h3 class="font-medium [:where(&)]:text-zinc-900 {{ $headingClass }}">{{ $heading }}</h3>
            @endif
            @if ($description)
                <p class="text-sm text-zinc-500 mt-0.5">{{ $description }}</p>
            @endif
        </div>
    @endif
    <div class="[&>*]:px-6 [&>*]:py-5 divide-y divide-border border border-zinc-300 bg-white rounded-2xl corner-squircle">
        {{ $slot }}
    </div>
    @if (isset($footer) && $footer->isNotEmpty())
        {{ $footer }}
    @endif
</x-panel>
