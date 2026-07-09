<x-layouts.site>
    <x-slot:left>
        <x-wordpress-nav />
    </x-slot:left>

    <x-form-section heading="Search Replace" description="Search and replace strings across the WordPress database. Use with caution — this operation cannot be undone.">

        <x-inputs.text
            label="Search for"
            layout="inline"
            placeholder="https://old-domain.com"
        />

        <x-inputs.text
            label="Replace with"
            layout="inline"
            placeholder="https://new-domain.com"
        />

        <x-slot:footer>
            <div class="flex items-center justify-between px-6 py-4">
                <p class="text-xs text-zinc-400">Runs <span class="font-mono">wp search-replace</span> via WP-CLI.</p>
                <x-button variant="danger" icon="heroicon-o-magnifying-glass">Run Search Replace</x-button>
            </div>
        </x-slot:footer>

    </x-form-section>
</x-layouts.site>
