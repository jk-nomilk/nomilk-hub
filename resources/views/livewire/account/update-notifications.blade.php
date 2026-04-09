<div class="space-y-6">
    @foreach ($categories as $category => $config)
        <x-panel :padding="false" class="overflow-hidden">
            {{-- Category header --}}
            <div class="px-6 py-5 border-b border-border">
                <h3 class="font-medium text-zinc-900">{{ $config['label'] }}</h3>
                <p class="text-sm text-zinc-500 mt-0.5">{{ $config['description'] }}</p>
            </div>

            {{-- Channel header row --}}
            <div class="grid grid-cols-[1fr_repeat(3,_80px)] items-center px-6 py-2 border-b border-border bg-zinc-50">
                <span></span>
                <span class="text-center text-xs font-medium text-zinc-500 uppercase tracking-wide">Email</span>
                <span class="text-center text-xs font-medium text-zinc-500 uppercase tracking-wide">In-app</span>
                <span class="text-center text-xs font-medium text-zinc-400 uppercase tracking-wide">Slack</span>
            </div>

            {{-- Event rows --}}
            @foreach ($config['events'] as $event => $eventConfig)
                <div class="grid grid-cols-[1fr_repeat(3,_80px)] items-center px-6 py-4 border-b border-border last:border-0">
                    <span class="text-sm text-zinc-700">{{ $eventConfig['label'] }}</span>

                    {{-- Email --}}
                    <div class="flex justify-center">
                        <button
                            wire:click="toggle('{{ $category }}', '{{ $event }}', 'email')"
                            wire:loading.attr="disabled"
                            class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $preferences[$category][$event]['email'] ? 'bg-emerald-500' : 'bg-zinc-200' }}"
                            role="switch"
                            aria-checked="{{ $preferences[$category][$event]['email'] ? 'true' : 'false' }}"
                        >
                            <span class="pointer-events-none inline-block size-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $preferences[$category][$event]['email'] ? 'translate-x-4' : 'translate-x-0' }}"></span>
                        </button>
                    </div>

                    {{-- In-app --}}
                    <div class="flex justify-center">
                        <button
                            wire:click="toggle('{{ $category }}', '{{ $event }}', 'in_app')"
                            wire:loading.attr="disabled"
                            class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $preferences[$category][$event]['in_app'] ? 'bg-emerald-500' : 'bg-zinc-200' }}"
                            role="switch"
                            aria-checked="{{ $preferences[$category][$event]['in_app'] ? 'true' : 'false' }}"
                        >
                            <span class="pointer-events-none inline-block size-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $preferences[$category][$event]['in_app'] ? 'translate-x-4' : 'translate-x-0' }}"></span>
                        </button>
                    </div>

                    {{-- Slack (placeholder) --}}
                    <div class="flex justify-center">
                        <button
                            disabled
                            title="Connect Slack to enable"
                            class="relative inline-flex h-5 w-9 shrink-0 cursor-not-allowed rounded-full border-2 border-transparent bg-zinc-100 opacity-50 focus:outline-none"
                            role="switch"
                            aria-checked="false"
                        >
                            <span class="pointer-events-none inline-block size-4 transform rounded-full bg-white shadow ring-0 translate-x-0"></span>
                        </button>
                    </div>
                </div>
            @endforeach
        </x-panel>
    @endforeach
</div>
