<div>
    <x-button
        wire:click="toggle"
        x-bind:class="{{ $isProtected ? 'true' : 'false' }} ? '!text-amber-600 !border-amber-300 !bg-amber-50 hover:!bg-amber-100' : ''"
    >
        @if ($isProtected)
            <span class="flex items-center gap-1.5">
                @svg('heroicon-o-lock-closed', 'size-4')
                Protected
            </span>
        @else
            <span class="flex items-center gap-1.5">
                @svg('heroicon-o-lock-open', 'size-4')
                Protect
            </span>
        @endif
    </x-button>
</div>
