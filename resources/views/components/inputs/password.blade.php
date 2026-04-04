@props([
    'label'       => null,
    'instruction' => null,
    'layout'      => 'stacked',
    'error'       => null,
])

<x-inputs.wrapper :label="$label" :instruction="$instruction" :layout="$layout" :error="$error">
    <div class="relative block group/input" x-data="{ show: false }">
        <input
            {{ $attributes->class([
                "h-10 w-full px-5 pe-10 border [:where(&)]:bg-surface-raised [:where(&)]:text-content placeholder:text-content/40 text-sm shadow-xs shadow-slate-950/5 rounded-xl corner-squircle focus-within:outline-4",
                "border-rose-500 [:where(&)]:border-b-rose-600 bg-rose-600/5 focus-within:outline-rose-600/15 focus-within:border-rose-500" => $error,
                "border-border [:where(&)]:border-b-border-strong focus-within:bg-emerald-600/5 focus-within:outline-emerald-600/15 focus-within:border-emerald-600" => ! $error,
            ]) }}
            :type="show ? 'text' : 'password'"
        />
        <button
            type="button"
            @click="show = !show"
            @mousedown.prevent
            class="flex items-center text-content/40 hover:text-content absolute top-0 bottom-0 right-0 pe-3 cursor-pointer"
        >
            <x-heroicon-o-eye class="size-5" x-show="!show" />
            <x-heroicon-o-eye-slash class="size-5" x-show="show" x-cloak />
        </button>
    </div>
</x-inputs.wrapper>
