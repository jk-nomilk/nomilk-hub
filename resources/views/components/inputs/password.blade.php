@props([
    'label'         => null,
    'instruction'   => null,
    'layout'        => 'stacked',
    'error'         => null,
    'showByDefault' => false,
    'strength'      => false,
])

<x-inputs.wrapper :label="$label" :instruction="$instruction" :layout="$layout" :error="$error">
    <div
        x-data="{
            show: {{ $showByDefault ? 'true' : 'false' }},
            score: 0,
            confirmedWeak: false,
            calcStrength(val) {
                @if ($strength)
                let s = 0;
                if (val.length >= 8)           s++;
                if (val.length >= 12)          s++;
                if (/[A-Z]/.test(val))         s++;
                if (/[0-9]/.test(val))         s++;
                if (/[^A-Za-z0-9]/.test(val)) s++;
                this.score = val.length === 0 ? 0 : Math.max(1, s);
                if (this.score >= 3) this.confirmedWeak = false;
                $dispatch('password-strength', { weak: this.isWeak, confirmed: this.confirmedWeak });
                @endif
            },
            get isWeak() { return this.score > 0 && this.score < 3; },
            get strengthLabel() {
                return ['', 'Weak', 'Fair', 'Good', 'Strong', 'Very strong'][this.score] ?? '';
            },
            get strengthColor() {
                return ['', 'bg-red-400', 'bg-orange-400', 'bg-yellow-400', 'bg-emerald-400', 'bg-emerald-500'][this.score] ?? '';
            },
        }"
        x-on:input="calcStrength($event.target.value)"
    >
        <div class="relative block group/input">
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

        @if ($strength)
            <div x-show="score > 0" x-cloak class="mt-2 space-y-1.5">
                <div class="flex gap-1">
                    @foreach (range(1, 5) as $i)
                        <div
                            class="h-1 flex-1 rounded-full transition-colors duration-200"
                            :class="score >= {{ $i }} ? strengthColor : 'bg-zinc-200'"
                        ></div>
                    @endforeach
                </div>
                <p class="text-xs text-content/50" x-text="strengthLabel"></p>
            </div>

            <label
                x-show="isWeak"
                x-cloak
                class="flex items-center gap-3 mt-2 p-3 rounded-xl border cursor-pointer select-none transition-colors"
                :class="confirmedWeak
                    ? 'bg-orange-50 border-orange-300'
                    : 'bg-zinc-50 border-zinc-200 hover:bg-orange-50 hover:border-orange-200'"
            >
                <div
                    class="flex items-center justify-center size-5 rounded-md border-2 shrink-0 transition-colors"
                    :class="confirmedWeak ? 'bg-orange-500 border-orange-500' : 'bg-white border-zinc-300'"
                >
                    <svg x-show="confirmedWeak" class="size-3 text-white" viewBox="0 0 12 12" fill="none">
                        <path d="M2 6l3 3 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <input type="checkbox" x-model="confirmedWeak" x-on:change="$dispatch('password-strength', { weak: isWeak, confirmed: confirmedWeak })" class="sr-only" />
                <div class="flex items-center gap-2 min-w-0">
                    @svg('heroicon-o-exclamation-triangle', 'size-3.5 text-orange-400 shrink-0')
                    <span class="text-sm text-zinc-700">I understand this is a weak password</span>
                </div>
            </label>
        @endif
    </div>
</x-inputs.wrapper>
