<div
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    @keydown.meta.k.window.prevent="open = !open"
>
    <button class="flex items-center text-zinc-500 hover:bg-zinc-100 py-1 px-1.5 rounded-xl corner-squircle cursor-pointer relative" type="button" @click="open = !open">
        <div class="text-xs mr-1.5">⌘K</div>
        <x-heroicon-o-magnifying-glass class="size-6" />
    </button>

    <x-modal :padding="false" maxWidth="max-w-lg">
        <div class="flex items-center">
            <input class="w-full border-b border-zinc-200 p-4 outline-none rounded-t-2xl" placeholder="Search command" />
        </div>
        <div class="max-h-95 overflow-auto">
            <div class="p-1">
                <a href="#" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100">
                    <x-heroicon-o-arrow-right class="size-4 mr-2" />Go to Sites
                </a>
                <a href="#" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100">
                    <x-heroicon-o-arrow-right class="size-4 mr-2" />Go to Recipes
                </a>
                <a href="#" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100">
                    <x-heroicon-o-arrow-right class="size-4 mr-2" />Search Site
                </a>
                <a href="{{ route('sites.create') }}" class="flex items-center px-3 py-2 rounded-xl corner-squircle hover:bg-zinc-100">
                    <x-heroicon-o-plus class="size-4 rounded-xl corner-squircle font-medium border border-zinc-600 mr-2" />New Site
                </a>
            </div>
        </div>
    </x-modal>
</div>
