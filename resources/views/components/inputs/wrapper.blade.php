@props([
    'label'       => null,
    'instruction' => null,
    'layout'      => 'stacked',
    'align'       => 'start',
    'error'       => null,
])

@if ($layout === 'inline')
    <div class="flex {{ $align === 'center' ? 'items-center' : 'items-start' }} gap-6">
        <label class="w-full shrink">
            @if ($label)
                <div class="block font-medium text-sm text-zinc-800">{{ $label }}</div>
            @endif
            @if ($instruction)
                <p class="text-sm text-zinc-500 mt-0.5">{{ $instruction }}</p>
            @endif
        </label>
        <div class="flex grow sm:justify-end justify-start items-center max-w-64 w-full">
            <div class="w-full">
                {{ $slot }}
                @if ($error)
                    <p class="mt-1.5 text-sm text-rose-600">{{ $error }}</p>
                @endif
            </div>
        </div>
    </div>
@else
    <div>
        @if ($label)
            <label class="block font-medium text-sm text-zinc-800 mb-1.5">{{ $label }}</label>
        @endif
        @if ($instruction)
            <p class="text-sm text-zinc-500 mb-1.5">{{ $instruction }}</p>
        @endif
        {{ $slot }}
        @if ($error)
            <p class="mt-1.5 text-sm text-rose-600">{{ $error }}</p>
        @endif
    </div>
@endif
