<div x-data="{ showRollback: false, rollbackRelease: null }">

    <x-modal open="showRollback" title="Rollback release">
        <p class="text-sm text-zinc-500">Are you sure you want to rollback to release</p>
        <p class="font-mono text-sm font-medium text-zinc-900 mt-1" x-text="rollbackRelease"></p>
        <div class="flex justify-end gap-2 mt-6">
            <x-button @click="showRollback = false">Cancel</x-button>
            <x-button variant="danger" @click="showRollback = false; $dispatch('toast', { message: 'Rollback initiated.', type: 'success' })">
                Rollback
            </x-button>
        </div>
    </x-modal>
    @php
        $statusConfig = [
            'success' => ['dot' => 'bg-emerald-500', 'text' => 'text-emerald-700', 'bg' => 'bg-emerald-50', 'label' => 'Success'],
            'failed'  => ['dot' => 'bg-red-500',     'text' => 'text-red-700',     'bg' => 'bg-red-50',     'label' => 'Failed'],
        ];
    @endphp

    <x-table>
            <thead>
                <tr class="border-b border-zinc-200 text-zinc-500 font-medium">
                    <th class="text-left px-6 py-4 w-px">By</th>
                    <th class="text-left py-4 pr-12 whitespace-nowrap">When</th>
                    <th class="text-left pr-12 whitespace-nowrap">Duration</th>
                    <th class="text-left pr-12 whitespace-nowrap">Release</th>
                    <th class="text-right pr-6 whitespace-nowrap">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @foreach ($deployments as $deployment)
                    @php $s = $statusConfig[$deployment['status']]; @endphp
                    <tr>
                        <td class="pl-6 py-4 w-px">
                            @if (isset($deployment['initiator']['email']))
                                @if ($userAvatar)
                                    <img
                                        src="{{ $userAvatar }}"
                                        title="{{ $deployment['initiator']['name'] }}"
                                        alt="{{ $deployment['initiator']['name'] }}"
                                        class="size-7 rounded-xl corner-squircle object-cover"
                                    >
                                @else
                                    <div
                                        title="{{ $deployment['initiator']['name'] }}"
                                        class="flex items-center justify-center size-7 text-xs font-medium text-white rounded-xl corner-squircle"
                                        style="background-color: var(--color-{{ $userColor }})"
                                    >
                                        {{ strtoupper(substr($deployment['initiator']['name'], 0, 1)) }}
                                    </div>
                                @endif
                            @elseif (($deployment['initiator']['type'] ?? null) === 'system')
                                <div title="System" class="flex items-center justify-center size-7 bg-zinc-100 rounded-xl corner-squircle text-zinc-500">
                                    @svg('heroicon-s-cog-6-tooth', 'size-3.5')
                                </div>
                            @else
                                <div
                                    title="{{ $deployment['initiator']['name'] }}"
                                    class="flex items-center justify-center size-7 bg-zinc-100 rounded-xl corner-squircle text-zinc-500"
                                >
                                    @svg($deployment['initiator']['icon'], 'size-3.5')
                                </div>
                            @endif
                        </td>
                        <td class="py-4 pr-12 text-zinc-500 whitespace-nowrap" title="{{ $deployment['time'] }}">
                            {{ \Carbon\Carbon::parse($deployment['time'])->diffForHumans() }}
                        </td>
                        <td class="pr-12 py-4 text-zinc-500 whitespace-nowrap">
                            {{ $deployment['duration'] }}
                        </td>
                        <td class="pr-12 py-4 whitespace-nowrap">
                            @if (!empty($deployment['release']))
                                @if (!empty($deployment['current']))
                                    <div class="flex items-center gap-1.5" title="Current release">
                                        <span class="font-mono text-xs text-emerald-600">{{ $deployment['release'] }}</span>
                                        <span class="text-emerald-500">
                                            @svg('heroicon-s-check-circle', 'size-4')
                                        </span>
                                    </div>
                                @else
                                    <button
                                        type="button"
                                        title="Rollback to {{ $deployment['release'] }}"
                                        class="flex items-center gap-1.5 group/release"
                                        @click.stop="rollbackRelease = '{{ $deployment['release'] }}'; showRollback = true"
                                    >
                                        <span class="font-mono text-xs text-zinc-400 group-hover/release:text-zinc-700 transition-colors">{{ $deployment['release'] }}</span>
                                        <span class="opacity-0 group-hover/release:opacity-100 transition-opacity text-zinc-400">
                                            @svg('heroicon-o-arrow-uturn-left', 'size-3.5')
                                        </span>
                                    </button>
                                @endif
                            @else
                                <span class="text-zinc-300">—</span>
                            @endif
                        </td>
                        <td class="pr-6 py-4 text-right">
                            <span class="inline-flex items-center gap-1.5 font-medium px-2 py-0.5 rounded-full {{ $s['bg'] }} {{ $s['text'] }}">
                                <span class="size-1.5 rounded-full {{ $s['dot'] }}"></span>
                                {{ $s['label'] }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
    </x-table>

    @if ($deployments->hasPages())
        <div class="mt-4">
            {{ $deployments->links() }}
        </div>
    @endif
</div>
