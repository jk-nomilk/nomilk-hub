<x-layouts.site>
    <x-slot:left>
        <x-maintenance-nav />
    </x-slot:left>

    @php
        $typeConfig = [
            'core'      => ['label' => 'WordPress', 'color' => 'text-sky-700 bg-sky-50'],
            'plugin'    => ['label' => 'Plugin',    'color' => 'text-violet-700 bg-violet-50'],
            'mu-plugin' => ['label' => 'MU Plugin', 'color' => 'text-indigo-700 bg-indigo-50'],
        ];
    @endphp

    <div class="space-y-6">

        <x-panel :padding="false">
            <div class="flex items-center justify-between px-6 py-5">
                <div>
                    <h3 class="font-medium text-zinc-900">{{ $run->started_at?->format('D, M j Y \a\t H:i') }}</h3>
                    <p class="text-sm text-zinc-500 mt-0.5">
                        {{ $run->started_at?->diffForHumans() }}
                        @if ($run->started_at && $run->completed_at)
                            · {{ $run->started_at->diffInSeconds($run->completed_at) }}s
                        @endif
                    </p>
                </div>
                <a href="{{ route('sites.site-maintenance', $site) }}" class="text-sm text-zinc-500 hover:text-zinc-700 flex items-center gap-1.5">
                    <x-heroicon-m-arrow-left class="size-4" />
                    Back to history
                </a>
            </div>
        </x-panel>

        <x-panel :padding="false">
            <div class="px-6 py-5 border-b border-zinc-100">
                <h3 class="font-medium text-zinc-900">Updated items</h3>
            </div>

            @if ($logs->isEmpty())
                <div class="px-6 py-12 text-center text-sm text-zinc-400">No items in this run.</div>
            @else
                <div class="divide-y divide-zinc-100">
                    @foreach ($logs as $log)
                        @php $tc = $typeConfig[$log->type] ?? ['label' => $log->type, 'color' => 'text-zinc-600 bg-zinc-100']; @endphp
                        <div class="flex items-center gap-4 px-6 py-3.5">
                            <div class="size-2 rounded-full shrink-0 {{ $log->status === 'completed' ? 'bg-emerald-500' : 'bg-red-500' }}"></div>
                            <span class="text-xs font-medium px-1.5 py-0.5 rounded {{ $tc['color'] }} shrink-0">
                                {{ $tc['label'] }}
                            </span>
                            <span class="text-sm text-zinc-900 flex-1">
                                {{ $log->name ?? 'WordPress' }}
                            </span>
                            @if ($log->version_from && $log->version_to)
                                <span class="text-xs text-zinc-400 font-mono shrink-0">{{ $log->version_from }} → {{ $log->version_to }}</span>
                            @endif
                            @if ($log->status === 'failed' && $log->error_message)
                                <span class="text-xs text-red-500 shrink-0 max-w-xs truncate">{{ $log->error_message }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </x-panel>

    </div>
</x-layouts.site>
