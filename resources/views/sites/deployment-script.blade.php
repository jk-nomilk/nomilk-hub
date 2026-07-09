<x-layouts.site>
    <x-slot:left>
        <x-deployments-nav />
    </x-slot:left>

    <livewire:sites.update-deployment-script :domain="$site" />
</x-layouts.site>
