<div class="space-y-6">
    {{-- Toolbar --}}
    <div class="flex items-center gap-3">
        <div class="relative flex-1 max-w-xs">
            <x-heroicon-o-magnifying-glass class="size-4 text-zinc-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
            <input
                wire:model.live.debounce.200ms="search"
                type="text"
                placeholder="Search plugins…"
                class="w-full h-10 pl-9 pr-4 text-sm bg-white border border-border rounded-xl corner-squircle focus:outline-none focus:border-zinc-400"
            />
        </div>
        <div class="ml-auto">
            <x-button icon="heroicon-o-plus" variant="primary">Install Plugin</x-button>
        </div>
    </div>

    {{-- Plugins --}}
    <x-form-section heading="Plugins" :description="count($this->plugins) . ' ' . str('plugin')->plural(count($this->plugins))">
        @forelse ($this->plugins as $plugin)
            <x-form-row
                :label="$plugin['name']"
                :description="$plugin['description'] . ' — by ' . $plugin['author'] . ', v' . $plugin['version']"
            >
                <div class="flex items-center gap-2">
                    @if ($plugin['update'])
                        <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full bg-amber-50 text-amber-700">
                            <x-heroicon-o-arrow-up-circle class="size-3" />
                            {{ $plugin['update'] }}
                        </span>
                    @endif
                    @if ($plugin['active'])
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span>Active
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2 py-0.5 rounded-full bg-zinc-100 text-zinc-500">
                            <span class="size-1.5 rounded-full bg-zinc-400"></span>Inactive
                        </span>
                    @endif
                </div>
            </x-form-row>
        @empty
            <x-form-row description="No plugins found." />
        @endforelse
    </x-form-section>

    {{-- MU-Plugins --}}
    <x-form-section heading="Must-Use Plugins" :description="count($this->muPlugins) . ' ' . str('plugin')->plural(count($this->muPlugins)) . ' — always active, cannot be deactivated'">
        @forelse ($this->muPlugins as $plugin)
            <x-form-row
                :label="$plugin['name']"
                :description="$plugin['description'] . ' — by ' . $plugin['author'] . ', v' . $plugin['version']"
            >
                <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2 py-0.5 rounded-full bg-blue-50 text-blue-700">
                    <span class="size-1.5 rounded-full bg-blue-500"></span>Must-Use
                </span>
            </x-form-row>
        @empty
            <x-form-row description="No must-use plugins found." />
        @endforelse
    </x-form-section>
</div>
