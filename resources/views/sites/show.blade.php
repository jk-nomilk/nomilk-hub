<x-layouts.site>
    @php
        $siteModel = \App\Models\Site::where('domain', $site)->firstOrFail();

        $events = [
            ['time' => '2026-07-07 08:23:11', 'type' => 'deployment', 'message' => 'Deployment completed successfully', 'meta' => 'main → production'],
            ['time' => '2026-07-07 07:44:09', 'type' => 'backup',     'message' => 'Automated backup completed',        'meta' => '1.4 GB'],
            ['time' => '2026-07-07 07:30:01', 'type' => 'alert',      'message' => 'PHP error rate spike detected',     'meta' => '12 errors in 5 min'],
            ['time' => '2026-07-07 06:00:00', 'type' => 'backup',     'message' => 'Automated backup completed',        'meta' => '1.4 GB'],
            ['time' => '2026-07-06 14:11:33', 'type' => 'deployment', 'message' => 'Deployment completed successfully', 'meta' => 'main → production'],
            ['time' => '2026-07-06 06:00:00', 'type' => 'backup',     'message' => 'Automated backup completed',        'meta' => '1.4 GB'],
        ];

        $eventConfig = [
            'deployment' => ['icon' => 'heroicon-o-rocket-launch', 'bg' => 'bg-indigo-100',  'color' => 'text-indigo-600'],
            'backup'     => ['icon' => 'heroicon-o-archive-box',   'bg' => 'bg-emerald-100', 'color' => 'text-emerald-600'],
            'alert'      => ['icon' => 'heroicon-o-bell-alert',    'bg' => 'bg-amber-100',   'color' => 'text-amber-600'],
        ];

        $resources = [
            ['label' => 'CPU',    'value' => 18,   'max' => 100,  'detail' => '2 cores'],
            ['label' => 'Memory', 'value' => 2712, 'max' => 4096, 'detail' => '2.6 / 4 GB'],
            ['label' => 'Disk',   'value' => 31,   'max' => 80,   'detail' => '31 / 80 GB'],
        ];
    @endphp

    <div class="space-y-6">

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <x-panel class="!p-4">
                <p class="text-xs text-zinc-500 font-medium">Status</p>
                <div class="flex items-center gap-2 mt-2">
                    <span class="size-2 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="text-sm font-semibold text-zinc-900">Online</span>
                </div>
                <p class="text-xs text-zinc-400 mt-0.5">Since July 1, 2026</p>
            </x-panel>

            <x-panel class="!p-4">
                <p class="text-xs text-zinc-500 font-medium">Uptime</p>
                <p class="text-sm font-semibold text-zinc-900 mt-2">99.98%</p>
                <p class="text-xs text-zinc-400 mt-0.5">Last 30 days</p>
            </x-panel>

            <x-panel class="!p-4">
                <p class="text-xs text-zinc-500 font-medium">PHP Version</p>
                <p class="text-sm font-semibold text-zinc-900 mt-2">8.4</p>
                <p class="text-xs text-zinc-400 mt-0.5">Up to date</p>
            </x-panel>

            <x-panel class="!p-4">
                <p class="text-xs text-zinc-500 font-medium">Last Deployed</p>
                <p class="text-sm font-semibold text-zinc-900 mt-2">Today, 08:23</p>
                <p class="text-xs text-zinc-400 mt-0.5">main → production</p>
            </x-panel>
        </div>

        {{-- Resource usage --}}
        <div class="grid grid-cols-3 gap-4">
            @foreach ($resources as $r)
                @php
                    $pct = round($r['value'] / $r['max'] * 100);
                    $color = $pct >= 90 ? 'bg-red-500' : ($pct >= 70 ? 'bg-amber-400' : 'bg-emerald-500');
                @endphp
                <x-panel>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm font-medium text-zinc-500">{{ $r['label'] }}</span>
                        <span class="text-sm font-semibold text-zinc-900">{{ $pct }}%</span>
                    </div>
                    <div class="h-1.5 bg-zinc-100 rounded-full overflow-hidden mb-2">
                        <div class="h-full rounded-full {{ $color }}" style="width: {{ $pct }}%"></div>
                    </div>
                    <p class="text-xs text-zinc-400">{{ $r['detail'] }}</p>
                </x-panel>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Activity --}}
            <div class="lg:col-span-2">
                <x-panel :padding="false">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-border">
                        <div>
                            <h3 class="font-medium text-sm text-zinc-900">Activity</h3>
                            <p class="text-xs text-zinc-400 mt-0.5">Recent events for this site</p>
                        </div>
                    </div>
                    <div class="divide-y divide-border">
                        @foreach ($events as $event)
                            @php $cfg = $eventConfig[$event['type']]; @endphp
                            <div class="flex items-start gap-3.5 px-5 py-3.5">
                                <div class="flex items-center justify-center size-7 rounded-xl corner-squircle {{ $cfg['bg'] }} shrink-0 mt-0.5">
                                    <x-dynamic-component :component="$cfg['icon']" class="size-3.5 {{ $cfg['color'] }}" />
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-zinc-800">{{ $event['message'] }}</p>
                                    <p class="text-xs text-zinc-400 mt-0.5">{{ $event['meta'] }}</p>
                                </div>
                                <span class="text-xs text-zinc-400 shrink-0 mt-0.5">{{ \Carbon\Carbon::parse($event['time'])->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                </x-panel>
            </div>

            {{-- Quick Actions + Info --}}
            <div class="space-y-4">
                <x-panel :padding="false">
                    <div class="px-5 py-4 border-b border-border">
                        <h3 class="font-medium text-sm text-zinc-900">Quick Actions</h3>
                    </div>
                    <div class="divide-y divide-border">
                        <a href="#" class="flex items-center gap-3 px-5 py-3 hover:bg-zinc-50 transition-colors">
                            @svg('heroicon-o-arrow-top-right-on-square', 'size-4 text-zinc-400 shrink-0')
                            <span class="text-sm text-zinc-700">Visit Site</span>
                        </a>
                        <a href="{{ route('sites.deployments', $site) }}" wire:navigate class="flex items-center gap-3 px-5 py-3 hover:bg-zinc-50 transition-colors">
                            @svg('heroicon-o-rocket-launch', 'size-4 text-zinc-400 shrink-0')
                            <span class="text-sm text-zinc-700">Deployments</span>
                        </a>
                        <a href="{{ route('sites.server', $site) }}" wire:navigate class="flex items-center gap-3 px-5 py-3 hover:bg-zinc-50 transition-colors">
                            @svg('heroicon-o-server', 'size-4 text-zinc-400 shrink-0')
                            <span class="text-sm text-zinc-700">Server</span>
                        </a>
                        <a href="{{ route('sites.server-database', $site) }}" wire:navigate class="flex items-center gap-3 px-5 py-3 hover:bg-zinc-50 transition-colors">
                            @svg('heroicon-o-circle-stack', 'size-4 text-zinc-400 shrink-0')
                            <span class="text-sm text-zinc-700">phpMyAdmin</span>
                        </a>
                        <a href="#" class="flex items-center gap-3 px-5 py-3 hover:bg-zinc-50 transition-colors">
                            @svg('heroicon-o-command-line', 'size-4 text-zinc-400 shrink-0')
                            <span class="text-sm text-zinc-700">SSH Access</span>
                        </a>
                    </div>
                </x-panel>

                <x-panel :padding="false">
                    <div class="px-5 py-4 border-b border-border">
                        <h3 class="font-medium text-sm text-zinc-900">Site Info</h3>
                    </div>
                    <div class="divide-y divide-border">
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-zinc-500">Type</span>
                            <span class="text-xs font-medium text-zinc-800">WordPress</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-zinc-500">Plan</span>
                            <span class="text-xs font-medium text-zinc-800">{{ $siteModel->plan ?? '—' }}</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-zinc-500">PHP</span>
                            <span class="text-xs font-medium text-zinc-800">8.4</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-zinc-500">WordPress</span>
                            <span class="text-xs font-medium text-zinc-800">6.5.3</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-zinc-500">Server</span>
                            <span class="text-xs font-medium text-zinc-800">Apache / azehosting</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-zinc-500">Region</span>
                            <span class="text-xs font-medium text-zinc-800">EU West</span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-zinc-500">Gik live</span>
                            <span class="text-xs font-medium text-zinc-800">
                                {{ $siteModel->launched_at ? $siteModel->launched_at->format('d. M Y') : '—' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between px-5 py-3">
                            <span class="text-xs text-zinc-500">Oprettet</span>
                            <span class="text-xs font-medium text-zinc-800">{{ $siteModel->created_at->format('d. M Y') }}</span>
                        </div>
                    </div>
                </x-panel>
            </div>

        </div>
    </div>
</x-layouts.site>
