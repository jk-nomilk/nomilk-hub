<?php

namespace App\Livewire;

use App\Models\Site;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class MaintenanceList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $status = '';

    public string $sortBy = 'updated_at';

    public string $sortDirection = 'desc';

    public function sort(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'desc';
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
        $query = Site::query()
            ->with('latestUpdateRun')
            ->withCount([
                'updateRuns as failed_count' => fn ($q) => $q->where('status', 'failed'),
                'updateRuns as running_count' => fn ($q) => $q->where('status', 'running'),
                'updateLogs as core_count' => fn ($q) => $q->where('type', 'core'),
                'updateLogs as plugin_count' => fn ($q) => $q->where('type', 'plugin'),
                'updateLogs as mu_plugin_count' => fn ($q) => $q->where('type', 'mu-plugin'),
            ])
            ->when($this->search, fn ($q) => $q->where('domain', 'like', "%{$this->search}%"))
            ->when($this->status === 'updating', fn ($q) => $q->whereHas('updateRuns', fn ($q) => $q->where('status', 'running')))
            ->when($this->status === 'updated', fn ($q) => $q->whereHas('updateRuns', fn ($q) => $q->where('status', 'completed'))
                ->whereDoesntHave('updateRuns', fn ($q) => $q->whereIn('status', ['running', 'failed'])))
            ->when($this->status === 'failed', fn ($q) => $q->whereHas('updateRuns', fn ($q) => $q->where('status', 'failed')));

        $allowedSorts = ['domain', 'auto_update', 'updated_at'];
        $sortBy = in_array($this->sortBy, $allowedSorts) ? $this->sortBy : 'updated_at';

        $sites = $query->orderBy($sortBy, $this->sortDirection)->paginate(20);

        $counts = Site::query()
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN EXISTS (SELECT 1 FROM site_update_runs WHERE site_update_runs.site_id = sites.id AND status = 'running') THEN 1 ELSE 0 END) as updating,
                SUM(CASE WHEN EXISTS (SELECT 1 FROM site_update_runs WHERE site_update_runs.site_id = sites.id AND status = 'completed')
                         AND NOT EXISTS (SELECT 1 FROM site_update_runs WHERE site_update_runs.site_id = sites.id AND status IN ('running', 'failed')) THEN 1 ELSE 0 END) as updated,
                SUM(CASE WHEN EXISTS (SELECT 1 FROM site_update_runs WHERE site_update_runs.site_id = sites.id AND status = 'failed') THEN 1 ELSE 0 END) as failing
            ")
            ->first();

        return view('livewire.maintenance-list', compact('sites', 'counts'));
    }
}
