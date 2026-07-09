<?php

namespace App\Livewire\Sites;

use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;

class WordpressPlugins extends Component
{
    public string $search = '';

    /** @return array<int, array<string, mixed>> */
    #[Computed]
    public function plugins(): array
    {
        $plugins = [
            ['name' => 'WooCommerce', 'version' => '8.6.1', 'author' => 'Automattic', 'description' => 'An open-source eCommerce solution built for WordPress.', 'active' => true, 'update' => null],
            ['name' => 'Yoast SEO Premium', 'version' => '22.4', 'author' => 'Team Yoast', 'description' => 'The first true all-in-one SEO solution for WordPress, including on-page content analysis.', 'active' => true, 'update' => null],
            ['name' => 'WP Rocket', 'version' => '3.15.11', 'author' => 'WP Media', 'description' => 'The best WordPress performance and caching plugin.', 'active' => true, 'update' => '3.16.0'],
            ['name' => 'Gravity Forms', 'version' => '2.8.3', 'author' => 'Gravity Forms', 'description' => 'Easily create web forms and manage form entries within WordPress.', 'active' => true, 'update' => null],
            ['name' => 'Wordfence Security', 'version' => '7.11.4', 'author' => 'Wordfence', 'description' => 'Protect your website with the most comprehensive WordPress security plugin.', 'active' => false, 'update' => '7.11.5'],
            ['name' => 'Polylang Pro', 'version' => '3.6.2', 'author' => 'WP SYNTEX', 'description' => 'Making WordPress multilingual — fast, lightweight, no overhead.', 'active' => false, 'update' => null],
            ['name' => 'WP Mail SMTP', 'version' => '4.0.1', 'author' => 'WPForms', 'description' => 'Improve your WordPress email deliverability and manage all your email settings.', 'active' => true, 'update' => null],
        ];

        return $this->filterBySearch($plugins);
    }

    /** @return array<int, array<string, mixed>> */
    #[Computed]
    public function muPlugins(): array
    {
        $muPlugins = [
            ['name' => 'Orion', 'version' => '1.0.0', 'author' => 'NoMilk', 'description' => 'Core framework powering the site — handles routing, performance, and custom post type architecture.'],
            ['name' => 'NoMilk Core', 'version' => '1.0.0', 'author' => 'NoMilk', 'description' => 'Shared utilities, hooks, and integrations used across all NoMilk-managed sites.'],
            ['name' => 'Advanced Custom Fields Pro', 'version' => '6.2.9', 'author' => 'WP Engine', 'description' => 'Customise WordPress with powerful, professional and intuitive fields.'],
        ];

        return $this->filterBySearch($muPlugins);
    }

    /** @param array<int, array<string, mixed>> $items */
    private function filterBySearch(array $items): array
    {
        if (! $this->search) {
            return $items;
        }

        return array_values(array_filter(
            $items,
            fn ($p) => str_contains(strtolower($p['name']), strtolower($this->search))
                || str_contains(strtolower($p['description']), strtolower($this->search))
        ));
    }

    public function render(): View
    {
        return view('livewire.sites.wordpress-plugins');
    }
}
