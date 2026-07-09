<?php

namespace App\Livewire\Sites;

use App\Models\Site;
use Illuminate\View\View;
use Livewire\Component;

class UpdateSiteNotes extends Component
{
    public Site $site;

    public string $notes = '';

    public function mount(string $domain): void
    {
        $this->site = Site::where('domain', $domain)->firstOrFail();
        $this->notes = $this->site->notes ?? '';
    }

    public function clearForm(): void
    {
        $this->notes = $this->site->notes ?? '';
    }

    public function save(): void
    {
        $this->validate([
            'notes' => 'nullable|string|max:10000',
        ]);

        $this->site->update([
            'notes' => $this->notes ?: null,
        ]);

        $this->dispatch('toast', message: 'Notes saved.');
    }

    public function render(): View
    {
        return view('livewire.sites.update-site-notes');
    }
}
