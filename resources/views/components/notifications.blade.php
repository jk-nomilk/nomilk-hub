<x-dropdown size="2xl" align="right">
    <x-slot:trigger>
        <button class="flex text-zinc-500 hover:bg-zinc-100 p-1 rounded-xl corner-squircle cursor-pointer relative" type="button">
            <x-heroicon-o-bell class="size-6" />
            <div class="size-2 bg-red-600 rounded-full absolute top-1 right-1"></div>
        </button>
    </x-slot:trigger>

    @php
        $unread = [
            ['type' => 'error',   'message' => 'Backup failed on',         'site' => 'client-shop.dk',    'time' => '2 min ago'],
            ['type' => 'success', 'message' => 'Deployment succeeded on',  'site' => 'my-project.dev',    'time' => '18 min ago'],
            ['type' => 'warning', 'message' => 'SSL expires in 7 days on', 'site' => 'agency-site.com',   'time' => '1 hour ago'],
        ];
        $read = [
            ['type' => 'success', 'message' => 'Backup completed on',      'site' => 'client-shop.dk',    'time' => 'Yesterday'],
            ['type' => 'success', 'message' => 'Deployment succeeded on',  'site' => 'agency-site.com',   'time' => '2 days ago'],
            ['type' => 'info',    'message' => 'WordPress updated on',     'site' => 'my-blog.dk',        'time' => '3 days ago'],
            ['type' => 'error',   'message' => 'Site went down on',        'site' => 'old-client.net',    'time' => '5 days ago'],
        ];
        $typeColor = ['success' => 'bg-emerald-500', 'error' => 'bg-rose-500', 'warning' => 'bg-amber-400', 'info' => 'bg-blue-500'];
    @endphp

    <div x-data="{ active: 'unread' }">
        <nav class="flex items-center text-sm border-b border-b-zinc-950/10 pl-2 pr-3">
            <x-tabs class="mr-auto">
                <x-tabs.item :active="false" x-bind:class="active === 'unread' ? 'bg-white text-zinc-900 shadow-xs' : ''" @click.prevent="active = 'unread'">
                    Unread
                    <span class="ml-1 bg-red-100 text-red-600 text-xs font-semibold px-1.5 py-0.5 rounded-full">{{ count($unread) }}</span>
                </x-tabs.item>
                <x-tabs.item :active="false" x-bind:class="active === 'all' ? 'bg-white text-zinc-900 shadow-xs' : ''" @click.prevent="active = 'all'">
                    All
                </x-tabs.item>
            </x-tabs>
            <a href="{{ route('account.notifications') }}" class="flex text-zinc-500 hover:bg-zinc-100 p-1 rounded-xl corner-squircle" title="Notification settings">
                <x-heroicon-o-cog-6-tooth class="size-6" />
            </a>
        </nav>

        <div x-show="active === 'unread'" class="p-1.5 space-y-0.5">
            @foreach ($unread as $n)
                <div class="flex items-start gap-3 px-3 py-3 hover:bg-zinc-100 rounded-xl corner-squircle cursor-pointer">
                    <div class="mt-1.5 size-2 rounded-full shrink-0 {{ $typeColor[$n['type']] }}"></div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-zinc-700">{{ $n['message'] }} <span class="font-medium text-zinc-900">{{ $n['site'] }}</span></p>
                        <p class="text-xs text-zinc-400 mt-0.5">{{ $n['time'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div x-cloak x-show="active === 'all'" class="p-1.5 space-y-0.5">
            @foreach (array_merge($unread, $read) as $n)
                <div class="flex items-start gap-3 px-3 py-3 hover:bg-zinc-100 rounded-xl corner-squircle cursor-pointer">
                    <div class="mt-1.5 size-2 rounded-full shrink-0 {{ $typeColor[$n['type']] }}"></div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-zinc-700">{{ $n['message'] }} <span class="font-medium text-zinc-900">{{ $n['site'] }}</span></p>
                        <p class="text-xs text-zinc-400 mt-0.5">{{ $n['time'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-dropdown>
