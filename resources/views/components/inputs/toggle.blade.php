@props([
    'label'       => null,
    'instruction' => null,
    'layout'      => 'stacked',
    'error'       => null,
])

<x-inputs.wrapper :label="$label" :instruction="$instruction" :layout="$layout" :error="$error" :required="$attributes->has('required')" :name="$attributes->get('name')">
    <div class="inline-grid items-center w-12 relative isolate before:block before:w-full before:h-3 before:transition-colors before:duration-200 before:bg-zinc-100 has-checked:before:bg-emerald-600 before:rounded-2xl before:corner-squircle before:row-start-1 before:col-start-1 group/input">
        <input type="checkbox" {{ $attributes->merge(['id' => $attributes->get('name')]) }} class="peer absolute inset-0 z-5 w-full h-full bg-transparent appearance-none cursor-pointer">
        <div class="size-7 bg-white outline outline-zinc-200 rounded-2xl corner-squircle row-start-1 col-start-1 transition-transform duration-400 ease-lazy peer-checked:translate-x-5"></div>
    </div>
</x-inputs.wrapper>
