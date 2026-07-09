<?php

namespace App\Support;

class DatabaseGui
{
    /** @return array<string, array{label: string, app: string}> */
    public static function all(): array
    {
        return [
            'tableplus' => ['label' => 'TablePlus',  'app' => '/Applications/TablePlus.app'],
            'sequel-ace' => ['label' => 'Sequel Ace', 'app' => '/Applications/Sequel Ace.app'],
            'sequel-pro' => ['label' => 'Sequel Pro', 'app' => '/Applications/Sequel Pro.app'],
        ];
    }

    /** @return array<string, array{label: string, app: string}> */
    public static function installed(): array
    {
        return collect(static::all())
            ->filter(fn ($gui) => is_dir($gui['app']))
            ->all();
    }

    public static function buildUrl(string $gui, string $host, string $user, string $password, string $database): ?string
    {
        $h = rawurlencode($host);
        $u = rawurlencode($user);
        $p = rawurlencode($password);
        $d = rawurlencode($database);

        return match ($gui) {
            'tableplus' => "tableplus://open?host={$h}&user={$u}&password={$p}&database={$d}&driver=MySQL",
            'sequel-ace' => "sequelace://mysql/?host={$h}&user={$u}&password={$p}&database={$d}",
            'sequel-pro' => "sequelpro://mysql/?host={$h}&user={$u}&password={$p}&database={$d}",
            default => null,
        };
    }
}
