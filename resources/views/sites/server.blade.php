<x-layouts.site>
    <x-slot:left>
        <x-server-nav />
    </x-slot:left>

    @php
        $server = [
            'ip'           => '46.101.93.42',
            'os'           => 'Ubuntu 24.04 LTS',
            'php'          => '8.4',
            'document_root'=> '/var/www/nomilk.dk/current/public',
            'web_server'   => 'Apache 2.4',
            'cpu_cores'    => 2,
            'cpu_usage'    => 18,
            'memory_total' => 4096,
            'memory_used'  => 2712,
            'disk_total'   => 80,
            'disk_used'    => 31,
        ];
        $services = [
            ['name' => 'Apache',  'icon' => 'heroicon-o-globe-alt',    'status' => 'running'],
            ['name' => 'PHP-FPM',  'icon' => 'heroicon-o-code-bracket','status' => 'running'],
            ['name' => 'MySQL',    'icon' => 'heroicon-o-circle-stack', 'status' => 'running'],
            ['name' => 'Redis',    'icon' => 'heroicon-o-bolt',         'status' => 'stopped'],
        ];
    @endphp

    <div class="space-y-6">

        {{-- Resource usage --}}
        <div class="grid grid-cols-3 gap-4">
            @php
                $resources = [
                    ['label' => 'CPU',    'value' => $server['cpu_usage'],                                                         'max' => 100, 'unit' => '%',  'detail' => $server['cpu_cores'].' cores'],
                    ['label' => 'Memory', 'value' => $server['memory_used'],                                                       'max' => $server['memory_total'], 'unit' => 'MB', 'detail' => round($server['memory_used'] / 1024, 1).' / '.round($server['memory_total'] / 1024, 1).' GB'],
                    ['label' => 'Disk',   'value' => $server['disk_used'],                                                         'max' => $server['disk_total'],   'unit' => 'GB', 'detail' => $server['disk_used'].' / '.$server['disk_total'].' GB'],
                ];
            @endphp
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

        {{-- Server info --}}
        <x-form-section heading="Server">
            <x-form-row label="IP Address">
                <div
                    x-data="{
                        copy(text) {
                            if (navigator.clipboard) {
                                navigator.clipboard.writeText(text).then(() => $dispatch('toast', { message: 'Copied to clipboard', type: 'success' }));
                            } else {
                                const el = document.createElement('textarea');
                                el.value = text;
                                document.body.appendChild(el);
                                el.select();
                                document.execCommand('copy');
                                document.body.removeChild(el);
                                $dispatch('toast', { message: 'Copied to clipboard', type: 'success' });
                            }
                        }
                    }"
                    class="flex items-center gap-2 w-full"
                >
                    <span class="font-mono text-sm text-zinc-700 grow">{{ $server['ip'] }}</span>
                    <x-button size="sm" icon="heroicon-o-clipboard" @click="copy('{{ $server['ip'] }}')"></x-button>
                </div>
            </x-form-row>
            <x-form-row label="Operating System">
                <span class="text-sm text-zinc-700 w-full">{{ $server['os'] }}</span>
            </x-form-row>
            <x-form-row label="Web Server">
                <span class="text-sm text-zinc-700 w-full">{{ $server['web_server'] }}</span>
            </x-form-row>
            <x-form-row label="PHP Version">
                <span class="text-sm text-zinc-700 w-full">{{ $server['php'] }}</span>
            </x-form-row>
            <x-form-row label="Document Root">
                <span class="font-mono text-xs text-zinc-700 w-full break-all">{{ $server['document_root'] }}</span>
            </x-form-row>
        </x-form-section>

        {{-- Services --}}
        <x-form-section heading="Services">
            @foreach ($services as $service)
                <x-form-row :label="$service['name']">
                    <div class="flex items-center justify-between w-full">
                        <span class="inline-flex items-center gap-1.5 text-sm {{ $service['status'] === 'running' ? 'text-emerald-700' : 'text-zinc-400' }}">
                            <span class="size-1.5 rounded-full {{ $service['status'] === 'running' ? 'bg-emerald-500' : 'bg-zinc-300' }}"></span>
                            {{ ucfirst($service['status']) }}
                        </span>
                        <div class="flex items-center gap-1">
                            @if ($service['status'] === 'running')
                                <x-button size="sm">Restart</x-button>
                                <x-button size="sm" variant="danger-text">Stop</x-button>
                            @else
                                <x-button size="sm" variant="success-text">Start</x-button>
                            @endif
                        </div>
                    </div>
                </x-form-row>
            @endforeach
        </x-form-section>

    </div>
</x-layouts.site>
