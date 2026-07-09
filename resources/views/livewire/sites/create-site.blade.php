<div>
    <x-form-section heading="Site Details" description="Basic information about the site you want to add.">
        <x-inputs.text wire:model="siteName" name="site_name" label="Site Name" placeholder="example.com" layout="inline" instruction="Site name" />
        <x-inputs.text wire:model="domainName" name="domain_name" label="Domain Name" placeholder="example.com" layout="inline" instruction="The primary domain for this site." />
        <x-inputs.select wire:model="customer" name="customer" label="Customer" layout="inline" instruction="Select a customer" :options="['Customer 1', 'Customer 2']" placeholder="Select a customer" />
        <x-inputs.select wire:model="plan" name="plan" label="Plan" layout="inline" instruction="Select a plan" :options="['120 GB RAM - 50 GB SSD - 4 Core']" placeholder="Select a plan" />
        <x-inputs.select wire:model="type" name="type" label="Type" layout="inline" instruction="Select what kind of type this site is" placeholder="Select a type">
            <x-inputs.select.option value="wp-orion" label="WP Orion">
                <x-icon-badge icon="heroicon-o-rocket-launch" class="-ml-1.5" />
            </x-inputs.select.option>
            <x-inputs.select.option value="wordpress" label="WordPress">
                <x-icon-badge icon="si-wordpress" color="sky-500" class="-ml-1.5" />
            </x-inputs.select.option>
            <x-inputs.select.option value="bedrock-sage" label="Bedrock & Sage">
                <x-icon-badge icon="si-roots" color="blue-600" class="-ml-1.5" />
            </x-inputs.select.option>
        </x-inputs.select>
        <x-inputs.toggle wire:model="advanced" name="show_advanced" label="Advanced" instruction="Configure additional options" layout="inline" />
        <div x-show="$wire.advanced" x-cloak>
            <x-inputs.select wire:model="phpVersion" :default="'8.4'" name="php_version" label="PHP Version" layout="inline" instruction="The PHP version to run this site on." :options="['8.4' => 'PHP 8.4', '8.3' => 'PHP 8.3', '8.2' => 'PHP 8.2', '8.1' => 'PHP 8.1']" placeholder="Select a version" />
        </div>
        <div x-show="$wire.advanced" x-cloak>
            <x-inputs.text wire:model="databaseName" name="database_name" label="Database Name" placeholder="my_site_db" instruction="Will default to domain name" layout="inline" />
        </div>
        <div x-show="$wire.advanced" x-cloak>
            <x-inputs.toggle wire:model="multisite" name="multisite" label="Multisite" instruction="This site should be multisite" layout="inline" />
        </div>
        <x-slot:footer>
            <div class="flex justify-end px-6 py-4">
                <x-button variant="primary" wire:click="create" loadingTarget="create">Create Site</x-button>
            </div>
        </x-slot:footer>
    </x-form-section>
</div>
