<?php

namespace App\Support;

use App\Models\Site;

class Breadcrumbs
{
    /**
     * Build a top-level nav segment, auto-detecting the active item from the current route.
     *
     * @param  array<int, array{label: string, route: string, icon: string, icon_color: string}>  $navItems
     * @return array{label: string, url: string, icon: string, icon_color: string, siblings: array}
     */
    public static function navSegment(array $navItems, ?string $forceRoute = null): array
    {
        $active = $forceRoute
            ? collect($navItems)->firstWhere('route', $forceRoute)
            : collect($navItems)->first(fn ($item) => request()->routeIs($item['route']));

        $active ??= $navItems[0];

        return [
            'label' => $active['label'],
            'url' => route($active['route']),
            'icon' => $active['icon'],
            'icon_color' => $active['icon_color'],
            'siblings' => collect($navItems)->map(fn ($item) => [
                'label' => $item['label'],
                'url' => route($item['route']),
                'icon' => $item['icon'],
                'active' => request()->routeIs($item['route']),
            ])->all(),
        ];
    }

    /** @return array<int, array{label: string, color: string, icon_url: string|null}> */
    public static function allSites(): array
    {
        return Site::orderBy('domain')
            ->get(['domain', 'color', 'icon_source', 'icon_image'])
            ->map(fn (Site $site) => [
                'label' => $site->domain,
                'color' => $site->color,
                'icon_url' => $site->iconUrl(),
            ])
            ->all();
    }

    /**
     * Build a site-level segment with a searchable site switcher.
     *
     * @param  array<int, array{label: string, color: string, icon_url: string|null}>  $sites
     * @return array{label: string, url: string, icon: null, icon_color: string, icon_url: string|null, searchable: bool, siblings: array, siblings_footer: string}
     */
    public static function siteSegment(string $label, string $url, string $color, ?string $iconUrl, array $sites): array
    {
        return [
            'label' => $label,
            'url' => $url,
            'icon' => null,
            'icon_color' => $color,
            'icon_url' => $iconUrl,
            'searchable' => true,
            'siblings' => collect($sites)->map(fn ($site) => [
                'label' => $site['label'],
                'url' => route('sites.show', $site['label']),
                'icon_color' => $site['color'],
                'icon_url' => $site['icon_url'],
                'active' => $site['label'] === $label,
            ])->all(),
            'siblings_footer' => 'sites.create',
        ];
    }
}
