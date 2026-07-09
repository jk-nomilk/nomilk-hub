<div>
    <x-form-section heading="Environment Variables" description="Key-value pairs written to this site's .env file on deployment.">

        <div class="divide-y divide-zinc-100">
            @forelse ($variables as $index => $variable)
                <div class="flex items-center gap-3 px-6 py-3" x-data="{ masked: @js($variable['masked']) }" x-on:env-saved.window="masked = true">
                    <input
                        wire:model="variables.{{ $index }}.key"
                        type="text"
                        placeholder="KEY"
                        class="w-48 border rounded-xl corner-squircle px-3 py-2 text-sm font-mono outline-none focus:border-zinc-400 shrink-0 {{ $errors->has('variables.'.$index.'.key') ? 'border-rose-400' : 'border-zinc-300' }}"
                    />
                    <span class="text-zinc-400 text-sm">=</span>
                    <input
                        x-show="!masked"
                        wire:model="variables.{{ $index }}.value"
                        type="text"
                        placeholder="value"
                        class="flex-1 border border-zinc-300 rounded-xl corner-squircle px-3 py-2 text-sm font-mono outline-none focus:border-zinc-400"
                    />
                    <input
                        x-show="masked"
                        type="text"
                        value="••••••••••"
                        readonly
                        tabindex="-1"
                        class="flex-1 border border-zinc-300 rounded-xl corner-squircle px-3 py-2 text-sm font-mono outline-none select-none cursor-default"
                    />
                    <button type="button" @click="masked = !masked" class="text-zinc-400 hover:text-zinc-600 transition-colors shrink-0 cursor-pointer">
                        <x-heroicon-o-eye class="size-4" x-show="masked" />
                        <x-heroicon-o-eye-slash class="size-4" x-show="!masked" />
                    </button>
                    <button type="button" wire:click="removeVariable({{ $index }})" class="text-zinc-400 hover:text-rose-500 transition-colors shrink-0 cursor-pointer">
                        <x-heroicon-o-trash class="size-4" />
                    </button>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-zinc-400">
                    No environment variables yet.
                </div>
            @endforelse
        </div>

        @if ($errors->any())
            <div class="px-6 py-3">
                @foreach ($errors->unique() as $error)
                    <p class="text-sm text-rose-500">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <x-slot:footer>
            <div class="flex items-center justify-between px-6 py-4">
                <x-button type="button" wire:click="addVariable" icon="heroicon-o-plus">Add variable</x-button>
                <x-form-actions :alwaysShow="true" resetAction="$wire.mount('{{ $site->domain }}')" />
            </div>
        </x-slot:footer>
    </x-form-section>
</div>
