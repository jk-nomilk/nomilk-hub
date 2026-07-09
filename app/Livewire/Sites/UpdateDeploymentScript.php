<?php

namespace App\Livewire\Sites;

use App\Models\Site;
use Illuminate\View\View;
use Livewire\Component;

class UpdateDeploymentScript extends Component
{
    public Site $site;

    public string $script = '';

    public function mount(string $domain): void
    {
        $this->site = Site::where('domain', $domain)->firstOrFail();
        $this->script = $this->site->deployment_script ?? '';
    }

    public function clearForm(): void
    {
        $this->script = $this->site->deployment_script ?? '';
    }

    public function save(): void
    {
        $this->validate([
            'script' => 'nullable|string|max:65535',
        ]);

        $this->site->update([
            'deployment_script' => $this->script ?: null,
        ]);

        $this->dispatch('toast', message: 'Deployment script saved.');
    }

    public function render(): View
    {
        return view('livewire.sites.update-deployment-script');
    }
}
