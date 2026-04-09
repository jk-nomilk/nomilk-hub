<h1 class="font-semibold text-xl mb-6">Account</h1>
<nav>
    <ul class="space-y-0.5 text-sm font-medium">
        <li>
            <a
                href="{{ route('account') }}"
                wire:navigate
                class="flex items-center gap-x-2 px-3 py-2 rounded-xl corner-squircle {{ request()->routeIs('account') ? 'bg-zinc-100 text-content' : 'text-content/60 hover:bg-zinc-100 hover:text-content' }}"
            >
                <x-heroicon-o-user class="size-4" />
                General
            </a>
        </li>
        <li>
            <a
                href="{{ route('account.security') }}"
                wire:navigate
                class="flex items-center gap-x-2 px-3 py-2 rounded-xl corner-squircle {{ request()->routeIs('account.security') ? 'bg-zinc-100 text-content' : 'text-content/60 hover:bg-zinc-100 hover:text-content' }}"
            >
                <x-heroicon-o-lock-closed class="size-4" />
                Security
            </a>
        </li>
        <li>
            <a
                href="{{ route('account.notifications') }}"
                wire:navigate
                class="flex items-center gap-x-2 px-3 py-2 rounded-xl corner-squircle {{ request()->routeIs('account.notifications') ? 'bg-zinc-100 text-content' : 'text-content/60 hover:bg-zinc-100 hover:text-content' }}"
            >
                <x-heroicon-o-bell class="size-4" />
                Notifications
            </a>
        </li>
    </ul>
</nav>
