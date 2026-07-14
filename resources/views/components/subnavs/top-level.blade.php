@php
    $active = collect($navItems)->search(fn ($item) => request()->routeIs($item['activePattern'] ?? $item['route'])) ?: 0;
@endphp

<x-subnav :items="$navItems" :active="$active" />
