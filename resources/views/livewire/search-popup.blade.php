<div
    x-data="{
        open: false,
        init() {
            this.$watch('open', val => {
                if (val) this.$nextTick(() => this.$refs.searchInput?.focus());
                else $wire.set('query', '');
            });
        },
    }"
    @keydown.escape.window="open = false"
    @keydown.meta.k.window.prevent="open = !open"
>
    <button class="flex items-center text-zinc-500 hover:bg-zinc-100 py-1 px-1.5 rounded-xl corner-squircle cursor-pointer relative" type="button" @click="open = !open">
        <div class="text-xs mr-1.5">⌘K</div>
        <x-heroicon-o-magnifying-glass class="size-6" />
    </button>

    <x-modal :padding="false" maxWidth="max-w-lg">
        <div class="flex items-center">
            <input
                x-ref="searchInput"
                wire:model.live.debounce.150ms="query"
                class="w-full border-b border-zinc-200 p-4 outline-none rounded-t-2xl"
                placeholder="Search…"
            />
        </div>
        <div class="max-h-95 overflow-auto">
            {{-- Search results (only when query is present) --}}
            @if (trim($query) !== '')
                <div class="p-1">
                    @forelse ($this->results as $result)
                        <a
                            href="{{ $result['url'] }}"
                            wire:navigate
                            @click="open = false"
                            class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100"
                        >
                            @if ($result['type'] === 'site')
                                @if ($result['iconUrl'])
                                    <img src="{{ $result['iconUrl'] }}" class="size-4 rounded-lg corner-squircle object-cover mr-2 shrink-0">
                                @else
                                    <div class="flex items-center justify-center size-4 text-white text-2xs rounded-lg corner-squircle mr-2 shrink-0 font-medium" style="background-color: var(--color-{{ $result['icon_color'] }})">
                                        {{ strtoupper($result['label'][0]) }}
                                    </div>
                                @endif
                                {{ $result['label'] }}
                            @else
                                <x-heroicon-o-arrow-right class="size-4 mr-2 shrink-0" />
                                Go to {{ $result['label'] }}
                            @endif
                        </a>
                    @empty
                        <p class="px-3 py-4 text-sm text-zinc-400 text-center">No results for "{{ $query }}"</p>
                    @endforelse
                </div>
            @endif

            {{-- Default nav items (always visible) --}}
            <div class="p-1 {{ trim($query) !== '' ? 'border-t border-zinc-100' : '' }}">
                @foreach ($this->defaults as $item)
                    <a
                        href="{{ $item['url'] }}"
                        wire:navigate
                        @click="open = false"
                        class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100"
                    >
                        <x-heroicon-o-arrow-right class="size-4 mr-2" />Go to {{ $item['label'] }}
                    </a>
                @endforeach

                <div class="border-t border-zinc-100 mt-1 pt-1">
                    <a href="{{ route('sites.create') }}" wire:navigate @click="open = false" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-emerald-50 text-emerald-600">
                        <x-heroicon-o-plus class="size-4 border border-emerald-600 rounded-xl corner-squircle mr-2" />
                        New Site
                    </a>
                </div>
            </div>
        </div>
    </x-modal>
</div>
