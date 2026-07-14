<div
    x-data="{ canSubmit: true }"
    @password-strength.window="canSubmit = !$event.detail.weak || $event.detail.confirmed"
>
    <x-form-section heading="Account Details" description="Basic information for the new account.">
        <x-inputs.text wire:model="name" label="Name" name="name" layout="inline" instruction="Full name as it appears across the hub." :error="$errors->first('name')" />
        <x-inputs.text wire:model="email" label="Email" type="email" name="email" layout="inline" instruction="Used for login." :error="$errors->first('email')" />
        <x-inputs.password wire:model="password" name="password" label="Password" layout="inline" :showByDefault="true" :strength="true" :error="$errors->first('password')" />
        <x-slot:footer>
            <div class="flex justify-end px-6 py-4">
                <x-button variant="primary" wire:click="create" loadingTarget="create" x-bind:disabled="!canSubmit" x-bind:class="!canSubmit ? 'opacity-50 pointer-events-none' : ''">Create Account</x-button>
            </div>
        </x-slot:footer>
    </x-form-section>
</div>
