<div
    x-data="{
        dirty: false,
        savedName: @js($name),
        savedEmail: @js($email),
        check() {
            const name = this.$el.querySelector('[name=name]')?.value ?? '';
            const email = this.$el.querySelector('[name=email]')?.value ?? '';
            const password = this.$el.querySelector('[name=password]')?.value ?? '';
            this.dirty = name !== this.savedName || email !== this.savedEmail || password !== '';
        }
    }"
    @input.capture="check()"
    @toast.window="savedName = $el.querySelector('[name=name]')?.value; savedEmail = $el.querySelector('[name=email]')?.value; dirty = false"
>
    <x-form-section heading="Account Details" description="Basic information and appearance for this account.">

        <div>
            <x-inputs.wrapper label="Avatar" layout="inline" instruction="Shown across the hub.">
                <div class="flex items-center justify-end gap-3">
                    <div
                        class="flex items-center justify-center size-10 rounded-xl corner-squircle shrink-0 overflow-hidden transition-colors duration-150"
                        style="background-color: var(--color-{{ $avatarColor }})"
                    >
                        @if ($avatarSource === 'upload' && $avatar && ! $pendingRemoveAvatar)
                            <img src="{{ $avatar->temporaryUrl() }}" class="size-full object-cover">
                        @elseif ($avatarSource === 'upload' && $account->avatar && ! $pendingRemoveAvatar)
                            <img src="{{ Storage::url($account->avatar) }}" class="size-full object-cover">
                        @else
                            <span class="text-white font-semibold text-sm">{{ strtoupper(substr($account->name, 0, 1)) }}</span>
                        @endif
                    </div>

                    <x-tabs>
                        @foreach (['upload' => 'Upload', 'color' => 'Color'] as $value => $label)
                            <x-tabs.item :active="$avatarSource === $value" wire:click="$set('avatarSource', '{{ $value }}')">{{ $label }}</x-tabs.item>
                        @endforeach
                    </x-tabs>
                </div>
            </x-inputs.wrapper>

            @if ($avatarSource === 'color')
                <div class="mt-5 pt-5 border-t border-dashed border-zinc-200">
                    <x-inputs.wrapper layout="inline" instruction="Select a color for the avatar.">
                        <div class="flex flex-wrap justify-end gap-2.5">
                            @foreach (['red-600', 'rose-600', 'orange-600', 'amber-600', 'yellow-500', 'lime-600', 'green-700', 'emerald-600', 'teal-600', 'cyan-600', 'sky-600', 'blue-600', 'blue-700', 'indigo-600', 'violet-600', 'purple-600', 'fuchsia-600', 'pink-600', 'stone-600', 'gray-600', 'zinc-600'] as $c)
                                <button
                                    type="button"
                                    wire:click="$set('avatarColor', '{{ $c }}')"
                                    class="size-6 rounded-full transition-all duration-100 cursor-pointer {{ $avatarColor === $c ? 'ring-2 ring-offset-1 ring-offset-white' : 'hover:scale-105' }}"
                                    style="background-color: var(--color-{{ $c }}); --tw-ring-color: var(--color-{{ $c }})"
                                    title="{{ $c }}"
                                ></button>
                            @endforeach
                        </div>
                    </x-inputs.wrapper>
                </div>
            @endif

            @if ($avatarSource === 'upload')
                <div class="mt-5 pt-5 border-t border-dashed border-zinc-200">
                    <x-inputs.wrapper layout="inline" instruction="JPG or PNG, max 2MB.">
                        <div wire:key="avatar-upload-{{ $uploadKey }}" x-data="{}">
                            <div class="flex items-center justify-end gap-3">
                                <input x-ref="fileInput" type="file" wire:model="avatar" accept="image/*" class="sr-only">
                                <x-button type="button" @click="$refs.fileInput.click()">{{ ($account->avatar && ! $pendingRemoveAvatar) || $avatar ? 'Change image' : 'Choose image' }}</x-button>
                                @if ($avatar)
                                    <x-button type="button" variant="danger-text" wire:click="clearAvatarImage" icon="heroicon-o-trash" />
                                @elseif ($account->avatar && ! $pendingRemoveAvatar)
                                    <x-button type="button" variant="danger-text" wire:click="removeAvatar" icon="heroicon-o-trash" />
                                @endif
                            </div>
                        </div>
                    </x-inputs.wrapper>
                </div>
            @endif
        </div>

        <x-inputs.text wire:model="name" label="Name" name="name" layout="inline" instruction="Full name as it appears across the hub." :error="$errors->first('name')" />
        <x-inputs.text wire:model="email" label="Email" type="email" name="email" layout="inline" instruction="Used for login." :error="$errors->first('email')" />
        <x-inputs.password wire:model="password" name="password" label="New Password" layout="inline" instruction="Leave blank to keep existing password." :strength="true" :error="$errors->first('password')" />

        <x-slot:footer>
            <x-form-actions
                resetAction="$wire.clearForm()"
                :alwaysShow="(bool) $avatar || $pendingRemoveAvatar || $avatarSource !== $account->avatar_source || $avatarColor !== ($account->avatar_color ?? 'zinc-600')"
            />
        </x-slot:footer>
    </x-form-section>
</div>
