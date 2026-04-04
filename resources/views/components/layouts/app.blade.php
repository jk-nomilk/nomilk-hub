<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,400i,500,500i,600,600i|inter:300,300i,400,400i,500,500i,600,600i|fira-code:400,500" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @livewireStyles
</head>

<body class="grid grid-rows-[auto_1fr] h-screen sbg-background text-content antialiased px-3 pb-3">
{{--    <div class="flex fixed top-0 left-0 h-1 w-140 bg-emerald-600 rounded-r transition-all -mt-px">--}}
{{--        <div class="w-30 h-[200%] bg-emerald-600 rounded blur absolute -top-1 -right-2 origin-bottom-right rotate-3 opacity-80"></div>--}}
{{--    </div>--}}
    <x-sections.header :breadcrumbs="$breadcrumbs ?? []" />
    <main class="bg-zinc-50 border border-zinc-200 rounded-2xl corner-squircle overflow-hidden">
        <div class="h-full overflow-auto p-6">
            <div class="container mx-auto mt-8">
                <div class="flex gap-12">
                    <div class="w-72">{{ $left ?? '' }}</div>
                    <div class="flex-1 mt-12">{{ $slot }}</div>
                    <div class="w-72"></div>
                </div>
            </div>
        </div>
    </main>
    <x-toast />
    @livewireScripts
</body>
</html>
