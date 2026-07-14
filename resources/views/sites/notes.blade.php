<x-layouts.site>
    <x-slot:left>
        <x-site-settings-nav />
    </x-slot:left>

    <livewire:sites.update-site-notes :domain="$site" />
</x-layouts.site>
