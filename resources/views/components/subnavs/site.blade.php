@php
    $siteDomain = request()->route('site');
    $siteModel = \App\Models\Site::where('domain', $siteDomain)->first();
    $isWordPress = $siteModel && str_contains($siteModel->type ?? '', 'wordpress') || str_contains($siteModel->type ?? '', 'wp-');

    $items = [
        ['label' => 'Overview',     'route' => 'sites.show',          'activePattern' => 'sites.show'],
        ['label' => 'Server',       'route' => 'sites.server',        'activePattern' => 'sites.server*'],
        ['label' => 'Deployments',  'route' => 'sites.deployments',   'activePattern' => 'sites.deployments*'],
        ...($isWordPress ? [['label' => 'WordPress', 'route' => 'sites.wordpress', 'activePattern' => 'sites.wordpress*']] : []),
        ['label' => 'Monitoring',   'route' => 'sites.monitoring',    'activePattern' => 'sites.monitoring*'],
        ['label' => 'Backups',      'route' => 'sites.backups',       'activePattern' => 'sites.backups'],
        ['label' => 'Maintenance',  'route' => 'sites.site-maintenance', 'activePattern' => 'sites.site-maintenance*'],
        ['label' => 'Settings',     'route' => 'sites.site-settings', 'activePattern' => 'sites.site-settings'],
    ];
    $site = $siteDomain;
    $active = collect($items)->search(fn ($item) => request()->routeIs($item['activePattern'])) ?: 0;
@endphp

<x-subnav :items="$items" :active="$active" :routeParam="$site">
    <div class="flex items-center gap-2">
        <livewire:sites.toggle-protected :domain="$siteDomain" />

    <div
        x-data="{
            state: 'idle',
            login() {
                this.state = 'loading';
                setTimeout(() => {
                    this.state = 'idle';
                    $dispatch('toast', { message: 'Login endpoint is not configured on this site yet.', type: 'error' });
                }, 1500);
            }
        }"
    >
        <x-button
            @click="login()"
            x-bind:class="state === 'loading' ? 'opacity-60 pointer-events-none' : ''"
        >
            <span x-show="state === 'loading'" class="flex items-center gap-1.5">
                <svg class="animate-spin size-3.5 shrink-0" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Logging in…
            </span>
            <span x-show="state !== 'loading'" class="flex items-center gap-1.5">
                @svg('si-wordpress', 'size-3.5')
                WP Admin
            </span>
        </x-button>
    </div>
        <x-button href="https://{{ $siteDomain }}" target="_blank" icon="heroicon-o-arrow-top-right-on-square">Visit</x-button>
    </div>
</x-subnav>
