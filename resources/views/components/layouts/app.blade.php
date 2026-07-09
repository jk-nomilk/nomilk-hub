@props(['breadcrumbs' => [], 'centered' => false])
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
    <x-sections.header :breadcrumbs="$breadcrumbs ?? []" />
    <main class="bg-zinc-50 border border-zinc-200 rounded-2xl corner-squircle overflow-hidden">
        <div class="h-full overflow-auto px-6 py-18">
            <div class="container mx-auto">
                <div class="flex gap-12">
                    @if(isset($left))
                        <div class="w-56 relative">
                            <div class="sticky top-0 left-0">
                                {{ $left }}
                            </div>
                        </div>
                    @elseif($centered)
                        <div class="w-56"></div>
                    @endisset
                    <div class="flex-1 min-w-0 space-y-6">{{ $slot }}</div>
                    @if(isset($left) || $centered)
                        <div class="w-56"></div>
                    @endif
                </div>
            </div>
        </div>
    </main>
    <x-toast />
    @livewireScripts
</body>
</html>
