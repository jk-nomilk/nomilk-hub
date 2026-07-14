<?php

namespace App\Livewire\Sites;

use App\Models\Site;
use Illuminate\View\View;
use Livewire\Component;

class ToggleProtected extends Component
{
    public Site $site;

    public bool $isProtected = false;

    public function mount(string $domain): void
    {
        $this->site = Site::where('domain', $domain)->firstOrFail();
        $this->isProtected = (bool) $this->site->protected;
    }

    public function toggle(): void
    {
        $this->isProtected = ! $this->isProtected;
        $this->site->update(['protected' => $this->isProtected]);

        $message = $this->isProtected ? 'Site is now protected.' : 'Site protection removed.';
        $this->dispatch('toast', message: $message);
    }

    public function render(): View
    {
        return view('livewire.sites.toggle-protected');
    }
}
