<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forge — forge-demo.on-forge.com</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-white text-slate-800 antialiased" style="font-family: 'Inter', sans-serif;">

<div class="min-h-screen flex flex-col text-sm">

    {{-- ===================== TOP NAV ===================== --}}
    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white shrink-0">
        <div class="flex items-center h-11 px-3 gap-0.5">

            {{-- Forge Logo --}}
            <a href="#" class="flex items-center justify-center size-7 rounded mr-1 shrink-0 hover:bg-slate-100">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="size-5">
                    <path fill="#F5620F" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    <path fill="#F5620F" d="M13.5 3.5 L13.5 20.5" stroke="#F5620F" stroke-width="2"/>
                    <rect width="24" height="24" fill="none"/>
                </svg>
                {{-- Simple F badge --}}
            </a>

            {{-- Forge icon replacement: simple orange F --}}
            {{-- Breadcrumb: Team --}}
            <button type="button" class="flex items-center gap-1 px-2 py-1 rounded text-xs font-medium text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                <span class="size-4 rounded bg-orange-500 flex items-center justify-center text-white text-[10px] font-bold shrink-0">F</span>
                Frontier
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-3 text-slate-400">
                    <path fill-rule="evenodd" d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                </svg>
            </button>

            {{-- Server --}}
            <button type="button" class="flex items-center gap-1.5 px-2 py-1 rounded text-xs font-medium text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                <span class="size-3 rounded-full bg-amber-400 shrink-0"></span>
                summer-lake
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-3 text-slate-400">
                    <path fill-rule="evenodd" d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                </svg>
            </button>

            {{-- Separator --}}
            <span class="text-slate-300 text-xs px-0.5">/</span>

            {{-- Site --}}
            <button type="button" class="flex items-center gap-1 px-2 py-1 rounded text-xs text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
                forge-demo.on-forge.com
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-3 text-slate-400">
                    <path fill-rule="evenodd" d="M8.914 6.025a.75.75 0 0 1 1.06 0 3.5 3.5 0 0 1 0 4.95l-2 2a3.5 3.5 0 0 1-4.95-4.95l1.5-1.5a.75.75 0 0 1 1.06 1.06l-1.5 1.5a2 2 0 1 0 2.828 2.828l2-2a2 2 0 0 0 0-2.828.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                    <path fill-rule="evenodd" d="M7.086 9.975a.75.75 0 0 1-1.06 0 3.5 3.5 0 0 1 0-4.95l2-2a3.5 3.5 0 0 1 4.95 4.95l-1.5 1.5a.75.75 0 0 1-1.06-1.06l1.5-1.5a2 2 0 0 0-2.828-2.828l-2 2a2 2 0 0 0 0 2.828.75.75 0 0 1 0 1.06Z" clip-rule="evenodd" />
                </svg>
            </button>

            {{-- More --}}
            <button type="button" class="flex items-center justify-center px-2 py-1 rounded text-slate-500 hover:bg-slate-100 transition-colors cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                    <path d="M2 8a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0ZM6.5 8a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0ZM12.5 6.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z" />
                </svg>
            </button>

            {{-- Deploy button --}}
            <button type="button" class="flex items-center gap-1.5 px-3 py-1 rounded bg-slate-900 text-white text-xs font-medium hover:bg-slate-700 active:bg-slate-800 transition-colors cursor-pointer ml-1">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-3.5">
                    <path fill-rule="evenodd" d="M8 1.75a.75.75 0 0 1 .692.462l1.41 3.393 3.664.293a.75.75 0 0 1 .428 1.317l-2.791 2.39.853 3.565a.75.75 0 0 1-1.12.814L8 11.232l-3.136 2.752a.75.75 0 0 1-1.12-.814l.852-3.565-2.79-2.39a.75.75 0 0 1 .427-1.318l3.663-.292 1.411-3.393A.75.75 0 0 1 8 1.75Z" clip-rule="evenodd" />
                </svg>
                Deploy
            </button>

            <div class="flex-1"></div>

            {{-- Search --}}
            <div class="flex items-center gap-1.5 border border-slate-200 rounded-md h-7 px-2 mr-2 hover:border-slate-300 focus-within:border-slate-400 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-3.5 text-slate-400 shrink-0">
                    <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
                </svg>
                <input
                    type="text"
                    placeholder="Search"
                    class="text-xs outline-none w-32 bg-transparent placeholder-slate-400 text-slate-700"
                />
                <span class="text-[10px] bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded font-medium shrink-0">All</span>
            </div>

            {{-- Docs --}}
            <a href="#" class="px-2 py-1 text-xs text-slate-600 hover:text-slate-900 transition-colors">Docs</a>
            {{-- Help --}}
            <a href="#" class="px-2 py-1 text-xs text-slate-600 hover:text-slate-900 transition-colors">Help</a>

            {{-- Status dot --}}
            <div class="size-2 rounded-full bg-emerald-500 mx-2 shrink-0"></div>

            {{-- Avatar --}}
            <button type="button" class="size-7 rounded-full bg-orange-500 flex items-center justify-center text-white text-[11px] font-semibold hover:bg-orange-600 transition-colors cursor-pointer shrink-0">
                CR
            </button>
        </div>
    </header>

    {{-- ===================== TAB NAV ===================== --}}
    <nav class="sticky top-11 z-40 border-b border-slate-200 bg-white shrink-0">
        <div class="flex items-center px-4">
            @php
                $tabs = [
                    ['label' => 'Overview', 'active' => false],
                    ['label' => 'Deployments', 'active' => false],
                    ['label' => 'Processes', 'active' => false],
                    ['label' => 'Commands', 'active' => false],
                    ['label' => 'Network', 'active' => false],
                    ['label' => 'Observe', 'active' => true],
                    ['label' => 'Domains', 'active' => false],
                    ['label' => 'Settings', 'active' => false],
                ];
            @endphp
            @foreach ($tabs as $tab)
                <a
                    href="#"
                    class="relative px-3 py-2.5 text-xs font-medium transition-colors whitespace-nowrap
                        {{ $tab['active']
                            ? 'text-slate-900 after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-slate-900 after:rounded-t'
                            : 'text-slate-500 hover:text-slate-800' }}"
                >
                    {{ $tab['label'] }}
                </a>
            @endforeach
        </div>
    </nav>

    {{-- ===================== CONTENT ===================== --}}
    <div class="flex-1 flex min-h-0">

        {{-- ===================== SIDEBAR ===================== --}}
        <aside class="w-48 shrink-0 border-r border-slate-200 bg-white flex flex-col py-3 gap-0.5">
            @php
                $sidebarNav = [
                    ['label' => 'Dashboard', 'active' => false],
                    ['label' => 'Sites', 'active' => true],
                    ['label' => 'Recipes', 'active' => false],
                    ['label' => 'Settings', 'active' => false],
                ];
            @endphp
            @foreach ($sidebarNav as $item)
                <a
                    href="#"
                    class="flex items-center gap-2.5 mx-2 px-3 py-2 rounded-lg text-xs transition-colors
                        {{ $item['active']
                            ? 'bg-slate-100 text-slate-900 font-medium'
                            : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </aside>

        {{-- Right side: page content --}}
        <div class="flex-1 flex flex-col bg-slate-50 min-w-0">
            {{-- Page heading --}}
            <div class="px-8 pt-7 pb-5">
                <h1 class="text-xl font-semibold text-slate-900">Observe</h1>
            </div>

            {{-- Body: sub-nav + panel --}}
            <div class="flex flex-1 px-8 pb-8 gap-8">

                {{-- Left sub-nav --}}
                <aside class="w-32 shrink-0 space-y-0.5">
                    @php
                        $subNav = [
                            ['label' => 'Heartbeats', 'active' => true],
                            ['label' => 'Logs', 'active' => false],
                            ['label' => 'Activity', 'active' => false],
                        ];
                    @endphp
                    @foreach ($subNav as $item)
                        <a
                            href="#"
                            class="block px-3 py-1.5 rounded-md text-xs transition-colors
                                {{ $item['active']
                                    ? 'text-slate-900 font-medium bg-white shadow-xs shadow-slate-950/5 border border-slate-200'
                                    : 'text-slate-500 hover:text-slate-800 hover:bg-white/60' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </aside>

                {{-- Main panel --}}
                <div class="flex-1 min-w-0">
                <div class="bg-white border border-slate-200 rounded-xl shadow-xs shadow-slate-950/5">

                    {{-- Panel header --}}
                    <div class="px-6 py-5 border-b border-slate-100">
                        <h2 class="text-sm font-semibold text-slate-900 mb-1">Heartbeats</h2>
                        <p class="text-xs text-slate-500 leading-relaxed max-w-xl">
                            Create heartbeat URLs to ping at the end of your scheduled tasks. If a ping isn't received within the expected time, Forge will notify you.
                            <a href="#" class="text-emerald-600 hover:text-emerald-700 hover:underline ml-1">Learn more</a>
                        </p>
                    </div>

                    {{-- Empty state --}}
                    <div class="px-6 py-16 flex flex-col items-center justify-center text-center">
                        <div class="size-10 rounded-full bg-slate-100 flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 text-slate-400">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-slate-700 mb-1">No heartbeats yet</p>
                        <p class="text-xs text-slate-400 mb-5">Get started and create your first heartbeat.</p>
                        <button
                            type="button"
                            class="flex items-center gap-1.5 px-3.5 py-2 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 bg-white hover:bg-slate-50 hover:border-slate-300 active:bg-slate-100 shadow-xs shadow-slate-950/5 transition-colors cursor-pointer"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-3.5 text-slate-500">
                                <path d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
                            </svg>
                            Add heartbeat
                        </button>
                    </div>
                </div>
                </div>
            </div>
        </div>{{-- /right side --}}
    </div>{{-- /content row --}}



</div>
</body>
</html>
