<div x-data="{ open: false }" @open-delete-modal.window="open = true" @keydown.escape.window="open = false">
    <x-form-section heading="Danger Zone" heading-class="text-rose-600" description="Remove this site from the hub and optionally from connected services.">
        <x-form-row label="Remove from Hub" description="Deletes the site from the hub only. GitHub and WHM are left untouched.">
            <x-button variant="danger-text" icon="heroicon-o-trash" wire:click="confirmDelete('hub')">Delete</x-button>
        </x-form-row>

        <x-form-row label="Remove from Hub & GitHub" description="Deletes the site from the hub and archives the GitHub repository.">
            <x-button variant="danger-text" icon="heroicon-o-trash" wire:click="confirmDelete('hub_github')">Delete</x-button>
        </x-form-row>

        <x-form-row label="Remove from Hub, GitHub & WHM" description="Full removal — deletes from the hub, archives GitHub, and removes the account from WHM.">
            <x-button variant="danger-text" icon="heroicon-o-trash" wire:click="confirmDelete('hub_github_whm')">Delete</x-button>
        </x-form-row>
    </x-form-section>

    <x-modal>
        <div class="flex items-start gap-4 mb-5">
            <div class="flex items-center justify-center size-10 rounded-xl corner-squircle bg-rose-100 shrink-0">
                <x-heroicon-o-exclamation-triangle class="size-5 text-rose-600" />
            </div>
            <div>
                <h3 class="font-medium text-zinc-900">
                    @if ($scope === 'hub') Remove from Hub
                    @elseif ($scope === 'hub_github') Remove from Hub & GitHub
                    @else Remove from Hub, GitHub & WHM
                    @endif
                </h3>
                <p class="text-sm text-zinc-500 mt-1">
                    @if ($scope === 'hub') <strong class="text-zinc-700">{{ $site->domain }}</strong> will be removed from the hub. GitHub and WHM are untouched.
                    @elseif ($scope === 'hub_github') <strong class="text-zinc-700">{{ $site->domain }}</strong> will be removed from the hub and the GitHub repository will be archived.
                    @else <strong class="text-zinc-700">{{ $site->domain }}</strong> will be fully removed — hub, GitHub repository, and WHM account.
                    @endif
                </p>
            </div>
        </div>

        <div class="flex justify-end gap-2 mt-5">
            <x-button @click="open = false">Cancel</x-button>
            <x-button variant="danger" wire:click="delete" loadingTarget="delete">
                Confirm Delete
            </x-button>
        </div>
    </x-modal>
</div>
