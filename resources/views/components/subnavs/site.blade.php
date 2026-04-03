@php
    $items = [
        1 => 'Overview',
        2 => 'Deployments',
        3 => 'Logs',
        4 => 'Backups',
        5 => 'Domains',
        6 => 'Observers',
        7 => 'Maintenance',
        8 => 'Settings',
    ];
@endphp

<div class="flex items-center gap-2 text-sm border-t border-t-zinc-950/10 pl-2 pr-4">
    <nav class="mr-auto">
        <ul class="flex relative font-medium text-zinc-500" x-data="{ active: 1 }">
            <div class="anchored/menu-active absolute bottom-0 left-anchor-left right-anchor-right h-0.5 bg-blue-950 mx-4 duration-200"></div>
            @foreach($items as $i => $label)
                <li class="py-3">
                    <a href="#" class="flex px-4 py-2 hover:bg-zinc-100 hover:text-zinc-600 rounded-xl corner-squircle" :class="{ 'anchor/menu-active text-zinc-950': active === {{ $i }} }" @click="active = {{ $i }}">{{ $label }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
    <x-button href="https://mydomain.com/?nomilkhub_auth_user=jk@nomilk.dk.dk&nomilkhub_auth_token=j10q4sTngiX6GXrJ0CstMAFAwg4A8BaQNSBnGR96PyG7OkDI" icon="si-wordpress">Log In</x-button>
</div>
