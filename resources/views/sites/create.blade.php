<x-layouts.app centered :breadcrumbs="[
    \App\Support\Breadcrumbs::navSegment($navItems, 'sites.index'),
    ['label' => 'New Site', 'url' => route('sites.create'), 'icon' => null, 'icon_color' => 'zinc-400', 'siblings' => null],
]">
    @push('subnav')
        <x-subnavs.top-level />
    @endpush
    <h1 class="font-medium text-2xl mb-6">New Site</h1>

    <div x-data="{ advanced: false }">
        <x-form-section heading="Site Details" description="Basic information about the site you want to add.">
            <x-inputs.text name="site_name" label="Site Name" placeholder="example.com" layout="inline" instruction="Site name" />
            <x-inputs.text name="domain_name" label="Domain Name" placeholder="example.com" layout="inline" instruction="The primary domain for this site." />
            <x-inputs.select name="customer" label="Customer" layout="inline" instruction="Select a customer" :options="['Customer 1', 'Customer 2']" placeholder="Select a customer" />
            <x-inputs.select name="plan" label="Plan" layout="inline" instruction="Select a plan" :options="['120 GB RAM - 50 GB SSD - 4 Core']" placeholder="Select a plan" />
            <x-inputs.toggle name="show_advanced" label="Advanced" x-model="advanced" instruction="Configure additional options" layout="inline" />
            <div x-show="advanced" x-cloak>
                <x-inputs.select label="PHP Version" layout="inline" instruction="The PHP version to run this site on." :options="['8.4' => 'PHP 8.4', '8.3' => 'PHP 8.3', '8.2' => 'PHP 8.2', '8.1' => 'PHP 8.1']" placeholder="Select a version" />
            </div>
            <div x-show="advanced" x-cloak>
                <x-inputs.text label="Database Name" placeholder="my_site_db" instruction="Will defaults to domain name" layout="inline" />
            </div>
            <x-slot:footer>
                <div class="flex justify-end px-6 py-4 border-t border-border">
                    <x-button variant="primary">Create Site</x-button>
                </div>
            </x-slot:footer>
        </x-form-section>
    </div>
</x-layouts.app>
