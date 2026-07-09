<div x-data="{ open: false }" @keydown.escape.window="open = false">
    <x-form-section heading="Delete Account" heading-class="text-rose-600" description="Permanently delete your account and all associated data.">
        <x-form-row description="Once your account is deleted, all data will be permanently removed and cannot be recovered. Please be certain before proceeding.">
            <x-button variant="danger-text" icon="heroicon-o-trash" @click="open = true">Delete Account</x-button>
        </x-form-row>
    </x-form-section>

    <x-modal>
        <div class="flex items-start gap-4 mb-5">
            <div class="flex items-center justify-center size-10 rounded-xl corner-squircle bg-rose-100 shrink-0">
                <x-heroicon-o-exclamation-triangle class="size-5 text-rose-600" />
            </div>
            <div>
                <h3 class="font-medium text-zinc-900">Are you sure?</h3>
                <p class="text-sm text-zinc-500 mt-0.5">This action is irreversible. Enter your password to confirm.</p>
            </div>
        </div>

        <form wire:submit="delete">
            <x-inputs.text
                wire:model="password"
                type="password"
                label="Password"
                placeholder="Your current password"
                autocomplete="current-password"
                :error="$errors->first('password')"
            />

            <div class="flex justify-end gap-2 mt-5">
                <x-button @click="open = false">Cancel</x-button>
                <x-button type="submit" variant="danger" loadingTarget="delete">Delete Account</x-button>
            </div>
        </form>
    </x-modal>
</div>
