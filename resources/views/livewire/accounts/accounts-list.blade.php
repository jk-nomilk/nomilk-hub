<div>
    {{-- Toolbar --}}
    <div class="flex items-center mb-4">
        <div class="flex-1">
            <div class="relative max-w-xs">
                <x-heroicon-o-magnifying-glass class="size-4 text-zinc-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input
                    wire:model.live.debounce.150ms="search"
                    type="text"
                    placeholder="Search accounts…"
                    class="w-full h-10 pl-9 pr-4 text-sm bg-white border border-zinc-200 rounded-xl corner-squircle focus:outline-none focus:border-zinc-400"
                />
            </div>
        </div>
        <div class="flex-1 flex justify-end">
            <x-button href="{{ route('accounts.create') }}" wire:navigate icon="heroicon-o-plus" variant="primary">New Account</x-button>
        </div>
    </div>

    {{-- List --}}
    <x-table>
        <thead>
            <tr class="border-b border-zinc-200 text-zinc-500 font-medium">
                <th class="text-left px-6 py-4 w-px"></th>
                <th class="text-left py-4 pr-12">Name</th>
                <th class="text-left py-4 pr-12">Email</th>
                <th class="text-left py-4 pr-12">Sites</th>
                <th class="text-right py-4 px-6">Created</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-100">
            @forelse ($accounts as $account)
                <tr class="group hover:bg-zinc-50 transition-colors cursor-pointer" onclick="window.location='{{ route('accounts.show', $account) }}'">
                    <td class="pl-6 py-4 w-px">
                        <div
                            class="flex items-center justify-center size-9 rounded-xl corner-squircle shrink-0 overflow-hidden"
                            style="background-color: var(--color-{{ $account->avatar_color ?? 'zinc-600' }})"
                        >
                            @if ($account->avatar)
                                <img src="{{ Storage::url($account->avatar) }}" class="size-full object-cover">
                            @else
                                <span class="text-white font-semibold text-sm">{{ strtoupper(substr($account->name, 0, 1)) }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <span class="font-medium text-zinc-900">{{ $account->name }}</span>
                        @if ($account->id === auth()->id())
                            <span class="ml-2 text-xs text-zinc-400">(you)</span>
                        @endif
                    </td>
                    <td class="pr-12 py-4 text-zinc-500 text-sm">{{ $account->email }}</td>
                    <td class="pr-12 py-4 text-zinc-500 text-sm">{{ $account->sites_count }}</td>
                    <td class="py-4 px-6 text-zinc-400 text-sm text-right whitespace-nowrap">{{ $account->created_at->format('d. M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-sm text-zinc-400">
                        No accounts found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </x-table>

    @if ($accounts->hasPages())
        <div class="mt-4">
            {{ $accounts->links() }}
        </div>
    @endif
</div>
