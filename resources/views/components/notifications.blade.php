<x-dropdown size="2xl" align="right">
    <x-slot:trigger>
        <button class="flex text-zinc-500 hover:bg-zinc-100 p-1 rounded-xl corner-squircle cursor-pointer relative" type="button">
            <x-heroicon-o-bell class="size-6 " />
            <div class="size-2 bg-red-600 rounded-full absolute top-1 right-1"></div>
        </button>
    </x-slot:trigger>
    @php ($items = ['unread' => 'Unread', 'all' => 'All'])
    <div x-data="{ active: 'unread' }">
        <nav class="flex items-center gap-2 text-sm border-b border-b-zinc-950/10 pl-2 pr-4">
            <ul class="flex relative font-medium text-zinc-500">
                <div class="anchored/menu-active absolute bottom-0 left-anchor-left right-anchor-right h-0.5 bg-blue-950 mx-4 duration-200"></div>
                @foreach($items as $key => $item)
                    <li class="py-3">
                        <a href="#" class="flex px-4 py-2 hover:bg-zinc-100 hover:text-zinc-600 rounded-xl corner-squircle" :class="{ 'anchor/menu-active text-zinc-950': active === '{{ $key }}' }" @click="active = '{{ $key }}'">{{ $item }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
        <div>
            @foreach($items as $key => $item)
                <div x-cloak x-show="active == '{{ $key }}'">
                    {{ $key }}
                </div>
            @endforeach
        </div>
    </div>
</x-dropdown>


{{--<div>--}}
{{--    <div class="grid transition-all duration-200" :class="active === 'unread' ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'">--}}
{{--        <div class="overflow-hidden">--}}
{{--            <div class="p-1">--}}
{{--                --}}{{-- Unread notifications --}}
{{--                Unread<br>--}}
{{--                Tester--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <div class="grid transition-all duration-200" :class="active === 'all' ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'">--}}
{{--        <div class="overflow-hidden">--}}
{{--            <div class="p-1">--}}
{{--                --}}{{-- All notifications --}}
{{--                All--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}


{{--<x-dropdown size="2xl" align="right">--}}
{{--    <x-slot:trigger>--}}
{{--        <button class="flex text-zinc-500 hover:bg-zinc-100 p-1 rounded-xl corner-squircle cursor-pointer relative" type="button">--}}
{{--            <x-heroicon-o-bell class="size-6 " />--}}
{{--            <div class="size-2 bg-red-600 rounded-full absolute top-1 right-1"></div>--}}
{{--        </button>--}}
{{--    </x-slot:trigger>--}}
{{--    <div class="flex items-center gap-2 text-sm border-b border-b-zinc-950/10 pl-2 pr-4">--}}
{{--        @php ($items = ['Unread', 'All'])--}}
{{--        <nav class="mr-auto">--}}
{{--            <ul class="flex relative font-medium text-zinc-500" x-data="{ active: 1 }">--}}
{{--                <div class="anchored/menu-active absolute bottom-0 left-anchor-left right-anchor-right h-0.5 bg-blue-950 mx-4 duration-200"></div>--}}
{{--                @foreach($items as $item)--}}
{{--                    <li class="py-3">--}}
{{--                        <a href="#" class="flex px-4 py-2 hover:bg-zinc-50 hover:text-zinc-600 rounded-xl corner-squircle" :class="{ 'anchor/menu-active text-zinc-950' : active == {{ $loop->iteration }} }" @click="active = {{ $loop->iteration }}">{{ $item }}</a>--}}
{{--                    </li>--}}
{{--                @endforeach--}}

{{--            </ul>--}}
{{--        </nav>--}}
{{--    </div>--}}

{{--    <div class="p-1 space-y-1">--}}
{{--        <div class="flex gap-x-2 hover:bg-zinc-100 px-4 py-3 rounded-xl corner-squircle cursor-pointer">--}}
{{--            <div class="size-2 rounded-full bg-red-600 mr-2"></div>--}}
{{--            <div class="-mt-1.5 pr-4">--}}
{{--                <div>Failed creating <span class="font-medium">my-site.dev</span></div>--}}
{{--                <div class="text-xs text-zinc-500">12:34</div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <div class="flex gap-x-2 hover:bg-zinc-100 px-4 py-3 rounded-xl corner-squircle cursor-pointer">--}}
{{--            <div class="size-2 rounded-full bg-emerald-600 mr-2"></div>--}}
{{--            <div class="-mt-1.5 pr-4">--}}
{{--                <div>Created <span class="font-medium">my-site.dev</span></div>--}}
{{--                <div class="text-xs text-zinc-500">2 days ago</div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</x-dropdown>--}}
