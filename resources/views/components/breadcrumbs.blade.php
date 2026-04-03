<div class="flex items-center gap-x-3">
    <div class="flex">
        <a href="#" class="flex items-center gap-x-2 font-medium text-zinc-500 hover:bg-zinc-100 p-1 pr-2 rounded-xl corner-squircle cursor-pointer">
            <div class="flex items-center justify-center size-6 bg-orange-600 text-white text-xs rounded-xl corner-squircle"><x-heroicon-o-server-stack class="size-3.5" /></div>
            <span>Sites</span>
        </a>
        <x-dropdown size="lg">
            <x-slot:trigger>
                <button type="button" class="hover:bg-zinc-100 p-1 rounded-xl corner-squircle cursor-pointer" :class="{ 'bg-zinc-100': open }">
                    <x-heroicon-c-chevron-up-down class="size-4 text-zinc-500" />
                </button>
            </x-slot:trigger>
            <ul class="font-medium space-y-0.5">
                <li>
                    <a href="#" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100">
                        <x-heroicon-o-home class="size-4 mr-2" />Dashboard
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100 bg-zinc-100">
                        <x-heroicon-o-server-stack class="size-4 mr-2" />Sites
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100">
                        <x-heroicon-o-command-line class="size-4 mr-2" />Recipes
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100">
                        <x-heroicon-o-wrench-screwdriver class="size-4 mr-2" />Maintenance
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100">
                        <x-heroicon-o-users class="size-4 mr-2" />Customers
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100">
                        <x-heroicon-o-cog-6-tooth class="size-4 mr-2" />Setting
                    </a>
                </li>
            </ul>
        </x-dropdown>
    </div>
    {{--            <x-heroicon-o-chevron-right class="size-3 text-zinc-500 -ml-1.5" />--}}
    <x-heroicon-o-slash class="size-3.5 text-zinc-500 -ml-1.5" />
    <div class="flex">
        <a href="#" class="flex items-center gap-x-2 font-medium hover:bg-zinc-100 p-1 pr-2 rounded-xl corner-squircle cursor-pointer" type="button">
            <div class="flex items-center justify-center size-6 bg-sky-600 text-white text-xs rounded-xl corner-squircle">F</div>
            <span>fredslund.dk</span>
        </a>
        <x-dropdown size="lg">
            <x-slot:trigger>
                <button type="button" class="hover:bg-zinc-100 p-1 rounded-xl corner-squircle cursor-pointer" :class="{ 'bg-zinc-100': open }">
                    <x-heroicon-c-chevron-up-down class="size-4 text-zinc-500" />
                </button>
            </x-slot:trigger>
            <input class="w-full border-b border-zinc-200 mb-1 px-4 py-2" placeholder="Search" />
            @php
                $sites = [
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
            @endphp
            <ul class="font-medium max-h-54 overflow-auto">
                @foreach ($sites as $site)
                    <li style="--color: var(--color-{{ $site['color'] }})">
                        <a href="#" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100">
                            <div class="flex items-center justify-center size-4 bg-(--color) text-white text-2xs rounded-xl corner-squircle mr-2">{{ ucfirst($site['label'][0]) }}</div>{{ $site['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="border-t border-zinc-200 pt-1 mt-1">
                <a href="{{ route('sites.create') }}" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-emerald-50 text-emerald-600">
                    <x-heroicon-o-plus class="size-4 rounded-xl corner-squircle font-medium border border-emerald-600 mr-2" />New site
                </a>
            </div>
        </x-dropdown>
    </div>
</div>
