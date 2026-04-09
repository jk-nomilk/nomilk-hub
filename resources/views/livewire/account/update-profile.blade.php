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
            instruction="Personalise your account with a photo. JPG or PNG, max 2MB."
        />

        <x-inputs.text wire:model="name" label="Name" name="name" autocomplete="name" layout="inline" instruction="Your full name as it will appear across the app." :error="$errors->first('name')" />

        <x-inputs.text wire:model="email" label="Email" type="email" name="email" autocomplete="email" layout="inline" instruction="Used for login and account notifications." :error="$errors->first('email')" />

        <x-slot:footer>
            <x-form-actions :alwaysShow="(bool) $avatar" resetAction="$wire.clearForm()" />
        </x-slot:footer>
    </x-form-section>
</div>
