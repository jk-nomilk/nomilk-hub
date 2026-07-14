@props([
    'label'        => null,
    'icon'         => null,
    'instruction'  => null,
    'iconTrailing' => null,
    'suffix'       => null,
    'layout'       => 'stacked',
    'error'        => null,
])
@php
    $inputClass = "h-10 w-full px-5 border [:where(&)]:bg-surface-raised [:where(&)]:text-content placeholder:text-content/40 text-sm shadow-xs shadow-slate-950/5 rounded-xl corner-squircle focus-within:outline-4";
    $inputClass .= $error
        ? " border-rose-500 [:where(&)]:border-b-rose-600 bg-rose-600/5 focus-within:outline-rose-600/15 focus-within:border-rose-500"
        : " border-border [:where(&)]:border-b-border-strong focus-within:bg-emerald-600/5 focus-within:outline-emerald-600/15 focus-within:border-emerald-600";
    if ($icon) {
        $inputClass .= " ps-10";
    }
    if ($iconTrailing || $suffix) {
        $inputClass .= " pe-10";
    }
@endphp

<x-inputs.wrapper :label="$label" :instruction="$instruction" :layout="$layout" :error="$error" :required="$attributes->has('required')" :name="$attributes->get('name')">
    <div class="relative block group/input w-full">
        <input {{ $attributes->merge(['id' => $attributes->get('name')])->class($inputClass) }} />
        @if ($icon)
            <div class="flex items-center text-content/40 absolute top-0 bottom-0 left-0 ps-4 pointer-events-none">
                @svg($icon, 'size-4')
            </div>
        @endif
        @if ($iconTrailing)
            <div class="flex items-center text-content/40 absolute top-0 bottom-0 right-0 pe-4 pointer-events-none">
                @svg($iconTrailing, 'size-4')
            </div>
        @elseif ($suffix)
            <div class="flex items-center text-content/40 text-sm absolute top-0 bottom-0 right-0 pe-4 pointer-events-none">
                {{ $suffix }}
            </div>
        @endif
    </div>
</x-inputs.wrapper>