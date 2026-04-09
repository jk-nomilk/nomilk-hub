@props([
    'label'       => null,
    'instruction' => null,
    'layout'      => 'stacked',
    'avatar'      => null,
    'initials'    => null,
    'uploadKey'   => 0,
    'removable'   => false,
])

<x-inputs.wrapper :label="$label" :instruction="$instruction" :layout="$layout" align="center" x-data="{}">
    <div class="flex items-center justify-end gap-x-3">
        <div class="shrink-0">
            @if ($avatar)
                <img src="{{ $avatar }}" class="size-10 rounded-xl corner-squircle object-cover">
            @elseif ($initials)
                <div class="flex items-center justify-center size-10 bg-green-600 text-white font-medium rounded-xl corner-squircle">{{ $initials }}</div>
            @endif
        </div>
        <div wire:key="file-input-{{ $uploadKey }}" x-data="{}">
            <input x-ref="fileInput" type="file" {{ $attributes->except('class') }} class="sr-only">
            <x-button type="button" @click="$refs.fileInput.click()">Choose image</x-button>
        </div>
        @if ($removable)
            <x-button variant="danger-text" wire:click="removeAvatar" loadingTarget="removeAvatar" icon="heroicon-o-trash" />
        @endif
    </div>
</x-inputs.wrapper>
