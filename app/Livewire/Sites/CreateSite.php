<?php

namespace App\Livewire\Sites;

use Illuminate\View\View;
use Livewire\Component;

class CreateSite extends Component
{
    public string $siteName = '';

    public string $domainName = '';

    public ?string $customer = null;

    public ?string $plan = null;

    public ?string $type = null;

    public bool $advanced = false;

    public string $phpVersion = '8.4';

    public string $databaseName = '';

    public bool $multisite = false;

    public function create(): void
    {
        dd([
            'site_name' => $this->siteName,
            'domain_name' => $this->domainName,
            'customer' => $this->customer,
            'plan' => $this->plan,
            'type' => $this->type,
            'php_version' => $this->phpVersion,
            'database_name' => $this->databaseName,
            'multisite' => $this->multisite,
        ]);
    }

    public function render(): View
    {
        return view('livewire.sites.create-site');
    }
}
