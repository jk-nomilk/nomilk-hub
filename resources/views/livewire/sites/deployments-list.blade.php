<div>
    @php
        $statusConfig = [
            'success' => ['dot' => 'bg-emerald-500', 'text' => 'text-emerald-700', 'bg' => 'bg-emerald-50', 'label' => 'Success'],
            'failed'  => ['dot' => 'bg-red-500',     'text' => 'text-red-700',     'bg' => 'bg-red-50',     'label' => 'Failed'],
        ];
    @endphp

    <div class="border border-border [:where(&)]:border-b-border-strong [:where(&)]:bg-surface rounded-2xl shadow-xs shadow-zinc-950/5 corner-squircle overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-border font-medium text-zinc-800">
                    <th class="text-left px-6 py-4 w-px">Initiator</th>
                    <th class="text-left py-4 pr-12 whitespace-nowrap">Duration</th>
                    <th class="text-left pr-12 whitespace-nowrap">Initiated</th>
                    <th class="text-right pr-6 whitespace-nowrap">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @foreach ($deployments as $deployment)
                    @php $s = $statusConfig[$deployment['status']]; @endphp
                    <tr class="group hover:bg-zinc-50 transition-colors cursor-pointer">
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
                            @else
                                <div
                                    title="{{ $deployment['initiator']['name'] }}"
                                    class="flex items-center justify-center size-7 bg-zinc-100 rounded-xl corner-squircle text-zinc-500"
                                >
                                    @svg($deployment['initiator']['icon'], 'size-3.5')
                                </div>
                            @endif
                        </td>
                        <td class="py-4 pr-12 text-zinc-500 whitespace-nowrap">
                            {{ $deployment['duration'] }}
                        </td>
                        <td class="pr-12 py-4 text-zinc-500 whitespace-nowrap" title="{{ $deployment['time'] }}">
                            {{ \Carbon\Carbon::parse($deployment['time'])->diffForHumans() }}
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
        </table>
    </div>

    @if ($deployments->hasPages())
        <div class="mt-4">
            {{ $deployments->links() }}
        </div>
    @endif
</div>
