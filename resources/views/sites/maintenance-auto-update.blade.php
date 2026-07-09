<x-layouts.site>
    <x-slot:left>
        <x-maintenance-nav />
    </x-slot:left>

    <livewire:sites.update-site-maintenance :domain="$site" />
</x-layouts.site>
