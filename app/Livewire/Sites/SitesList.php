<?php

namespace App\Livewire\Sites;

use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class SitesList extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'status')]
    public string $status = '';

    #[Url(as: 'sort')]
    public string $sortBy = 'domain';

    #[Url(as: 'dir')]
    public string $sortDirection = 'asc';

    public function sort(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function render(): View
    {
        $allowed = ['domain', 'type', 'php_version', 'status', 'deployed_at'];
        $sortBy = in_array($this->sortBy, $allowed) ? $this->sortBy : 'domain';

        $sites = auth()->user()
            ->sites()
            ->when($this->search, fn ($q) => $q->where('domain', 'like', "%{$this->search}%"))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->orderBy($sortBy, $this->sortDirection)
            ->paginate(15);

        $counts = auth()->user()
            ->sites()
            ->when($this->search, fn ($q) => $q->where('domain', 'like', "%{$this->search}%"))
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('livewire.sites.sites-list', compact('sites', 'counts'));
    }
}
