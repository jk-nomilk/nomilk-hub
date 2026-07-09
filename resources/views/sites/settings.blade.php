<x-layouts.site>
    <x-slot:left>
        <x-site-settings-nav />
    </x-slot:left>

    <div class="space-y-6">
        <livewire:sites.update-site-settings :domain="$site" />

        <livewire:sites.update-site-notes :domain="$site" />

        <livewire:sites.delete-site :domain="$site" />
    </div>
</x-layouts.site>
