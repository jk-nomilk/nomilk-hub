<div x-data="{ dirty: false }">
    <x-form-section heading="Appearance" description="Customise how this site appears in the hub and extension.">

        <div>
            <x-inputs.wrapper label="Icon" layout="inline" instruction="Shown in the site list.">

                {{-- Preview + Source tabs --}}
                <div class="flex items-center justify-end gap-3">
                    <div
                        class="flex items-center justify-center size-10 rounded-xl corner-squircle shrink-0 overflow-hidden transition-colors duration-150"
                        style="background-color: var(--color-{{ $color }})"
                    >
                        @if ($iconSource === 'upload' && $iconImage)
                            <img src="{{ $iconImage->temporaryUrl() }}" class="size-full object-cover">
                        @elseif ($iconSource === 'upload' && $site->icon_image && ! $pendingRemoveIcon)
                            <img src="{{ Storage::url($site->icon_image) }}" class="size-full object-cover">
                        @elseif ($iconSource === 'auto')
                            <img src="https://www.google.com/s2/favicons?domain={{ $site->domain }}&sz=64" class="size-full object-cover">
                        @else
                            <span class="text-white font-semibold text-sm">{{ strtoupper($site->domain[0]) }}</span>
                        @endif
                    </div>

                    <x-tabs>
                        @foreach (['auto' => 'Auto', 'upload' => 'Upload', 'color' => 'Color'] as $value => $label)
                            <x-tabs.item :active="$iconSource === $value" wire:click="$set('iconSource', '{{ $value }}')">{{ $label }}</x-tabs.item>
                        @endforeach
                    </x-tabs>
                </div>

            </x-inputs.wrapper>

            @if ($iconSource === 'auto')
                <div class="mt-5 pt-5 border-t border-dashed border-zinc-200">
                    <x-inputs.wrapper layout="inline" instruction="Favicon fetched automatically. Falls back to the selected color if none is found." />
                </div>
            @endif

            @if ($iconSource === 'upload')
                <div class="mt-5 pt-5 border-t border-dashed border-zinc-200">
                    <x-inputs.wrapper layout="inline" instruction="Personalise the site with a custom logo or image. JPG or PNG, max 2MB.">
                        <div wire:key="icon-upload-{{ $uploadKey }}" x-data="{}">
                            <div class="flex items-center justify-end gap-3">
                                <input x-ref="fileInput" type="file" wire:model="iconImage" accept="image/*" class="sr-only">
                                <x-button type="button" @click="$refs.fileInput.click()">{{ ($site->icon_image && ! $pendingRemoveIcon) || $iconImage ? 'Change image' : 'Choose image' }}</x-button>
                                @if ($iconImage)
                                    <x-button type="button" variant="danger-text" wire:click="clearIconImage" icon="heroicon-o-trash" />
                                @elseif ($site->icon_image && ! $pendingRemoveIcon)
                                    <x-button type="button" variant="danger-text" wire:click="removeIcon" icon="heroicon-o-trash" />
                                @endif
                            </div>
                        </div>
                    </x-inputs.wrapper>
                </div>
            @endif

            @if ($iconSource === 'color')
                <div class="mt-5 pt-5 border-t border-dashed border-zinc-200">
                    <x-inputs.wrapper layout="inline" instruction="Select a color for the site icon.">
                        <div class="flex flex-wrap justify-end gap-2.5">
                            @foreach (['red-600', 'rose-600', 'orange-600', 'amber-600', 'yellow-500', 'lime-600', 'green-700', 'emerald-600', 'teal-600', 'cyan-600', 'sky-600', 'blue-600', 'blue-700', 'indigo-600', 'violet-600', 'purple-600', 'fuchsia-600', 'pink-600', 'stone-600', 'gray-600', 'zinc-600'] as $c)
                                <button
                                    type="button"
                                    wire:click="$set('color', '{{ $c }}')"
                                    class="size-6 rounded-full transition-all duration-100 cursor-pointer {{ $color === $c ? 'ring-2 ring-offset-1 ring-offset-white' : 'hover:scale-105' }}"
                                    style="background-color: var(--color-{{ $c }}); --tw-ring-color: var(--color-{{ $c }})"
                                    title="{{ $c }}"
                                ></button>
                            @endforeach
                        </div>
                    </x-inputs.wrapper>
                </div>
            @endif
        </div>

        <x-slot:footer>
            <x-form-actions
                resetAction="$wire.clearForm()"
                :alwaysShow="(bool) $iconImage || $pendingRemoveIcon || $color !== $site->color || $iconSource !== $site->icon_source"
            />
        </x-slot:footer>
    </x-form-section>
</div>
