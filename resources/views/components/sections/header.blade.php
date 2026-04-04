@props(['breadcrumbs' => []])

<header>
    <nav class="flex items-center gap-x-8 text-sm px-6 py-4">
        <a href="/" class="size-8 rounded-xl corner-squircle cursor-pointer p-1 contain-paint">
            <x-logo class="w-auto h-6 text-emerald-700 rounded-xl corner-squircle" />
        </a>
        <x-breadcrumbs :segments="$breadcrumbs" />
        <div class="flex items-center gap-x-3 ml-auto">
            <x-search-popup />
            <x-notifications />
            <x-account />
        </div>
    </nav>
    @stack('subnav')
</header>
