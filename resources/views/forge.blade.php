<x-layouts.app>
    <div
        x-data="{
            activeTab: 'overview',
            activeSite: 'fredslund',
            activeServer: 'prod-01',
            sidebarOpen: true,
            servers: [
                {
                    id: 'prod-01',
                    name: 'prod-01',
                    ip: '134.122.54.12',
                    region: 'Frankfurt',
                    status: 'active',
                    sites: [
                        { id: 'fredslund', domain: 'fredslund.dk', branch: 'main', status: 'active' },
                        { id: 'pley', domain: 'pley.dk', branch: 'main', status: 'active' },
                    ]
                },
                {
                    id: 'staging-01',
                    name: 'staging-01',
                    ip: '167.99.91.44',
                    region: 'Amsterdam',
                    status: 'active',
                    sites: [
                        { id: 'fermaten', domain: 'fermaten.dk', branch: 'develop', status: 'deploying' },
                    ]
                },
            ],
            get currentServer() {
                return this.servers.find(s => s.id === this.activeServer);
            },
            get currentSite() {
                return this.currentServer?.sites.find(s => s.id === this.activeSite) ?? this.currentServer?.sites[0];
            },
        }"
        class="flex h-screen overflow-hidden bg-background text-content"
    >
        {{-- Sidebar --}}
        <aside class="w-64 shrink-0 flex flex-col border-r border-border bg-surface overflow-y-auto">
            {{-- Logo --}}
            <div class="h-14 flex items-center px-4 border-b border-border shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="size-7 rounded-lg bg-emerald-600 flex items-center justify-center">
                        @svg('heroicon-m-bolt', 'size-4 text-white')
                    </div>
                    <span class="font-semibold text-content-strong text-sm">Laravel Forge</span>
                </div>
            </div>

            {{-- Servers --}}
            <div class="flex-1 py-3 space-y-0.5">
                <div class="px-4 py-1.5">
                    <span class="text-xs font-medium text-content/40 uppercase tracking-wider">Servers</span>
                </div>

                <template x-for="server in servers" :key="server.id">
                    <div>
                        {{-- Server Row --}}
                        <button
                            type="button"
                            @click="activeServer = server.id; activeSite = server.sites[0]?.id"
                            class="w-full flex items-center gap-2.5 px-4 py-2 text-sm cursor-pointer transition-colors"
                            :class="activeServer === server.id ? 'bg-content/8 text-content-strong' : 'text-content hover:bg-content/5'"
                        >
                            <span
                                class="size-2 rounded-full shrink-0"
                                :class="server.status === 'active' ? 'bg-emerald-500' : 'bg-amber-400'"
                            ></span>
                            <span class="font-medium truncate" x-text="server.name"></span>
                            <span class="ml-auto text-xs text-content/40 font-mono" x-text="server.ip"></span>
                        </button>

                        {{-- Sites under active server --}}
                        <template x-if="activeServer === server.id">
                            <div class="ml-4 border-l border-border">
                                <template x-for="site in server.sites" :key="site.id">
                                    <button
                                        type="button"
                                        @click="activeSite = site.id; activeTab = 'overview'"
                                        class="w-full flex items-center gap-2 pl-4 pr-3 py-1.5 text-sm cursor-pointer transition-colors"
                                        :class="activeSite === site.id ? 'text-emerald-600 dark:text-emerald-400' : 'text-content/60 hover:text-content'"
                                    >
                                        <span
                                            class="size-1.5 rounded-full shrink-0"
                                            :class="site.status === 'active' ? 'bg-emerald-500' : site.status === 'deploying' ? 'bg-amber-400 animate-pulse' : 'bg-content/30'"
                                        ></span>
                                        <span class="truncate" x-text="site.domain"></span>
                                    </button>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            {{-- Site nav for active site --}}
            <div x-show="currentSite" class="border-t border-border py-3">
                <div class="px-4 py-1.5 flex items-center gap-2">
                    <span class="text-xs font-medium text-content/40 uppercase tracking-wider truncate" x-text="currentSite?.domain"></span>
                </div>

                @php
                    $navItems = [
                        ['tab' => 'overview', 'label' => 'Overview', 'icon' => 'heroicon-o-squares-2x2'],
                        ['tab' => 'deployments', 'label' => 'Deployments', 'icon' => 'heroicon-o-rocket-launch'],
                        ['tab' => 'environment', 'label' => 'Environment', 'icon' => 'heroicon-o-variable'],
                        ['tab' => 'logs', 'label' => 'Logs', 'icon' => 'heroicon-o-document-text'],
                        ['tab' => 'settings', 'label' => 'Settings', 'icon' => 'heroicon-o-cog-6-tooth'],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    <button
                        type="button"
                        @click="activeTab = '{{ $item['tab'] }}'"
                        class="w-full flex items-center gap-2.5 px-4 py-2 text-sm cursor-pointer transition-colors"
                        :class="activeTab === '{{ $item['tab'] }}' ? 'bg-content/8 text-content-strong font-medium' : 'text-content/70 hover:bg-content/5 hover:text-content'"
                    >
                        @svg($item['icon'], 'size-4 shrink-0')
                        {{ $item['label'] }}
                    </button>
                @endforeach
            </div>

            {{-- User --}}
            <div class="border-t border-border p-3 shrink-0">
                <button type="button" class="w-full flex items-center gap-2.5 px-2 py-1.5 rounded-xl hover:bg-content/5 transition-colors cursor-pointer">
                    <div class="size-7 rounded-full bg-emerald-600 flex items-center justify-center shrink-0">
                        <span class="text-xs font-semibold text-white">JK</span>
                    </div>
                    <div class="text-left min-w-0">
                        <div class="text-xs font-medium text-content-strong truncate">Jesper Kristiansen</div>
                        <div class="text-xs text-content/50 truncate">jesper@nomilk.dk</div>
                    </div>
                    @svg('heroicon-m-chevron-up-down', 'size-4 shrink-0 text-content/40 ml-auto')
                </button>
            </div>
        </aside>

        {{-- Main content --}}
        <main class="flex-1 flex flex-col overflow-hidden">
            {{-- Top bar --}}
            <header class="h-14 shrink-0 border-b border-border bg-surface flex items-center px-6 gap-4">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="text-sm text-content/50" x-text="currentServer?.name"></span>
                    @svg('heroicon-m-chevron-right', 'size-3.5 text-content/30 shrink-0')
                    <span class="text-sm font-medium text-content-strong truncate" x-text="currentSite?.domain"></span>
                    <span
                        x-show="currentSite?.status === 'active'"
                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md text-xs font-medium bg-emerald-500/10 text-emerald-600 dark:text-emerald-400"
                    >
                        <span class="size-1.5 rounded-full bg-emerald-500 inline-block"></span>
                        Active
                    </span>
                    <span
                        x-show="currentSite?.status === 'deploying'"
                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md text-xs font-medium bg-amber-500/10 text-amber-600 dark:text-amber-400"
                    >
                        <span class="size-1.5 rounded-full bg-amber-400 inline-block animate-pulse"></span>
                        Deploying
                    </span>
                </div>
                <div class="ml-auto flex items-center gap-2">
                    <x-button size="sm" icon="heroicon-o-arrow-path">Redeploy</x-button>
                    <x-button size="sm" variant="primary" icon="heroicon-o-rocket-launch">Deploy Now</x-button>
                </div>
            </header>

            {{-- Content area --}}
            <div class="flex-1 overflow-y-auto p-6">

                {{-- Overview Tab --}}
                <div x-show="activeTab === 'overview'" class="grid grid-cols-4 gap-4">
                    {{-- Stats row --}}
                    <div class="col-span-4 grid grid-cols-4 gap-4">
                        @php
                            $stats = [
                                ['label' => 'PHP Version', 'value' => '8.4', 'icon' => 'heroicon-o-code-bracket'],
                                ['label' => 'Git Branch', 'value' => 'main', 'icon' => 'heroicon-o-code-bracket-square'],
                                ['label' => 'Last Deploy', 'value' => '14 min ago', 'icon' => 'heroicon-o-clock'],
                                ['label' => 'Deployments', 'value' => '142', 'icon' => 'heroicon-o-rocket-launch'],
                            ];
                        @endphp
                        @foreach ($stats as $stat)
                            <div class="border border-border border-b-border-strong bg-surface rounded-2xl shadow-xs shadow-slate-950/5 dark:shadow-none p-4 flex items-center gap-3">
                                <div class="size-9 rounded-xl bg-content/5 flex items-center justify-center shrink-0">
                                    @svg($stat['icon'], 'size-4.5 text-content/60')
                                </div>
                                <div>
                                    <div class="text-xs text-content/50">{{ $stat['label'] }}</div>
                                    <div class="text-sm font-semibold text-content-strong font-mono">{{ $stat['value'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Recent Deployments --}}
                    <x-panel span="3" heading="Recent Deployments">
                        <div class="space-y-0 -mx-6 -mb-6">
                            @php
                                $deployments = [
                                    ['hash' => 'a3f9c12', 'message' => 'Fix hero image on mobile viewport', 'author' => 'Jesper K.', 'time' => '14 min ago', 'status' => 'success', 'duration' => '48s'],
                                    ['hash' => 'b7e1d45', 'message' => 'Update contact form validation rules', 'author' => 'Jesper K.', 'time' => '2 hours ago', 'status' => 'success', 'duration' => '51s'],
                                    ['hash' => 'c2a8f90', 'message' => 'Bump dependencies to latest versions', 'author' => 'Jesper K.', 'time' => '1 day ago', 'status' => 'success', 'duration' => '1m 12s'],
                                    ['hash' => 'd5b3e67', 'message' => 'Add cookie consent banner', 'author' => 'Jesper K.', 'time' => '3 days ago', 'status' => 'failed', 'duration' => '22s'],
                                    ['hash' => 'e9c4a21', 'message' => 'Initial production deployment', 'author' => 'Jesper K.', 'time' => '1 week ago', 'status' => 'success', 'duration' => '2m 04s'],
                                ];
                            @endphp
                            @foreach ($deployments as $i => $deploy)
                                <div class="flex items-center gap-4 px-6 py-3.5 {{ !$loop->last ? 'border-b border-border' : 'rounded-b-2xl' }} hover:bg-surface-tint transition-colors group">
                                    <div class="shrink-0">
                                        @if ($deploy['status'] === 'success')
                                            @svg('heroicon-m-check-circle', 'size-4.5 text-emerald-500')
                                        @else
                                            @svg('heroicon-m-x-circle', 'size-4.5 text-rose-500')
                                        @endif
                                    </div>
                                    <code class="text-xs text-content/50 font-mono w-14 shrink-0">{{ $deploy['hash'] }}</code>
                                    <span class="text-sm text-content-strong truncate flex-1">{{ $deploy['message'] }}</span>
                                    <span class="text-xs text-content/40 shrink-0">{{ $deploy['author'] }}</span>
                                    <span class="text-xs text-content/40 font-mono shrink-0 w-14 text-right">{{ $deploy['duration'] }}</span>
                                    <span class="text-xs text-content/40 shrink-0 w-20 text-right">{{ $deploy['time'] }}</span>
                                    <x-button size="xs" variant="ghost" icon="heroicon-o-arrow-path" class="opacity-0 group-hover:opacity-100"></x-button>
                                </div>
                            @endforeach
                        </div>
                    </x-panel>

                    {{-- Server Info --}}
                    <div class="col-span-1 space-y-4">
                        <x-panel heading="Server">
                            <dl class="space-y-3 text-sm">
                                @php
                                    $serverInfo = [
                                        ['key' => 'Provider', 'value' => 'DigitalOcean'],
                                        ['key' => 'Region', 'value' => 'Frankfurt (FRA1)'],
                                        ['key' => 'Size', 'value' => 's-2vcpu-4gb'],
                                        ['key' => 'IP Address', 'value' => '134.122.54.12'],
                                        ['key' => 'Ubuntu', 'value' => '24.04 LTS'],
                                    ];
                                @endphp
                                @foreach ($serverInfo as $info)
                                    <div class="flex justify-between gap-2">
                                        <dt class="text-content/50 shrink-0">{{ $info['key'] }}</dt>
                                        <dd class="font-medium text-content-strong text-right font-mono text-xs truncate">{{ $info['value'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </x-panel>

                        <x-panel heading="Site">
                            <dl class="space-y-3 text-sm">
                                @php
                                    $siteInfo = [
                                        ['key' => 'Repository', 'value' => 'NoMilk/fredslund'],
                                        ['key' => 'Directory', 'value' => '/var/www/html'],
                                        ['key' => 'Wildcard SSL', 'value' => 'Enabled'],
                                        ['key' => 'Queue', 'value' => 'Disabled'],
                                    ];
                                @endphp
                                @foreach ($siteInfo as $info)
                                    <div class="flex justify-between gap-2">
                                        <dt class="text-content/50 shrink-0">{{ $info['key'] }}</dt>
                                        <dd class="font-medium text-content-strong text-right font-mono text-xs truncate">{{ $info['value'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </x-panel>
                    </div>
                </div>

                {{-- Deployments Tab --}}
                <div x-show="activeTab === 'deployments'" class="grid grid-cols-4 gap-4">
                    <x-panel span="3" heading="Deploy Script">
                        <div class="rounded-xl bg-content/4 border border-border overflow-hidden">
                            <div class="flex items-center gap-2 px-4 py-2.5 border-b border-border bg-content/3">
                                <span class="text-xs font-mono text-content/50">deploy.sh</span>
                                <x-button size="xs" variant="ghost" icon="heroicon-o-clipboard" class="ml-auto">Copy</x-button>
                            </div>
                            <pre class="p-4 text-xs font-mono text-content leading-relaxed overflow-x-auto"><code>cd /var/www/html
git pull origin main
composer install --no-interaction --prefer-dist --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart</code></pre>
                        </div>
                        <div class="flex gap-2 mt-4">
                            <x-button variant="primary" icon="heroicon-o-rocket-launch">Deploy Now</x-button>
                            <x-button icon="heroicon-o-pencil">Edit Script</x-button>
                        </div>
                    </x-panel>

                    <div class="col-span-1 space-y-4">
                        <x-panel heading="Push to Deploy">
                            <p class="text-sm text-content/60 mb-4">Automatically deploy when pushing to the configured branch.</p>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-content-strong">Enabled</span>
                                <button type="button" class="relative inline-flex h-5 w-9 items-center rounded-full bg-emerald-600 cursor-pointer transition-colors">
                                    <span class="inline-block size-4 transform translate-x-4.5 rounded-full bg-white shadow transition-transform"></span>
                                </button>
                            </div>
                        </x-panel>

                        <x-panel heading="Zero Downtime">
                            <p class="text-sm text-content/60 mb-4">Deploy to a fresh directory and switch over atomically.</p>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-content-strong">Disabled</span>
                                <button type="button" class="relative inline-flex h-5 w-9 items-center rounded-full bg-content/15 cursor-pointer transition-colors">
                                    <span class="inline-block size-4 transform translate-x-0.5 rounded-full bg-white shadow transition-transform"></span>
                                </button>
                            </div>
                        </x-panel>
                    </div>
                </div>

                {{-- Environment Tab --}}
                <div x-show="activeTab === 'environment'" class="grid grid-cols-4 gap-4">
                    <x-panel span="4" heading="Environment Variables">
                        <p class="text-sm text-content/60 mb-4">Manage your <code class="text-xs bg-content/8 px-1.5 py-0.5 rounded-md">.env</code> file directly. Changes take effect on the next deployment.</p>
                        <div class="rounded-xl border border-border overflow-hidden">
                            <div class="flex items-center gap-2 px-4 py-2.5 border-b border-border bg-content/3">
                                <span class="text-xs font-mono text-content/50">.env</span>
                                <div class="ml-auto flex items-center gap-2">
                                    <x-button size="xs" icon="heroicon-o-eye">Reveal</x-button>
                                    <x-button size="xs" variant="primary">Save</x-button>
                                </div>
                            </div>
                            <textarea
                                rows="18"
                                class="w-full p-4 text-xs font-mono text-content bg-transparent focus:outline-none resize-none leading-relaxed"
                                spellcheck="false"
                            >APP_NAME=fredslund
APP_ENV=production
APP_KEY=base64:XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
APP_DEBUG=false
APP_URL=https://fredslund.dk

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fredslund
DB_USERNAME=forge
DB_PASSWORD=••••••••••••••••

CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=smtp.postmarkapp.com
MAIL_PORT=587
MAIL_USERNAME=••••••••••••••••
MAIL_PASSWORD=••••••••••••••••
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=hello@fredslund.dk
MAIL_FROM_NAME="${APP_NAME}"</textarea>
                        </div>
                    </x-panel>
                </div>

                {{-- Logs Tab --}}
                <div x-show="activeTab === 'logs'" class="grid grid-cols-4 gap-4">
                    <x-panel span="4" heading="Application Log">
                        <div class="flex items-center gap-2 mb-4">
                            <x-button size="sm" variant="filled">Error Log</x-button>
                            <x-button size="sm">Access Log</x-button>
                            <x-button size="sm" icon="heroicon-o-trash" variant="ghost" class="ml-auto">Clear</x-button>
                        </div>
                        <div class="rounded-xl border border-border bg-content/3 overflow-hidden">
                            <div class="p-4 font-mono text-xs leading-relaxed space-y-1 max-h-96 overflow-y-auto">
                                @php
                                    $logs = [
                                        ['level' => 'INFO', 'time' => '2026-03-28 14:32:01', 'message' => 'Application booted successfully.', 'color' => 'text-emerald-500'],
                                        ['level' => 'INFO', 'time' => '2026-03-28 14:31:58', 'message' => 'Queue worker started. Connection: redis', 'color' => 'text-emerald-500'],
                                        ['level' => 'WARNING', 'time' => '2026-03-28 13:55:22', 'message' => 'Cache store [redis] is not available. Using [array] instead.', 'color' => 'text-amber-500'],
                                        ['level' => 'ERROR', 'time' => '2026-03-28 12:41:10', 'message' => 'SQLSTATE[42S22]: Column not found: 1054 Unknown column \'updated_at\'', 'color' => 'text-rose-500'],
                                        ['level' => 'INFO', 'time' => '2026-03-28 11:30:00', 'message' => 'Scheduled command [emails:send] finished.', 'color' => 'text-emerald-500'],
                                        ['level' => 'INFO', 'time' => '2026-03-28 11:00:01', 'message' => 'Scheduled command [emails:send] started.', 'color' => 'text-emerald-500'],
                                        ['level' => 'DEBUG', 'time' => '2026-03-28 10:14:33', 'message' => 'Model [App\Models\Post] retrieved from cache.', 'color' => 'text-content/50'],
                                        ['level' => 'INFO', 'time' => '2026-03-28 09:00:00', 'message' => 'Daily cleanup job dispatched.', 'color' => 'text-emerald-500'],
                                    ];
                                @endphp
                                @foreach ($logs as $log)
                                    <div class="flex gap-3">
                                        <span class="text-content/30 shrink-0">{{ $log['time'] }}</span>
                                        <span class="{{ $log['color'] }} font-semibold shrink-0 w-14">{{ $log['level'] }}</span>
                                        <span class="text-content/80">{{ $log['message'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </x-panel>
                </div>

                {{-- Settings Tab --}}
                <div x-show="activeTab === 'settings'" class="grid grid-cols-4 gap-4">
                    <x-panel span="2" heading="General">
                        <div class="space-y-4">
                            <x-inputs.text name="domain" label="Domain" value="fredslund.dk" />
                            <x-inputs.text name="directory" label="Web Directory" value="/var/www/html/public" />
                            <x-inputs.select name="php_version" label="PHP Version" :options="['8.4' => 'PHP 8.4', '8.3' => 'PHP 8.3', '8.2' => 'PHP 8.2']" />
                            <div class="pt-2">
                                <x-button variant="primary">Save Changes</x-button>
                            </div>
                        </div>
                    </x-panel>

                    <x-panel span="2" heading="Repository">
                        <div class="space-y-4">
                            <x-inputs.text name="repo" label="Repository" value="NoMilkWordpress/fredslund" icon="si-github" />
                            <x-inputs.text name="branch" label="Branch" value="main" icon="heroicon-o-code-bracket-square" />
                            <div class="pt-2 flex gap-2">
                                <x-button variant="primary">Update</x-button>
                                <x-button icon="heroicon-o-arrow-path">Sync Branches</x-button>
                            </div>
                        </div>
                    </x-panel>

                    <x-panel span="2" heading="Danger Zone">
                        <p class="text-sm text-content/60 mb-4">These actions are irreversible. Please proceed with caution.</p>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 rounded-xl border border-border">
                                <div>
                                    <div class="text-sm font-medium text-content-strong">Lock Site</div>
                                    <div class="text-xs text-content/50">Show a maintenance page to visitors.</div>
                                </div>
                                <x-button size="sm">Enable</x-button>
                            </div>
                            <div class="flex items-center justify-between p-3 rounded-xl border border-rose-200 dark:border-rose-500/20">
                                <div>
                                    <div class="text-sm font-medium text-rose-600 dark:text-rose-400">Delete Site</div>
                                    <div class="text-xs text-content/50">Permanently remove this site and all files.</div>
                                </div>
                                <x-button size="sm" variant="danger">Delete</x-button>
                            </div>
                        </div>
                    </x-panel>
                </div>

            </div>
        </main>
    </div>
</x-layouts.app>
