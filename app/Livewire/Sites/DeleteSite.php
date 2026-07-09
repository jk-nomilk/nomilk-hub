<?php

namespace App\Livewire\Sites;

use App\Models\Site;
use Illuminate\View\View;
use Livewire\Component;

class DeleteSite extends Component
{
    public Site $site;

    public string $scope = '';

    public function mount(string $domain): void
    {
        $this->site = Site::where('domain', $domain)->firstOrFail();
    }

    public function confirmDelete(string $scope): void
    {
        $this->scope = $scope;
        $this->dispatch('open-delete-modal');
    }

    public function delete(): void
    {
        // GitHub and WHM removal will be implemented when integrations are built.
        $this->site->delete();

        $this->redirect(route('sites.index'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.sites.delete-site');
    }
}
