@props([
    'label'       => null,
    'description' => null,
])

<div class="flex items-center gap-6">
    <div class="w-full shrink">
        @if ($label)
            <div class="block font-medium text-sm text-zinc-800">{{ $label }}</div>
        @endif
        @if ($description)
            <p class="text-sm text-zinc-500 mt-0.5">{{ $description }}</p>
        @endif
    </div>
    <div class="flex grow sm:justify-end justify-start items-center max-w-64 w-full">
        {{ $slot }}
    </div>
</div>
