@props([
    'resetAction' => '$wire.clearForm()',
    'loadingTarget' => 'save',
    'alwaysShow' => false,
])

<div @if(! $alwaysShow) x-show="dirty" x-cloak @endif class="flex items-center justify-end gap-x-3 px-6 py-4">
    <x-button variant="ghost" @click="{{ ! $alwaysShow ? 'dirty = false; ' : '' }}{{ $resetAction }}">Reset</x-button>
    <x-button type="submit" variant="primary" wire:click="save" loadingTarget="{{ $loadingTarget }}">Save</x-button>
</div>
