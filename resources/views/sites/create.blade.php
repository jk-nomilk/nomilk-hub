<x-layouts.app :breadcrumbs="[
    \App\Support\Breadcrumbs::navSegment($navItems, 'sites.index'),
    ['label' => 'New Site', 'url' => route('sites.create'), 'icon' => null, 'icon_color' => 'zinc-400', 'siblings' => null],
]">
@push('subnav')
    <x-subnavs.top-level />
@endpush
    <h1 class="font-medium text-2xl mb-6">New Site</h1>

    <x-form-section heading="Site Details" description="Basic information about the site you want to add.">
        <x-inputs.text label="Domain Name" placeholder="example.com" layout="inline"
            instruction="The primary domain for this site." />
        <x-inputs.select label="PHP Version" layout="inline"
            instruction="The PHP version to run this site on."
            :options="['8.4' => 'PHP 8.4', '8.3' => 'PHP 8.3', '8.2' => 'PHP 8.2', '8.1' => 'PHP 8.1']"
            placeholder="Select a version" />
        <x-inputs.text label="Database Name" placeholder="my_site_db" layout="inline" />
        <div class="flex justify-end">
            <x-button variant="primary">Create Site</x-button>
        </div>
    </x-form-section>
</x-layouts.app>
