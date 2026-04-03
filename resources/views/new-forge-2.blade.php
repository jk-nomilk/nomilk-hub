<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NoMilk Hub — fredslund.dk</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        .forge-bg {
            background-color: #82c9a0;
            background-image: repeating-linear-gradient(
                45deg,
                transparent 0px,
                transparent 18px,
                rgba(255, 255, 255, 0.18) 18px,
                rgba(255, 255, 255, 0.18) 19px
            );
        }
    </style>
</head>
<body class="forge-bg text-slate-800 antialiased min-h-screen p-4" style="font-family: 'Inter', sans-serif;">

<div class="h-[calc(100vh-2rem)] rounded-2xl border border-white/30 shadow-2xl shadow-black/20 overflow-hidden">
    <div class="h-full overflow-y-auto flex flex-col bg-white text-sm">

        {{-- ===================== TOP NAV ===================== --}}
        <header class="sticky top-0 z-50 border-b border-slate-200 bg-white shrink-0">
            <div class="flex items-center h-11 px-3 gap-0.5">

                {{-- Logo — clicking goes to homepage (top-level) --}}
                <a href="#" class="flex items-center justify-center size-7 rounded mr-2 shrink-0 hover:bg-slate-100 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="size-5">
                        <rect width="32" height="32" rx="7" fill="#F5620F"/>
                        <path d="M9 8h14v3H13v4h9v3h-9v7H9V8Z" fill="white"/>
                    </svg>
                </a>

                {{-- Breadcrumb: Sites --}}
                <a href="#" class="px-2 py-1 rounded text-xs text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition-colors cursor-pointer">
                    Sites
                </a>

                {{-- Separator --}}
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-3 text-slate-300 shrink-0">
                    <path fill-rule="evenodd" d="M6.22 4.22a.75.75 0 0 1 1.06 0l3.25 3.25a.75.75 0 0 1 0 1.06l-3.25 3.25a.75.75 0 0 1-1.06-1.06L8.94 8 6.22 5.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                </svg>

                {{-- Current site --}}
                <div class="flex items-center gap-1.5 px-2 py-1">
                    <span class="size-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="text-xs font-medium text-slate-800">fredslund.dk</span>
                </div>

                {{-- More --}}
                <button type="button" class="flex items-center justify-center px-1.5 py-1 rounded text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                        <path d="M2 8a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0ZM6.5 8a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0ZM12.5 6.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z" />
                    </svg>
                </button>

                {{-- Deploy button --}}
                <button type="button" class="flex items-center gap-1.5 px-3 py-1 rounded bg-slate-900 text-white text-xs font-medium hover:bg-slate-700 active:bg-slate-800 transition-colors cursor-pointer ml-1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-3.5">
                        <path d="M8 1a.75.75 0 0 1 .75.75v6.19l1.22-1.22a.75.75 0 1 1 1.06 1.06L8 10.81 4.97 7.78a.75.75 0 0 1 1.06-1.06l1.22 1.22V1.75A.75.75 0 0 1 8 1ZM1.5 14.25a.75.75 0 0 1 .75-.75h11.5a.75.75 0 0 1 0 1.5H2.25a.75.75 0 0 1-.75-.75Z" />
                    </svg>
                    Deploy
                </button>

                <div class="flex-1"></div>

                {{-- Search --}}
                <div class="flex items-center gap-1.5 border border-slate-200 rounded-md h-7 px-2 mr-2 hover:border-slate-300 focus-within:border-slate-400 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-3.5 text-slate-400 shrink-0">
                        <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
                    </svg>
                    <input type="text" placeholder="Search" class="text-xs outline-none w-28 bg-transparent placeholder-slate-400 text-slate-700" />
                </div>

                {{-- Avatar --}}
                <button type="button" class="size-7 rounded-full bg-slate-800 flex items-center justify-center text-white text-[11px] font-semibold hover:bg-slate-700 transition-colors cursor-pointer shrink-0">
                    JK
                </button>
            </div>
        </header>

        {{-- ===================== TAB NAV (site context) ===================== --}}
        <nav class="sticky top-11 z-40 border-b border-slate-200 bg-white shrink-0">
            <div class="flex items-center px-4">
                @php
                    $tabs = [
                        ['label' => 'Overview', 'active' => true],
                        ['label' => 'Deployments', 'active' => false],
                        ['label' => 'Environment', 'active' => false],
                        ['label' => 'Logs', 'active' => false],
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
        <div class="flex-1 bg-slate-50 p-8">

            {{-- Stats row --}}
            <div class="grid grid-cols-4 gap-4 mb-6">
                @php
                    $stats = [
                        ['label' => 'Domain', 'value' => 'fredslund.dk', 'sub' => 'Active · SSL valid'],
                        ['label' => 'Repository', 'value' => 'NoMilk/fredslund', 'sub' => 'Branch: main'],
                        ['label' => 'Last Deployment', 'value' => '22 min ago', 'sub' => 'Success · 48s'],
                        ['label' => 'Total Deployments', 'value' => '87', 'sub' => '3 this week'],
                    ];
                @endphp
                @foreach ($stats as $stat)
                    <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-xs shadow-slate-950/5">
                        <div class="text-xs text-slate-400 mb-1">{{ $stat['label'] }}</div>
                        <div class="text-sm font-semibold text-slate-900">{{ $stat['value'] }}</div>
                        <div class="text-xs text-slate-400 mt-0.5">{{ $stat['sub'] }}</div>
                    </div>
                @endforeach
            </div>

            {{-- Main grid --}}
            <div class="grid grid-cols-3 gap-4">

                {{-- Recent deployments (spans 2 cols) --}}
                <div class="col-span-2 bg-white border border-slate-200 rounded-xl shadow-xs shadow-slate-950/5 overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-xs font-semibold text-slate-900">Recent Deployments</h2>
                        <a href="#" class="text-xs text-slate-400 hover:text-slate-600 transition-colors">View all</a>
                    </div>
                    @php
                        $deployments = [
                            ['hash' => 'a3f9c12', 'message' => 'Fix hero image on mobile viewport', 'author' => 'Jesper K.', 'time' => '22 min ago', 'status' => 'success', 'duration' => '48s'],
                            ['hash' => 'b7e1d45', 'message' => 'Update contact form validation', 'author' => 'Jesper K.', 'time' => '3 hours ago', 'status' => 'success', 'duration' => '51s'],
                            ['hash' => 'c2a8f90', 'message' => 'Bump Composer dependencies', 'author' => 'Jesper K.', 'time' => '1 day ago', 'status' => 'success', 'duration' => '1m 12s'],
                            ['hash' => 'd5b3e67', 'message' => 'Add cookie consent banner', 'author' => 'Jesper K.', 'time' => '3 days ago', 'status' => 'failed', 'duration' => '22s'],
                            ['hash' => 'e9c4a21', 'message' => 'Initial production deployment', 'author' => 'Jesper K.', 'time' => '1 week ago', 'status' => 'success', 'duration' => '2m 04s'],
                        ];
                    @endphp
                    @foreach ($deployments as $deploy)
                        <div class="flex items-center gap-3 px-5 py-3 {{ !$loop->last ? 'border-b border-slate-100' : '' }} hover:bg-slate-50 transition-colors group">
                            {{-- Status --}}
                            @if ($deploy['status'] === 'success')
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4 text-emerald-500 shrink-0">
                                    <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14Zm3.844-8.791a.75.75 0 0 0-1.188-.918l-3.7 4.79-1.649-1.833a.75.75 0 1 0-1.114 1.004l2.25 2.5a.75.75 0 0 0 1.15-.043l4.25-5.5Z" clip-rule="evenodd" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4 text-rose-500 shrink-0">
                                    <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14Zm2.78-4.22a.75.75 0 0 1-1.06 1.06L8 9.06l-1.72 1.78a.75.75 0 0 1-1.06-1.06L6.94 8 5.22 6.28a.75.75 0 0 1 1.06-1.06L8 6.94l1.72-1.72a.75.75 0 1 1 1.06 1.06L9.06 8l1.72 1.78Z" clip-rule="evenodd" />
                                </svg>
                            @endif

                            {{-- Commit hash --}}
                            <code class="text-xs font-mono text-slate-400 w-12 shrink-0">{{ $deploy['hash'] }}</code>

                            {{-- Message --}}
                            <span class="text-xs text-slate-700 truncate flex-1">{{ $deploy['message'] }}</span>

                            {{-- Author --}}
                            <span class="text-xs text-slate-400 shrink-0 hidden group-hover:inline">{{ $deploy['author'] }}</span>

                            {{-- Duration --}}
                            <span class="text-xs font-mono text-slate-400 shrink-0 w-12 text-right">{{ $deploy['duration'] }}</span>

                            {{-- Time --}}
                            <span class="text-xs text-slate-400 shrink-0 w-20 text-right">{{ $deploy['time'] }}</span>
                        </div>
                    @endforeach
                </div>

                {{-- Right column --}}
                <div class="space-y-4">

                    {{-- Site info --}}
                    <div class="bg-white border border-slate-200 rounded-xl shadow-xs shadow-slate-950/5 overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100">
                            <h2 class="text-xs font-semibold text-slate-900">Site Info</h2>
                        </div>
                        <div class="px-5 py-4 space-y-3">
                            @php
                                $siteInfo = [
                                    ['label' => 'Host', 'value' => 'Azehosting'],
                                    ['label' => 'cPanel', 'value' => 'fredslund'],
                                    ['label' => 'PHP', 'value' => '8.4'],
                                    ['label' => 'Repository', 'value' => 'NoMilk/fredslund'],
                                    ['label' => 'Branch', 'value' => 'main'],
                                ];
                            @endphp
                            @foreach ($siteInfo as $info)
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs text-slate-400">{{ $info['label'] }}</span>
                                    <span class="text-xs font-medium text-slate-700 font-mono">{{ $info['value'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Quick actions --}}
                    <div class="bg-white border border-slate-200 rounded-xl shadow-xs shadow-slate-950/5 overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100">
                            <h2 class="text-xs font-semibold text-slate-900">Quick Actions</h2>
                        </div>
                        <div class="p-2 space-y-0.5">
                            @php
                                $actions = [
                                    ['label' => 'composer install', 'icon' => 'M14.25 9.75 16.5 12l-2.25 2.25m-4.5 0L7.5 12l2.25-2.25M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25Z'],
                                    ['label' => 'php artisan migrate', 'icon' => 'M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125'],
                                    ['label' => 'php artisan cache:clear', 'icon' => 'M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99'],
                                ];
                            @endphp
                            @foreach ($actions as $action)
                                <button type="button" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors cursor-pointer text-left group">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-3.5 text-slate-400 shrink-0 group-hover:text-slate-600">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $action['icon'] }}" />
                                    </svg>
                                    <code class="font-mono">{{ $action['label'] }}</code>
                                </button>
                            @endforeach
                            <div class="px-3 pt-1 pb-1">
                                <a href="#" class="text-xs text-slate-400 hover:text-slate-600 transition-colors">View all recipes →</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
