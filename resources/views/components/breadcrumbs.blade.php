@props(['segments' => []])

<div class="flex items-center gap-x-3">
    @foreach ($segments as $i => $segment)
        @if ($i > 0)
            <x-heroicon-o-slash class="size-3.5 text-zinc-500 -ml-1.5" />
        @endif
        <div class="flex">
            <a href="{{ $segment['url'] }}" wire:navigate class="flex items-center gap-x-2 font-medium text-zinc-500 hover:bg-zinc-100 p-1 pr-2 rounded-xl corner-squircle cursor-pointer">
                @if (!empty($segment['icon']))
                    <div class="flex items-center justify-center size-6 text-white text-xs rounded-xl corner-squircle shrink-0" style="background-color: var(--color-{{ $segment['icon_color'] ?? 'zinc-600' }})">
                        @svg($segment['icon'], 'size-3.5')
                    </div>
                @elseif (!empty($segment['icon_color']))
                    <div class="flex items-center justify-center size-6 text-white text-xs rounded-xl corner-squircle shrink-0" style="background-color: var(--color-{{ $segment['icon_color'] }})">
                        {{ strtoupper(substr($segment['label'], 0, 1)) }}
                    </div>
                @endif
                <span>{{ $segment['label'] }}</span>
            </a>

            @if (!empty($segment['siblings']))
                <x-dropdown size="lg">
                    <x-slot:trigger>
                        <button type="button" class="hover:bg-zinc-100 p-1 rounded-xl corner-squircle cursor-pointer" :class="{ 'bg-zinc-100': open }">
                            <x-heroicon-c-chevron-up-down class="size-4 text-zinc-500" />
                        </button>
                    </x-slot:trigger>

                    @if (!empty($segment['searchable']))
                        <div x-data="{ search: '' }">
                            <input x-model="search" class="w-full border-b border-zinc-200 mb-1 px-4 py-2 outline-none text-sm" placeholder="Search" />
                            <ul class="font-medium max-h-54 overflow-auto">
                                @foreach ($segment['siblings'] as $sibling)
                                    <li x-show="!search || '{{ strtolower($sibling['label']) }}'.includes(search.toLowerCase())">
                                        <a href="{{ $sibling['url'] }}" wire:navigate class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100 {{ $sibling['active'] ? 'bg-zinc-100' : '' }}">
                                            <div class="flex items-center justify-center size-4 text-white text-2xs rounded-xl corner-squircle mr-2 shrink-0" style="background-color: var(--color-{{ $sibling['icon_color'] ?? 'zinc-600' }})">
                                                {{ strtoupper(substr($sibling['label'], 0, 1)) }}
                                            </div>
                                            {{ $sibling['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            @if (!empty($segment['siblings_footer']))
                                <div class="border-t border-zinc-200 pt-1 mt-1">
                                    <a href="{{ route($segment['siblings_footer']) }}" wire:navigate class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-emerald-50 text-emerald-600">
                                        <x-heroicon-o-plus class="size-4 border border-emerald-600 rounded-xl corner-squircle mr-2" />New site
                                    </a>
                                </div>
                            @endif
                        </div>
                    @else
                        <ul class="font-medium space-y-0.5">
                            @foreach ($segment['siblings'] as $sibling)
                                <li>
                                    <a href="{{ $sibling['url'] }}" wire:navigate class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100 {{ $sibling['active'] ? 'bg-zinc-100' : '' }}">
                                        @svg($sibling['icon'], 'size-4 mr-2') {{ $sibling['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </x-dropdown>
            @endif
        </div>
    @endforeach
</div>
