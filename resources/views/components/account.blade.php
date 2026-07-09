<div
    x-data="{
        name: @js(Auth::user()->name),
        email: @js(Auth::user()->email),
        avatar: @js(Auth::user()->avatar && Auth::user()->avatar_source === 'upload' ? Storage::url(Auth::user()->avatar) : null),
        color: @js(Auth::user()->avatar_color ?? 'zinc-600'),
        initial() { return this.name.charAt(0).toUpperCase() }
    }"
    @profile-updated.window="name = $event.detail.name; email = $event.detail.email"
    @avatar-updated.window="avatar = $event.detail.url"
    @avatar-appearance-updated.window="color = $event.detail.color; if ($event.detail.source !== 'upload') avatar = null"
>
    <x-dropdown size="lg" align="right">
        <x-slot:trigger>
            <button type="button" class="flex items-center gap-x-2 font-medium hover:bg-zinc-100 p-1 rounded-xl corner-squircle cursor-pointer">
                <img x-show="avatar" :src="avatar" :alt="name" class="size-6 rounded-xl corner-squircle object-cover">
                <div x-show="!avatar" class="flex items-center justify-center size-6 text-white rounded-xl corner-squircle" :style="`background-color: var(--color-${color})`" x-text="initial()"></div>
            </button>
        </x-slot:trigger>
        <ul class="font-medium">
            <li class="border-b border-b-zinc-100 mb-1">
                <div class="flex items-center gap-x-2 px-3 py-2">
                    <img x-show="avatar" :src="avatar" :alt="name" class="size-8 rounded-xl corner-squircle object-cover">
                    <div x-show="!avatar" class="flex items-center justify-center size-8 text-white rounded-xl corner-squircle" :style="`background-color: var(--color-${color})`" x-text="initial()"></div>
                    <div class="flex-1">
                        <div x-text="name"></div>
                        <div class="text-xs text-zinc-500" x-text="email"></div>
                    </div>
                </div>
            </li>
            <li>
                <a href="{{ route('account') }}" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100">
                    <x-heroicon-o-user class="size-4 mr-2" />Account
                </a>
            </li>
{{--            <li>--}}
{{--                <a href="#" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100">--}}
{{--                    <x-heroicon-o-cog-6-tooth class="size-4 mr-2" />Settings--}}
{{--                </a>--}}
{{--            </li>--}}
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100 cursor-pointer">
                        <x-heroicon-o-arrow-left-on-rectangle class="size-4 mr-2" />Logout
                    </button>
                </form>
            </li>
            <li
                class="flex items-center justify-between px-3 py-2 border-t border-t-zinc-100 mt-1"
                x-data="{
                                mode: localStorage.getItem('theme') || 'system',
                                init() { this.apply() },
                                set(value) {
                                    this.mode = value
                                    localStorage.setItem('theme', value)
                                    this.apply()
                                },
                                apply() {
                                    const isDark = this.mode === 'dark' || (this.mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)
                                    document.documentElement.classList.toggle('dark', isDark)
                                }
                            }"
            >
                <span class="flex items-center"><x-heroicon-o-paint-brush class="size-4 mr-2" />Theme</span>
                <div class="flex items-center gap-0.5 bg-zinc-100 rounded-lg p-0.5 text-zinc-500">
                    <button type="button" @click="set('light')" :class="{ 'bg-white shadow-xs text-zinc-800': mode === 'light' }" class="p-1 rounded-md cursor-pointer" title="Light">
                        <x-heroicon-o-sun class="size-4" />
                    </button>
                    <button type="button" @click="set('system')" :class="{ 'bg-white shadow-xs text-zinc-800': mode === 'system' }" class="p-1 rounded-md cursor-pointer" title="System">
                        <x-heroicon-o-computer-desktop class="size-4" />
                    </button>
                    <button type="button" @click="set('dark')" :class="{ 'bg-white shadow-xs text-zinc-800': mode === 'dark' }" class="p-1 rounded-md cursor-pointer" title="Dark">
                        <x-heroicon-o-moon class="size-4" />
                    </button>
                </div>
            </li>
        </ul>
    </x-dropdown>
</div>
