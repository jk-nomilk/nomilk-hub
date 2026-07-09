<?php

namespace App\Livewire\Sites;

use App\Models\Site;
use Illuminate\View\View;
use Livewire\Component;

class UpdateSiteMaintenance extends Component
{
    public Site $site;

    public bool $autoUpdate = false;

    public bool $autoUpdateCore = true;

    public bool $autoUpdatePlugins = true;

    public bool $autoUpdateMuPlugins = true;

    public string $autoUpdateSchedule = 'daily';

    public function mount(string $domain): void
    {
        $this->site = Site::where('domain', $domain)->firstOrFail();
        $this->autoUpdate = $this->site->auto_update;
        $this->autoUpdateCore = $this->site->auto_update_core;
        $this->autoUpdatePlugins = $this->site->auto_update_plugins;
        $this->autoUpdateMuPlugins = $this->site->auto_update_mu_plugins;
        $this->autoUpdateSchedule = $this->site->auto_update_schedule ?? 'daily';
    }

    public function save(): void
    {
        $this->validate([
            'autoUpdateSchedule' => 'required|in:daily,weekly,monthly',
        ]);

        if ($this->autoUpdate && ! $this->autoUpdateCore && ! $this->autoUpdatePlugins && ! $this->autoUpdateMuPlugins) {
            $this->addError('autoUpdateItems', 'Select at least one item to auto update.');

            return;
        }

        $this->site->update([
            'auto_update' => $this->autoUpdate,
            'auto_update_core' => $this->autoUpdateCore,
            'auto_update_plugins' => $this->autoUpdatePlugins,
            'auto_update_mu_plugins' => $this->autoUpdateMuPlugins,
            'auto_update_schedule' => $this->autoUpdateSchedule,
        ]);

        $this->dispatch('toast', message: 'Auto update settings saved.');
    }

    public function clearForm(): void
    {
        $this->autoUpdate = $this->site->auto_update;
        $this->autoUpdateCore = $this->site->auto_update_core;
        $this->autoUpdatePlugins = $this->site->auto_update_plugins;
        $this->autoUpdateMuPlugins = $this->site->auto_update_mu_plugins;
        $this->autoUpdateSchedule = $this->site->auto_update_schedule ?? 'daily';
    }

    public function render(): View
    {
        return view('livewire.sites.update-site-maintenance');
    }
}
