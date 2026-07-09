<x-layouts.site>
    <x-slot:left>
        <x-server-nav />
    </x-slot:left>

    <livewire:sites.update-site-env :domain="$site" />
</x-layouts.site>
