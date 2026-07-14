<div
    x-data="{
        dirty: false,
        check() {
            this.dirty = ['current_password', 'password', 'password_confirmation']
                .some(name => (this.$el.querySelector(`[name=${name}]`)?.value ?? '') !== '');
        }
    }"
    @input.capture="check()"
    @toast.window="dirty = false"
>
    <x-form-section heading="Password" description="Ensure your account is using a strong password.">
        <x-inputs.password wire:model="currentPassword" label="Current Password" name="current_password" autocomplete="current-password" layout="inline" instruction="Enter your current password to confirm this change" :error="$errors->first('currentPassword')" />

        <x-inputs.password wire:model="password" label="New Password" name="password" autocomplete="new-password" layout="inline" instruction="New password must be at least 12 characters" :strength="true" :error="$errors->first('password')" />

        <x-inputs.password wire:model="passwordConfirmation" label="Confirm Password" name="password_confirmation" autocomplete="new-password" instruction="Re-enter your new password to confirm" layout="inline" />

        <x-slot:footer>
            <x-form-actions resetAction="$wire.clearForm()" />
        </x-slot:footer>
    </x-form-section>
</div>
