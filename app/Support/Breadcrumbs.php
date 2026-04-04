<?php

namespace App\Support;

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

    /** @return array<int, array{label: string, color: string}> */
    public static function allSites(): array
    {
        return [
            ['label' => 'fredslund.dk',     'color' => 'sky-600'],
            ['label' => 'pley.gg',          'color' => 'orange-600'],
            ['label' => 'my-site.dev',      'color' => 'lime-600'],
            ['label' => 'awesome-site.dk',  'color' => 'purple-600'],
            ['label' => 'devhub.io',        'color' => 'rose-600'],
            ['label' => 'codeforge.dev',    'color' => 'blue-700'],
            ['label' => 'buildstack.app',   'color' => 'purple-600'],
            ['label' => 'frontendlab.com',  'color' => 'green-700'],
            ['label' => 'apiworkshop.dev',  'color' => 'indigo-600'],
            ['label' => 'pixelpipeline.io', 'color' => 'pink-600'],
            ['label' => 'bytecraft.dev',    'color' => 'yellow-800'],
            ['label' => 'stacksmith.com',   'color' => 'sky-700'],
            ['label' => 'devloom.io',       'color' => 'fuchsia-600'],
            ['label' => 'codemint.dev',     'color' => 'lime-700'],
            ['label' => 'scriptwell.com',   'color' => 'violet-600'],
            ['label' => 'hackforge.io',     'color' => 'emerald-700'],
            ['label' => 'techfoundry.dev',  'color' => 'orange-700'],
            ['label' => 'modulrhub.com',    'color' => 'cyan-700'],
            ['label' => 'bitworks.dev',     'color' => 'rose-700'],
            ['label' => 'compilezone.io',   'color' => 'blue-800'],
        ];
    }

    /**
     * Build a site-level segment with a searchable site switcher.
     *
     * @param  array<int, array{label: string, color: string}>  $sites
     * @return array{label: string, url: string, icon: null, icon_color: string, searchable: bool, siblings: array, siblings_footer: string}
     */
    public static function siteSegment(string $label, string $url, string $color, array $sites): array
    {
        return [
            'label' => $label,
            'url' => $url,
            'icon' => null,
            'icon_color' => $color,
            'searchable' => true,
            'siblings' => collect($sites)->map(fn ($site) => [
                'label' => $site['label'],
                'url' => route('sites.show', $site['label']),
                'icon_color' => $site['color'],
                'active' => $site['label'] === $label,
            ])->all(),
            'siblings_footer' => 'sites.create',
        ];
    }
}
