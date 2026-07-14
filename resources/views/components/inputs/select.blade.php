@props([
    'label'             => null,
    'instruction'       => null,
    'layout'            => 'stacked',
    'error'             => null,
    'options'           => [],
    'placeholder'       => 'Select an option',
    'icon'              => null,
    'multiple'          => false,
    'search'            => false,
    'searchPlaceholder' => 'Search...',
    'allowNull'         => false,
    'default'           => null,
])

@php
    $anchorName = '--select-' . uniqid();
    $chipsClass = $icon ? '' : 'px-2';
    $defaultClass = $icon ? '' : 'px-5';
    $useSlot = $slot->isNotEmpty();
    $normalizedOptions = $useSlot ? [] : collect($options)->map(function ($opt) {
        if (is_array($opt)) {
            $iconHtml = isset($opt['icon']) ? svg($opt['icon'], 'size-4 shrink-0')->toHtml() : '';
            return ['html' => $iconHtml . e($opt['label']), 'label' => $opt['label']];
        }
        return ['html' => e($opt), 'label' => $opt];
    })->toArray();
@endphp

<x-inputs.wrapper :label="$label" :instruction="$instruction" :layout="$layout" :error="$error" :required="$attributes->has('required')" :name="$attributes->get('name')">
    <div
        x-modelable="selected"
        {{ $attributes->whereStartsWith('wire:model') }}
        class="w-full"
        x-data="{
            open: false,
            multiple: {{ $multiple ? 'true' : 'false' }},
            allowNull: {{ $allowNull ? 'true' : 'false' }},
            search: {{ $search ? 'true' : 'false' }},
            query: '',
            optionsMap: {{ Js::from($normalizedOptions) }},
            selected: {{ Js::from($default ?? ($multiple ? [] : null)) }},
            init() {
                this.$el.querySelectorAll('[data-option-value]').forEach(el => {
                    this.optionsMap[el.dataset.optionValue] = {
                        html: el.innerHTML.trim(),
                        label: el.dataset.optionLabel || el.textContent.trim(),
                    };
                });
            },
            toggle(value) {
                if (this.multiple) {
                    const i = this.selected.indexOf(value);
                    i === -1 ? this.selected.push(value) : this.selected.splice(i, 1);
                } else {
                    this.selected = (this.allowNull && this.selected === value) ? null : value;
                    this.open = false;
                }
                this.$nextTick(() => this.$dispatch('select-changed', this.selected));
            },
            isSelected(value) {
                return this.multiple ? this.selected.includes(value) : this.selected === value;
            },
            get filteredOptions() {
                if (!this.search || this.query === '') return Object.entries(this.optionsMap);
                const q = this.query.toLowerCase();
                return Object.entries(this.optionsMap).filter(([, opt]) => opt.label.toLowerCase().includes(q));
            },
            get triggerHtml() {
                if (this.multiple || !this.selected) return null;
                return this.optionsMap[this.selected]?.html ?? this.selected;
            },
        }"
        @click.outside="open = false"
        @keydown.escape.window="open = false; query = ''"
    >
        @if ($useSlot)
            <div class="hidden" aria-hidden="true">{{ $slot }}</div>
        @endif

        <div class="w-full relative block group/input">

            @if ($multiple)
                <template x-for="value in selected" :key="value">
                    <input type="hidden" name="{{ $attributes->get('name') }}[]" :value="value" />
                </template>
            @else
                <input type="hidden" name="{{ $attributes->get('name') }}" :value="selected" />
            @endif

            <button
                type="button"
                id="{{ $attributes->get('name') }}"
                style="anchor-name: {{ $anchorName }}"
                class="flex flex-wrap items-center gap-1.5 min-h-10 w-full pe-10 py-2 border [:where(&)]:border-border [:where(&)]:border-b-border-strong [:where(&)]:bg-surface-raised text-left text-content text-sm shadow-xs shadow-slate-950/5 rounded-xl corner-squircle cursor-pointer focus:outline-4 focus:outline-emerald-600/15 focus:border-emerald-600 focus:bg-emerald-600/5 {{ $icon ? 'ps-10' : '' }}"
                :class="[
                    (multiple && selected.length > 0) ? '{{ $chipsClass }}' : '{{ $defaultClass }}',
                    open ? 'bg-emerald-600/5 outline-4 outline-emerald-600/15 border-emerald-600' : '',
                ]"
                @click="open = !open; if (open) $nextTick(() => $refs.searchInput?.focus())"
            >
                <template x-for="value in selected" :key="value">
                    <span
                        x-show="multiple"
                        class="inline-flex items-center gap-1 bg-content/4 border border-border text-content text-xs font-medium rounded-md px-3 py-1.5 shrink-0 cursor-pointer hover:bg-content/8"
                        x-text="optionsMap[value]?.label ?? value"
                        @click.stop="toggle(value)"
                    ></span>
                </template>

                <span x-show="!multiple || selected.length === 0" class="flex items-center gap-2">
                    <span x-show="!triggerHtml" class="text-content/40">{{ $placeholder }}</span>
                    <span x-show="triggerHtml" x-html="triggerHtml" class="flex items-center gap-2"></span>
                </span>
            </button>

            @if ($icon)
                <div class="flex items-center text-content/40 absolute top-0 bottom-0 left-0 ps-4 pointer-events-none">
                    @svg($icon, 'size-4')
                </div>
            @endif

            <div class="flex items-center gap-1 text-content/40 absolute top-0 bottom-0 right-0 pe-4">
                <button
                    x-show="allowNull && selected"
                    x-cloak
                    type="button"
                    class="hover:text-content cursor-pointer"
                    @click.stop="selected = null"
                >
                    <x-heroicon-m-x-mark class="size-4" />
                </button>
                <div class="pointer-events-none">
                    <x-heroicon-m-chevron-down class="size-5" />
                </div>
            </div>

            <div
                x-show="open"
                x-cloak
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                style="position-anchor: {{ $anchorName }}"
                class="anchored-bottom-center fixed w-anchor try-flip-y mt-1.5 bg-surface-raised border border-border border-b-border-strong rounded-xl corner-squircle shadow-xs shadow-slate-950/5 z-50 flex flex-col"
            >
                @if ($search)
                    <div class="relative shrink-0">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-6">
                            <x-heroicon-m-magnifying-glass class="size-4 text-content/40" />
                        </div>
                        <input
                            type="text"
                            x-model="query"
                            x-ref="searchInput"
                            placeholder="{{ $searchPlaceholder }}"
                            class="w-full text-content placeholder:text-content/40 border-b border-border outline-none py-3 pl-14 caret-emerald-600 bg-transparent"
                            @click.stop
                        />
                    </div>
                @endif

                <div class="flex flex-col gap-y-1 max-h-52 overflow-auto p-2">
                    <template x-for="[value, opt] in filteredOptions" :key="value">
                        <button
                            type="button"
                            class="w-full font-medium text-sm text-left text-content py-2 px-4 hover:bg-content/5 focus:bg-emerald-600/5 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 rounded-xl corner-squircle cursor-pointer flex items-center justify-between gap-2"
                            :class="{ 'bg-content/5': isSelected(value) }"
                            @click="toggle(value)"
                        >
                            <span class="flex items-center gap-2" x-html="opt.html"></span>
                            <x-heroicon-m-check class="size-4 text-emerald-600 shrink-0" x-show="isSelected(value)" />
                        </button>
                    </template>

                    <p x-show="filteredOptions.length === 0" class="text-sm text-content/40 text-center py-3">
                        No results found
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-inputs.wrapper>
