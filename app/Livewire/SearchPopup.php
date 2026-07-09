<?php

namespace App\Livewire;

use App\Models\Site;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;

class SearchPopup extends Component
{
    public string $query = '';

    /** @return array<int, array{label: string, url: string, icon: string, icon_color: string, type: string, iconUrl: string|null}> */
    #[Computed]
    public function results(): array
    {
        if (trim($this->query) === '') {
            return $this->defaults();
        }

        $nav = collect($this->defaults())
            ->filter(fn ($item) => str_contains(strtolower($item['label']), strtolower($this->query)))
            ->values()
            ->all();

        $sites = Site::where('domain', 'like', '%'.$this->query.'%')
            ->orderBy('domain')
            ->limit(10)
            ->get()
            ->map(fn (Site $site) => [
                'label' => $site->domain,
                'url' => route('sites.show', $site->domain),
                'icon' => 'heroicon-o-server-stack',
                'icon_color' => $site->color,
                'type' => 'site',
                'iconUrl' => $site->iconUrl(),
            ])
            ->all();

        return array_merge($nav, $sites);
    }

    /** @return array<int, array{label: string, url: string, icon: string, icon_color: string, type: string, iconUrl: null}> */
    #[Computed]
    public function defaults(): array
    {
        $show = ['Sites', 'Recipes', 'Settings'];

        return collect($this->navItems())
            ->filter(fn ($item) => in_array($item['label'], $show))
            ->map(fn ($item) => [
                'label' => $item['label'],
                'url' => route($item['route']),
                'icon' => $item['icon'],
                'icon_color' => $item['icon_color'],
                'type' => 'nav',
                'iconUrl' => null,
            ])
            ->values()
            ->all();
    }

    /** @return array<int, array{label: string, route: string, icon: string, icon_color: string}> */
    private function navItems(): array
    {
        return view()->shared('navItems', []);
    }

    public function render(): View
    {
        return view('livewire.search-popup');
    }
}
