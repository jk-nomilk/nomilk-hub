<x-layouts.site>
    @php
        $errorLogs = [
            ['time' => '2026-07-07 08:23:11', 'level' => 'ERROR',   'message' => 'Call to undefined function wp_get_attachment_image_src() in /var/www/html/wp-content/themes/orion/functions.php on line 234'],
            ['time' => '2026-07-07 08:18:45', 'level' => 'ERROR',   'message' => 'Uncaught TypeError: Cannot read properties of null (reading \'post_title\') in /var/www/html/wp-content/plugins/woocommerce/includes/class-wc-product.php on line 88'],
            ['time' => '2026-07-07 08:15:03', 'level' => 'WARNING', 'message' => 'Cannot modify header information - headers already sent by /var/www/html/wp-includes/functions.php on line 1612'],
            ['time' => '2026-07-07 08:12:44', 'level' => 'WARNING', 'message' => 'mysqli::query(): Couldn\'t fetch mysqli — trying to reconnect'],
            ['time' => '2026-07-07 07:58:20', 'level' => 'NOTICE',  'message' => 'Undefined index: post_type in /var/www/html/wp-includes/post.php on line 512'],
            ['time' => '2026-07-07 07:44:09', 'level' => 'NOTICE',  'message' => 'Undefined variable: current_user in /var/www/html/wp-content/themes/orion/header.php on line 12'],
            ['time' => '2026-07-07 07:30:01', 'level' => 'ERROR',   'message' => 'Maximum execution time of 30 seconds exceeded in /var/www/html/wp-content/plugins/woocommerce/includes/data-stores/class-wc-product-data-store-cpt.php on line 401'],
            ['time' => '2026-07-07 07:11:55', 'level' => 'WARNING', 'message' => 'file_get_contents(): Failed to open stream: Connection timed out for https://api.example.com/products'],
        ];

        $accessLogs = [
            ['time' => '2026-07-07 08:23:55', 'method' => 'GET',  'path' => '/wp-admin/admin-ajax.php',          'status' => 200, 'size' => '1.2 KB',  'ip' => '94.18.22.10'],
            ['time' => '2026-07-07 08:23:41', 'method' => 'POST', 'path' => '/wp-login.php',                     'status' => 302, 'size' => '0 B',     'ip' => '94.18.22.10'],
            ['time' => '2026-07-07 08:22:17', 'method' => 'GET',  'path' => '/',                                 'status' => 200, 'size' => '48.3 KB', 'ip' => '185.2.14.77'],
            ['time' => '2026-07-07 08:21:03', 'method' => 'GET',  'path' => '/shop/product/orion-t-shirt/',      'status' => 200, 'size' => '62.1 KB', 'ip' => '37.120.8.92'],
            ['time' => '2026-07-07 08:19:48', 'method' => 'GET',  'path' => '/.env',                             'status' => 404, 'size' => '0 B',     'ip' => '103.21.244.1'],
            ['time' => '2026-07-07 08:17:22', 'method' => 'POST', 'path' => '/wp-json/wc/v3/orders',             'status' => 201, 'size' => '3.4 KB',  'ip' => '94.18.22.10'],
            ['time' => '2026-07-07 08:14:59', 'method' => 'GET',  'path' => '/wp-content/plugins/wordfence/',    'status' => 403, 'size' => '0 B',     'ip' => '45.155.204.8'],
            ['time' => '2026-07-07 08:12:30', 'method' => 'GET',  'path' => '/wp-cron.php',                      'status' => 200, 'size' => '0 B',     'ip' => '127.0.0.1'],
            ['time' => '2026-07-07 08:09:11', 'method' => 'POST', 'path' => '/wp-admin/admin-ajax.php',          'status' => 500, 'size' => '0 B',     'ip' => '94.18.22.10'],
            ['time' => '2026-07-07 08:05:44', 'method' => 'GET',  'path' => '/sitemap.xml',                      'status' => 200, 'size' => '14.8 KB', 'ip' => '66.249.66.12'],
        ];

        $levelConfig = [
            'ERROR'   => 'bg-red-950/60 text-red-400',
            'WARNING' => 'bg-amber-950/60 text-amber-400',
            'NOTICE'  => 'bg-blue-950/60 text-blue-400',
        ];

        $statusConfig = fn(int $code) => match(true) {
            $code >= 500 => ['badge' => 'bg-red-950/60 text-red-400',    'text' => 'text-red-400'],
            $code >= 400 => ['badge' => 'bg-amber-950/60 text-amber-400', 'text' => 'text-amber-400'],
            $code >= 300 => ['badge' => 'bg-blue-950/60 text-blue-400',   'text' => 'text-blue-400'],
            default      => ['badge' => 'bg-zinc-800 text-zinc-400',      'text' => 'text-zinc-400'],
        };

        $methodConfig = [
            'GET'    => 'text-emerald-400',
            'POST'   => 'text-sky-400',
            'PUT'    => 'text-violet-400',
            'DELETE' => 'text-red-400',
        ];
    @endphp

    <div class="space-y-6">

        {{-- Error Log --}}
        <x-panel :padding="false">
            <div class="flex items-center justify-between px-5 py-4 border-b border-border">
                <div>
                    <h3 class="font-medium text-sm text-zinc-900">Error Log</h3>
                    <p class="text-xs text-zinc-400 mt-0.5">{{ count($errorLogs) }} entries</p>
                </div>
                <x-button size="sm" icon="heroicon-o-arrow-down-tray">Download</x-button>
            </div>

            <div class="bg-zinc-950 rounded-b-2xl overflow-hidden">
                <div class="overflow-x-auto max-h-80 overflow-y-auto font-mono text-xs divide-y divide-zinc-800/60">
                    @foreach ($errorLogs as $entry)
                        <div class="flex items-start gap-3 px-5 py-2.5 hover:bg-zinc-800/40 transition-colors">
                            <span class="text-zinc-500 shrink-0 mt-0.5">{{ $entry['time'] }}</span>
                            <span class="shrink-0 px-1.5 py-0.5 rounded text-2xs font-semibold {{ $levelConfig[$entry['level']] }}">{{ $entry['level'] }}</span>
                            <span class="text-zinc-300 leading-relaxed break-all">{{ $entry['message'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </x-panel>

        {{-- Access Log --}}
        <x-panel :padding="false">
            <div class="flex items-center justify-between px-5 py-4 border-b border-border">
                <div>
                    <h3 class="font-medium text-sm text-zinc-900">Access Log</h3>
                    <p class="text-xs text-zinc-400 mt-0.5">{{ count($accessLogs) }} entries</p>
                </div>
                <x-button size="sm" icon="heroicon-o-arrow-down-tray">Download</x-button>
            </div>

            <div class="bg-zinc-950 rounded-b-2xl overflow-hidden">
                <div class="overflow-x-auto max-h-80 overflow-y-auto font-mono text-xs divide-y divide-zinc-800/60">
                    @foreach ($accessLogs as $entry)
                        @php $status = $statusConfig($entry['status']); @endphp
                        <div class="flex items-center gap-3 px-5 py-2.5 hover:bg-zinc-800/40 transition-colors">
                            <span class="text-zinc-500 shrink-0">{{ $entry['time'] }}</span>
                            <span class="text-zinc-600 shrink-0 w-24 truncate">{{ $entry['ip'] }}</span>
                            <span class="shrink-0 w-10 font-semibold {{ $methodConfig[$entry['method']] ?? 'text-zinc-400' }}">{{ $entry['method'] }}</span>
                            <span class="text-zinc-300 flex-1 truncate">{{ $entry['path'] }}</span>
                            <span class="shrink-0 px-1.5 py-0.5 rounded text-2xs font-semibold {{ $status['badge'] }}">{{ $entry['status'] }}</span>
                            <span class="text-zinc-500 shrink-0 w-14 text-right">{{ $entry['size'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </x-panel>

    </div>
</x-layouts.site>
