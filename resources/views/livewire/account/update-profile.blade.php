<div
    x-data="{
        dirty: false,
        check() {
            const name = this.$el.querySelector('[name=name]')?.value ?? '';
            const email = this.$el.querySelector('[name=email]')?.value ?? '';
            this.dirty = name !== @js($name) || email !== @js($email);
        }
    }"
    @input.capture="check()"
    @toast.window="dirty = false"
>
    <x-form-section heading="General" description="General settings related to your profile.">
        <x-inputs.avatar
            wire:model="avatar"
            label="Avatar"
            layout="inline"
            :uploadKey="$uploadKey"
            :avatar="$avatar ? $avatar->temporaryUrl() : (Auth::user()->avatar ? Storage::url(Auth::user()->avatar) : null)"
            :initials="strtoupper(substr(Auth::user()->name, 0, 1))"
            :removable="! $avatar && (bool) Auth::user()->avatar"
            accept="image/*"
            instruction="Select an avatar"
        />

        <x-inputs.text wire:model="name" label="Name" name="name" autocomplete="name" layout="inline" instruction="Your full name" :error="$errors->first('name')" />

        <x-inputs.text wire:model="email" label="Email" type="email" name="email" autocomplete="email" layout="inline" instruction="Your email address" :error="$errors->first('email')" />

        <x-form-actions :alwaysShow="(bool) $avatar" resetAction="$wire.clearForm()" />
    </x-form-section>
</div>
