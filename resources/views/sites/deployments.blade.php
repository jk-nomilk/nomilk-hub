<x-layouts.site>
    <x-slot:left>
        <x-deployments-nav />
    </x-slot:left>

    <div class="flex items-center justify-end mb-4">
        <div
            x-data="{
                state: 'idle',
                deploy() {
                    this.state = 'loading';
                    setTimeout(() => {
                        this.state = 'idle';
                        $dispatch('toast', { message: 'Deployment triggered successfully.', type: 'success' });
                    }, 2000);
                }
            }"
        >
            <x-button
                variant="primary"
                @click="deploy()"
                x-bind:class="state === 'loading' ? 'opacity-60 pointer-events-none' : ''"
            >
                <span x-show="state === 'loading'" class="flex items-center gap-1.5">
                    <svg class="animate-spin size-3.5 shrink-0" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    Deploying…
                </span>
                <span x-show="state !== 'loading'" class="flex items-center gap-1.5">
                    @svg('heroicon-o-rocket-launch', 'size-4')
                    Deploy Now
                </span>
            </x-button>
        </div>
    </div>

    <livewire:sites.deployments-list :site="$site" />
</x-layouts.site>
