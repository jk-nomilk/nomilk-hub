<?php

namespace App\Livewire\Sites;

use App\Models\Site;
use Illuminate\View\View;
use Livewire\Component;

class UpdateSiteEnv extends Component
{
    public Site $site;

    /** @var array<int, array{key: string, value: string, masked: bool}> */
    public array $variables = [];

    public function mount(string $domain): void
    {
        $this->site = Site::where('domain', $domain)->firstOrFail();
        $this->variables = collect($this->site->env_variables ?? [])
            ->map(fn ($value, $key) => ['key' => $key, 'value' => $value, 'masked' => true])
            ->values()
            ->all();
    }

    public function addVariable(): void
    {
        $this->variables[] = ['key' => '', 'value' => '', 'masked' => false];
    }

    public function removeVariable(int $index): void
    {
        array_splice($this->variables, $index, 1);
    }

    public function toggleMask(int $index): void
    {
        $this->variables[$index]['masked'] = ! $this->variables[$index]['masked'];
    }

    public function save(): void
    {
        $this->validate([
            'variables.*.key' => 'required|string|max:255|distinct',
            'variables.*.value' => 'nullable|string',
        ], [
            'variables.*.key.distinct' => 'Each key must be unique.',
        ]);

        $env = collect($this->variables)
            ->filter(fn ($v) => $v['key'] !== '')
            ->keyBy('key')
            ->map(fn ($v) => $v['value'])
            ->all();

        $this->site->update(['env_variables' => $env]);

        foreach ($this->variables as $i => $_) {
            $this->variables[$i]['masked'] = true;
        }

        $this->dispatch('toast', message: 'Environment variables saved.');
        $this->dispatch('env-saved');
    }

    public function render(): View
    {
        return view('livewire.sites.update-site-env');
    }
}
