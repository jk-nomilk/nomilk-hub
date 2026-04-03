@props([
    'label'        => null,
    'icon'         => null,
    'instruction'  => null,
    'iconTrailing' => null,
    'layout'       => 'stacked',
])
@php
    $inputClass = "h-10 w-full px-5 border border-border [:where(&)]:border-b-border-strong [:where(&)]:bg-surface-raised [:where(&)]:text-content placeholder:text-content/40 shadow-xs shadow-slate-950/5 rounded-xl corner-squircle focus-within:bg-emerald-600/5 focus-within:outline-4 focus-within:outline-emerald-600/15 focus-within:border-emerald-600";
    if ($icon) {
        $inputClass .= " ps-10";
    }
    if ($iconTrailing) {
        $inputClass .= " pe-10";
    }
@endphp

@if ($layout === 'inline')
    <div class="grid grid-cols-[14rem_1fr] items-start gap-6">
        <div class="pt-2">
            @if ($label)
                <label class="block font-medium text-sm text-zinc-800">{{ $label }}</label>
            @endif
            @if ($instruction)
                <p class="text-sm text-zinc-500 mt-0.5">{{ $instruction }}</p>
            @endif
        </div>
        <div class="relative block group/input">
            <input {{ $attributes->class($inputClass) }} />
            @if ($icon)
                <div class="flex items-center text-content/40 absolute top-0 bottom-0 left-0 ps-4 pointer-events-none">
                    @svg($icon, 'size-4')
                </div>
            @endif
            @if ($iconTrailing)
                <div class="flex items-center text-content/40 absolute top-0 bottom-0 right-0 pe-4 pointer-events-none">
                    @svg($iconTrailing, 'size-4')
                </div>
            @endif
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
        <div class="relative block group/input">
            <input {{ $attributes->class($inputClass) }} />
            @if ($icon)
                <div class="flex items-center text-content/40 absolute top-0 bottom-0 left-0 ps-4 pointer-events-none">
                    @svg($icon, 'size-4')
                </div>
            @endif
            @if ($iconTrailing)
                <div class="flex items-center text-content/40 absolute top-0 bottom-0 right-0 pe-4 pointer-events-none">
                    @svg($iconTrailing, 'size-4')
                </div>
            @endif
        </div>
    </div>
@endif