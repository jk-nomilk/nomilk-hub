<x-layouts.site>
    <x-slot:left>
        <x-maintenance-nav />
    </x-slot:left>

    @php
        $statusConfig = [
            'completed' => ['dot' => 'bg-emerald-500', 'text' => 'text-emerald-700', 'bg' => 'bg-emerald-50', 'label' => 'Completed'],
            'failed'    => ['dot' => 'bg-red-500',     'text' => 'text-red-700',     'bg' => 'bg-red-50',     'label' => 'Failed'],
            'running'   => ['dot' => 'bg-blue-500 animate-pulse', 'text' => 'text-blue-700', 'bg' => 'bg-blue-50', 'label' => 'Running'],
            'pending'   => ['dot' => 'bg-zinc-400',    'text' => 'text-zinc-500',    'bg' => 'bg-zinc-100',   'label' => 'Pending'],
        ];

        $latestRun = $runs->first();
        $grouped = $runs->groupBy(fn ($run) => $run->started_at?->format('Y-m-d'));
    @endphp

    <div class="space-y-6">

        <x-panel :padding="false">
            <div class="flex items-center justify-between px-6 py-5">
                <div>
                    <h3 class="font-medium text-zinc-900">Last updated</h3>
                    @if ($latestRun?->completed_at)
                        <p class="text-sm text-zinc-500 mt-0.5">
                            {{ $latestRun->completed_at->format('D, M j Y \a\t H:i') }} · {{ $latestRun->completed_at->diffForHumans() }}
                        </p>
                    @else
                        <p class="text-sm text-zinc-500 mt-0.5">Never</p>
                    @endif
                </div>
                <x-button icon="heroicon-o-arrow-path">Run now</x-button>
            </div>
        </x-panel>

        <x-panel :padding="false">
            <div class="px-6 py-5 border-b border-zinc-100">
                <h3 class="font-medium text-zinc-900">Update history</h3>
            </div>

            @if ($runs->isEmpty())
                <div class="px-6 py-12 text-center text-sm text-zinc-400">No update history yet.</div>
            @else
                <div class="divide-y divide-zinc-100">
                    @foreach ($grouped as $date => $dayRuns)
                        <div>
                            <div class="px-6 py-2.5 bg-zinc-50">
                                <p class="text-xs font-medium text-zinc-400">{{ \Carbon\Carbon::parse($date)->format('D, M j Y') }}</p>
                            </div>
                            @foreach ($dayRuns as $run)
                                @php $sc = $statusConfig[$run->status] ?? $statusConfig['pending']; @endphp
                                <a href="{{ route('sites.site-maintenance-run', ['site' => $site, 'run' => $run->id]) }}" class="flex items-center gap-4 px-6 py-3.5 hover:bg-zinc-50 transition-colors cursor-pointer">
                                    <div class="size-2 rounded-full shrink-0 {{ $sc['dot'] }}"></div>
                                    <div class="flex items-center gap-2 flex-1 min-w-0">
                                        @php
                                            $types = $run->logs->groupBy('type');
                                            $typeLabels = ['core' => 'WordPress', 'plugin' => 'Plugin', 'mu-plugin' => 'MU Plugin'];
                                            $typeColors = ['core' => 'text-sky-700 bg-sky-50', 'plugin' => 'text-violet-700 bg-violet-50', 'mu-plugin' => 'text-indigo-700 bg-indigo-50'];
                                        @endphp
                                        @foreach ($types as $type => $items)
                                            <span class="text-xs font-medium px-1.5 py-0.5 rounded {{ $typeColors[$type] ?? 'text-zinc-600 bg-zinc-100' }} shrink-0">
                                                @if ($type === 'core')
                                                    {{ $typeLabels[$type] }}
                                                @else
                                                    {{ $items->count() }}× {{ $typeLabels[$type] ?? $type }}
                                                @endif
                                            </span>
                                        @endforeach
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2 py-0.5 rounded-full {{ $sc['bg'] }} {{ $sc['text'] }} shrink-0">
                                        <span class="size-1.5 rounded-full {{ $sc['dot'] }}"></span>
                                        {{ $sc['label'] }}
                                    </span>
                                    <span class="text-xs text-zinc-400 shrink-0">{{ $run->started_at?->format('H:i') }}</span>
                                    <x-heroicon-m-chevron-right class="size-4 text-zinc-300 shrink-0" />
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endif
        </x-panel>

    </div>
</x-layouts.site>
