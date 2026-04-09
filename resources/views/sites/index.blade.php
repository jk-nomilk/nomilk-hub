<x-layouts.app :breadcrumbs="[\App\Support\Breadcrumbs::navSegment($navItems)]">
@push('subnav')
    <x-subnavs.top-level />
@endpush
    @php
        $sites = [
            ['label' => 'fredslund.dk',     'color' => 'sky-600',     'status' => 'active',     'php' => '8.3', 'deployed' => '2 min ago'],
            ['label' => 'pley.gg',           'color' => 'orange-600',  'status' => 'deploying',  'php' => '8.2', 'deployed' => 'just now'],
            ['label' => 'my-site.dev',       'color' => 'lime-600',    'status' => 'active',     'php' => '8.3', 'deployed' => '1 hour ago'],
            ['label' => 'awesome-site.dk',   'color' => 'purple-600',  'status' => 'error',      'php' => '8.1', 'deployed' => '3 days ago'],
            ['label' => 'devhub.io',          'color' => 'rose-600',    'status' => 'active',     'php' => '8.3', 'deployed' => '5 min ago'],
            ['label' => 'codeforge.dev',      'color' => 'blue-700',    'status' => 'inactive',   'php' => '8.2', 'deployed' => '2 weeks ago'],
            ['label' => 'buildstack.app',     'color' => 'purple-600',  'status' => 'active',     'php' => '8.3', 'deployed' => '1 day ago'],
            ['label' => 'frontendlab.com',    'color' => 'green-700',   'status' => 'active',     'php' => '8.3', 'deployed' => '30 min ago'],
        ];

        $statusConfig = [
            'active'    => ['dot' => 'bg-emerald-500', 'text' => 'text-emerald-700', 'bg' => 'bg-emerald-50',  'label' => 'Active'],
            'deploying' => ['dot' => 'bg-blue-500 animate-pulse', 'text' => 'text-blue-700', 'bg' => 'bg-blue-50', 'label' => 'Deploying'],
            'error'     => ['dot' => 'bg-red-500',     'text' => 'text-red-700',     'bg' => 'bg-red-50',     'label' => 'Error'],
            'inactive'  => ['dot' => 'bg-zinc-400',    'text' => 'text-zinc-500',    'bg' => 'bg-zinc-100',   'label' => 'Inactive'],
        ];
    @endphp

    {{-- Toolbar --}}
    <div class="flex items-center gap-3 mb-4">
        <div class="relative flex-1 max-w-xs">
            <x-heroicon-o-magnifying-glass class="size-4 text-zinc-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
            <input type="text" placeholder="Search sites…" class="w-full pl-9 pr-4 py-2 text-sm bg-white border border-zinc-200 rounded-xl corner-squircle focus:outline-none focus:border-zinc-400" />
        </div>
        <div class="ml-auto flex items-center gap-2">
            <x-button href="{{ route('sites.create') }}" icon="heroicon-o-plus" variant="primary">New Site</x-button>
        </div>
    </div>

    {{-- Sites list --}}
    <div class="bg-white border border-zinc-200 rounded-2xl corner-squircle overflow-hidden">
        <ul class="divide-y divide-zinc-100">
            @foreach($sites as $site)
                @php $status = $statusConfig[$site['status']]; @endphp
                <li>
                    <a href="{{ route('sites.show', $site['label']) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-zinc-50 transition-colors group">
                        {{-- Avatar --}}
                        <div class="flex items-center justify-center size-9 rounded-xl corner-squircle bg-{{ $site['color'] }} text-white font-medium text-sm shrink-0">
                            {{ strtoupper($site['label'][0]) }}
                        </div>

                        {{-- Domain + status --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-zinc-900 truncate">{{ $site['label'] }}</span>
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2 py-0.5 rounded-full {{ $status['bg'] }} {{ $status['text'] }}">
                                    <span class="size-1.5 rounded-full {{ $status['dot'] }}"></span>
                                    {{ $status['label'] }}
                                </span>
                            </div>
                            <div class="text-xs text-zinc-400 mt-0.5">Deployed {{ $site['deployed'] }}</div>
                        </div>

                        {{-- Meta --}}
                        <div class="hidden sm:flex items-center gap-6 text-xs text-zinc-400 shrink-0">
                            <div class="flex items-center gap-1.5">
                                <x-heroicon-o-cpu-chip class="size-3.5" />
                                PHP {{ $site['php'] }}
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity shrink-0">
                            <x-button size="sm" icon="heroicon-o-globe-alt">Visit</x-button>
                            <x-button size="sm" icon="heroicon-o-arrow-down-tray" variant="primary">Deploy</x-button>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</x-layouts.app>