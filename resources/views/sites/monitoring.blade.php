<x-layouts.site>
    <x-slot:left>
        <x-monitoring-nav />
    </x-slot:left>

    @php
        $entries = [
            ['time' => '2026-07-07 08:23:11', 'level' => 'ERROR',   'message' => 'Call to undefined function wp_get_attachment_image_src() in /var/www/html/wp-content/themes/orion/functions.php on line 234'],
            ['time' => '2026-07-07 08:18:45', 'level' => 'ERROR',   'message' => 'Uncaught TypeError: Cannot read properties of null (reading \'post_title\') in /var/www/html/wp-content/plugins/woocommerce/includes/class-wc-product.php on line 88'],
            ['time' => '2026-07-07 08:15:03', 'level' => 'WARNING', 'message' => 'Cannot modify header information - headers already sent by /var/www/html/wp-includes/functions.php on line 1612'],
            ['time' => '2026-07-07 08:12:44', 'level' => 'WARNING', 'message' => 'mysqli::query(): Couldn\'t fetch mysqli — trying to reconnect'],
            ['time' => '2026-07-07 07:30:01', 'level' => 'ERROR',   'message' => 'Maximum execution time of 30 seconds exceeded in /var/www/html/wp-content/plugins/woocommerce/includes/data-stores/class-wc-product-data-store-cpt.php on line 401'],
            ['time' => '2026-07-07 07:11:55', 'level' => 'WARNING', 'message' => 'file_get_contents(): Failed to open stream: Connection timed out for https://api.example.com/products'],
            ['time' => '2026-07-06 14:52:03', 'level' => 'ERROR',   'message' => 'Allowed memory size of 268435456 bytes exhausted in /var/www/html/wp-includes/class-wp-query.php on line 3724'],
            ['time' => '2026-07-06 11:30:44', 'level' => 'WARNING', 'message' => 'Cannot modify header information - headers already sent by /var/www/html/wp-includes/plugin.php on line 205'],
        ];

        $levelConfig = [
            'ERROR'   => ['badge' => 'bg-red-50 text-red-600',     'dot' => 'bg-red-500',    'text' => 'text-red-700',    'time' => 'text-red-400'],
            'WARNING' => ['badge' => 'bg-amber-50 text-amber-600', 'dot' => 'bg-amber-500',  'text' => 'text-amber-700',  'time' => 'text-amber-400/70'],
        ];
    @endphp

    <div x-data="{
        open: false,
        entry: null,
        select(e) { this.entry = e; this.open = true; },
        highlight(msg) {
            let t = msg
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');

            // Exception/error type names: TypeError, RuntimeException, etc.
            t = t.replace(/\b([A-Z][a-zA-Z]*(?:Error|Exception|Warning|Notice))\b/g,
                '<span class=\'text-red-400 font-semibold\'>$1</span>');

            // File paths
            t = t.replace(/(\/[^\s]+\.php)/g,
                '<span class=\'text-slate-400\'>$1</span>');

            // 'on line N'
            t = t.replace(/\b(on line )(\d+)/g,
                '<span class=\'text-zinc-500\'>$1</span><span class=\'text-amber-400 font-semibold\'>$2</span>');

            // Function calls: name()
            t = t.replace(/\b([a-zA-Z_][a-zA-Z0-9_]*)\(\)/g,
                '<span class=\'text-violet-400\'>$1</span>()');

            // Quoted strings
            t = t.replace(/'([^']*)'/g,
                '\'<span class=\'text-emerald-400\'>$1</span>\'');

            return t;
        }
    }">

        <x-panel :padding="false">
            <div class="flex items-center justify-between px-6 py-5 border-b border-zinc-100">
                <div>
                    <h3 class="font-medium text-zinc-900">Error Log</h3>
                    <p class="text-xs text-zinc-400 mt-0.5">{{ count($entries) }} warnings and errors</p>
                </div>
                <x-button size="sm" icon="heroicon-o-arrow-down-tray">Download full log</x-button>
            </div>

            <div class="divide-y divide-zinc-100">
                @foreach ($entries as $entry)
                    @php $l = $levelConfig[$entry['level']]; @endphp
                    <button
                        type="button"
                        @click="select(@js($entry))"
                        class="w-full flex items-center gap-4 px-6 py-4 text-left hover:bg-zinc-50 transition-colors group cursor-pointer"
                    >
                        <div class="size-2 rounded-full shrink-0 {{ $l['dot'] }}"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-mono truncate text-zinc-900">{{ $entry['message'] }}</p>
                            <p class="text-xs mt-0.5 text-zinc-400">{{ \Carbon\Carbon::parse($entry['time'])->format('M j, H:i') }}</p>
                        </div>
                        <span class="text-xs font-medium px-1.5 py-0.5 rounded shrink-0 {{ $l['badge'] }}">{{ $entry['level'] }}</span>
                        <x-heroicon-o-chevron-right class="size-4 text-zinc-300 group-hover:text-zinc-400 transition-colors shrink-0" />
                    </button>
                @endforeach
            </div>
        </x-panel>

        <x-modal :open="'open'" maxWidth="max-w-2xl" :padding="false">
            <template x-if="entry">
                <div>
                    <div class="flex items-center gap-3 px-6 py-5 border-b border-zinc-100">
                        <span
                            class="text-xs font-medium px-1.5 py-0.5 rounded"
                            :class="entry.level === 'ERROR' ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600'"
                            x-text="entry.level"
                        ></span>
                        <span class="text-sm text-zinc-400 font-mono" x-text="entry.time"></span>
                    </div>
                    <div class="bg-zinc-950 rounded-b-2xl px-6 py-5">
                        <p class="text-sm font-mono text-zinc-300 leading-relaxed break-all whitespace-pre-wrap" x-html="highlight(entry.message)"></p>
                    </div>
                </div>
            </template>
        </x-modal>

    </div>

</x-layouts.site>
