<x-layouts.app>
    <div class="container mx-auto mt-60">
        <div class="flex items-end gap-4 mb-6">
            <x-button>Default</x-button>
            <x-button variant="primary">Primary</x-button>
            <x-button variant="filled">Filled</x-button>
            <x-button variant="danger">Danger</x-button>
            <x-button variant="success">Success</x-button>
            <x-button variant="ghost">Ghost</x-button>
        </div>
        <div class="flex items-end gap-4 mb-6">
            <x-button>Default</x-button>
            <x-button size="sm">Small</x-button>
            <x-button size="xs">Extra small</x-button>
        </div>
        <div class="flex items-end gap-4 mb-6">
            <x-button variant="primary" icon="heroicon-o-rocket-launch">Deploy Now</x-button>
            <x-button icon-trailing="heroicon-o-arrow-down-tray">Deploy Now</x-button>
            <x-button variant="primary" icon="heroicon-o-plus">New Site</x-button>
            <x-button icon="heroicon-o-plus"></x-button>
            <x-button variant="ghost" icon="heroicon-s-ellipsis-vertical"></x-button>
        </div>
        <div class="grid grid-cols-4 gap-4 mb-6">
            <x-panel span="2" heading="General">
                Panel content
            </x-panel>
            <x-panel span="2" heading="New Sites">
                Panel content
            </x-panel>
            <x-panel span="2" heading="New Site">

                <div class="space-y-4">
{{--                    <x-button icon="heroicon-m-ellipsis-horizontal"></x-button>--}}

                    <x-inputs.text name="new" label="Name" placeholder="Enter a name here" />
                    <x-inputs.number name="number" label="Number" placeholder="Enter a number here" />
                    <x-inputs.select icon="icon-cpanel"  name="whm_site" label="WHM Site" search :options="['1' => 'fredslund', '2' => 'pley', '3' => 'fermaten']" />
                    <x-inputs.select icon="si-github" name="github_repo" label="Github Repository" search :options="['1' => 'NoMilkWordpress/fredslund', '2' => 'NoMilkWordpress/pley', '3' => 'NoMilkWordpress/fermaten']" />
                    <x-inputs.select multiple icon="si-github" name="github_repo" label="Github Repository" search :options="['1' => 'NoMilkWordpress/fredslund', '2' => 'NoMilkWordpress/pley', '3' => 'NoMilkWordpress/fermaten']" />
{{--                    <x-inputs.select name="select" label="Server size" search multiple :options="['us' => 'United States', 'ca' => 'Canada', 'gb' => 'United Kingdom', 'de' => 'Germany', 'fr' => 'France', 'es' => 'Spain', 'it' => 'Italy', 'nl' => 'Netherlands', 'se' => 'Sweden', 'no' => 'Norway', 'dk' => 'Denmark', 'fi' => 'Finland', 'pt' => 'Portugal', 'ch' => 'Switzerland', 'at' => 'Austria', 'be'--}}
{{--   => 'Belgium', 'pl' => 'Poland', 'au' => 'Australia', 'nz' => 'New Zealand', 'jp' => 'Japan']" />--}}
                </div>

                <div class="flex items-end gap-4 mt-12 mb-6">
                    <x-button>Default</x-button>
                    <x-button variant="primary">Primary</x-button>
                    <x-button variant="filled">Filled</x-button>
                    <x-button variant="danger">Danger</x-button>
                    <x-button variant="success">Success</x-button>
                    <x-button variant="ghost">Ghost</x-button>
                </div>
            </x-panel>


            <svg class="size-6 animate-spin text-emerald-600" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path opacity="0.2" fill-rule="evenodd" clip-rule="evenodd" d="M12 19C15.866 19 19 15.866 19 12C19 8.13401 15.866 5 12 5C8.13401 5 5 8.13401 5 12C5 15.866 8.13401 19 12 19ZM12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="currentColor"></path>
                <path d="M2 12C2 6.47715 6.47715 2 12 2V5C8.13401 5 5 8.13401 5 12H2Z" fill="currentColor"></path>
                <circle cx="12" cy="12" r="3.5" fill="currentColor"></circle>
            </svg>
        </div>
    </div>
{{--    <div class="w-96 border border-slate-200 border-b-slate-300/80 bg-white rounded-2xl shadow-xs shadow-slate-950/5 corner-squircle p-6 text-slate-800 fixed bottom-4 right-4">--}}
{{--        <div class="text-sm font-medium"><x-heroicon-s-check class="inline-block size-5" />Site deployed successfully</div>--}}
{{--        <p class="text-sm">Come text here</p>--}}
{{--    </div>--}}

{{--    Overview--}}
{{--        -> Server info--}}
{{--        -> CPU usage--}}
{{--        -> Latest deployments--}}
{{--    Environments--}}
{{--    Maintenance--}}
{{--        -> Update now--}}
{{--        -> Autoupdate--}}
{{--    Deployments--}}
{{--        -> Deploy now--}}
{{--    Commits--}}
{{--    Backups--}}
{{--        -> Database Backup--}}
{{--        -> File Backup--}}
{{--    Test--}}
{{--    Log--}}
{{--        -> Error Log--}}
{{--        -> Access Log--}}
{{--    Settings--}}
{{--    ->  General--}}
{{--        ->  Server--}}
{{--        ->  Plan--}}
{{--        ->  GitHub Repo--}}
{{--        ->  Lock site--}}
{{--    ->  Deployments--}}
{{--        ->  Push to deploy--}}
{{--        ->  Zero Downtime--}}
{{--        ->  Deployment scripts--}}

    <div class="w-96 border border-border border-b-border-strong bg-surface text-content rounded-2xl shadow-xs shadow-slate-950/5 corner-squircle p-4 fixed bottom-4 right-4 dark:shadow-none">
        <div class="flex gap-2">
            <x-heroicon-m-check-circle class="inline-block size-5 text-emerald-600" />
            <div>
                <div class="text-sm font-medium">Site created successfully</div>
{{--                <div class="text-sm">Heysa</div>--}}
            </div>
            <x-heroicon-m-x-mark class="inline-block size-5 ml-auto cursor-pointer" />
        </div>
    </div>
</x-layouts.app>
