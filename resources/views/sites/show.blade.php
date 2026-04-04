@php
    $activeSite = collect(\App\Support\Breadcrumbs::allSites())->firstWhere('label', $site ?? 'fredslund.dk')
        ?? ['label' => $site ?? 'fredslund.dk', 'color' => 'sky-600'];
@endphp
<x-layouts.app :breadcrumbs="[
    \App\Support\Breadcrumbs::navSegment($navItems, 'sites.index'),
    \App\Support\Breadcrumbs::siteSegment($activeSite['label'], route('sites.show', $activeSite['label']), $activeSite['color'], \App\Support\Breadcrumbs::allSites()),
]">
@push('subnav')
    <x-subnavs.site />
@endpush
    <div class="h-full overflow-auto p-6 pt-16">
{{--            <h2 class="font-medium text-xl text-900 mb-4">Overview</h2>--}}
{{--            <div>Test</div>--}}

            <div class="container mx-auto mt-12">
                <div>
                    <h2 class="font-medium text-2xl text-900 mb-6">Settings</h2>
                </div>
                <div class="grid grid-cols-[auto_1fr_1fr] gap-8">
                    <ul class="text-zinc-500 -ml-4 w-fit font-medium text-sm">
                        <li><a href="#" class="block hover:bg-gray-100 hover:text-zinc-800 px-4 py-2 rounded-xl corner-squircle cursor-pointer">General</a></li>
                        <li><a href="#" class="block hover:bg-gray-100 hover:text-zinc-800 px-4 py-2 rounded-xl corner-squircle cursor-pointer">Notifications</a></li>
                        <li><a href="#" class="block hover:bg-gray-100 hover:text-zinc-800 px-4 py-2 rounded-xl corner-squircle cursor-pointer">Search Replace</a></li>
                        <li><a href="#" class="block hover:bg-red-50 text-red-800 px-4 py-2 rounded-xl corner-squircle cursor-pointer">Danger Zone</a></li>
                    </ul>
                    <div class="border bg-white border-zinc-200 rounded-2xl corner-squircle col-span-2">
                        <x-inputs.text name="test" label="Tester" instruction="Enter a nam here" />
                    </div>
                </div>

            </div>


{{--            <ul class="space-y-1 font-me text-gray-500" x-data="{ active: 1 }">--}}
{{--                <li>--}}
{{--                    <a href="#" class="flex px-4 py-2 hover:bg-gray-100 rounded-xl corner-squircle bg-gray-100 font-medium text-gray-950" :class="{ 'bg-gray-100 font-medium text-gray-950' : active == 1 }" @click="active = 1">General</a>--}}
{{--                </li>--}}
{{--                <li>--}}
{{--                    <a href="#" class="flex px-4 py-2 hover:bg-gray-100 rounded-xl corner-squircle" :class="{ 'bg-gray-100 font-medium text-gray-950' : active == 2 }" @click="active = 2">Notifications</a>--}}
{{--                </li>--}}
{{--                <li>--}}
{{--                    <a href="#" class="flex px-4 py-2 hover:bg-gray-100 rounded-xl corner-squircle" :class="{ 'bg-gray-100 font-medium text-gray-950' : active == 3 }" @click="active = 3">Repository</a>--}}
{{--                </li>--}}
{{--                <li>--}}
{{--                    <a href="#" class="flex px-4 py-2 hover:bg-gray-100 rounded-xl corner-squircle" :class="{ 'bg-gray-100 font-medium text-gray-950' : active == 4 }" @click="active = 4">Danger Zone</a>--}}
{{--                </li>--}}
{{--            </ul>--}}

            <div class="grid grid-cols-8 !hidden">
                <div class="col-span-full xl:col-span-4 xl:col-start-3">
{{--                    <div>--}}
{{--                        - General--}}
{{--                        - Notifications--}}
{{--                        - Search Replace--}}
{{--                        - Repository--}}
{{--                        - Danger Zone--}}
{{--                    </div>--}}



                    <h2 class="font-medium text-2xl text-900 mb-6">Setting up fredslund.dk</h2>
                    <div class="border bg-white border-zinc-200 rounded-2xl corner-squircle p-10">
                        <div class="hidden items-start gap-3.5">
                            <div class="flex flex-col items-center flex-shrink-0 w-8">
                                <div class="w-8 h-8 rounded-full bg-green-600 border-[1.5px] border-green-600 ring-[3px] ring-green-600/10 flex items-center justify-center flex-shrink-0 z-10">
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                                        <path d="M2.5 7.5L5.5 10.5L11.5 4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                                <div class="w-px flex-grow min-h-6 bg-green-600 my-0.5"></div>
                            </div>
                            <div class="flex-1 pt-1.5 pb-5">
                                <p class="text-[13.5px] font-medium leading-snug text-stone-900">Checking system requirements</p>
                                <p class="text-xs mt-0.5 leading-relaxed text-stone-400">Verifying PHP, Node.js and system dependencies</p>
                                <div class="inline-flex items-center gap-1.5 mt-1.5 text-[11px] font-medium text-green-700 bg-green-50 border border-green-200 px-2 py-0.5 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span>Completed
                                </div>
                            </div>
                        </div>

                        <div class="flex items-stretch gap-4 group/step">
                            <div class="flex flex-col items-center shrink-0 w-6">
                                <div class="flex items-center justify-center size-6 bg-emerald-600 ring-2 ring-emerald-600 border-2 border-white text-white rounded-full relative z-2">
                                    <x-heroicon-c-check class="size-3.5"/>
                                </div>
                                <div class="w-0.5 grow min-h-6 bg-zinc-200 group-last/step:hidden"></div>
                            </div>
                            <div class="flex-1 pb-8 group-last/step:pb-0">
                                <div class="font-medium">Setting up server</div>
                                <div class="hidden text-zinc-500">Verifying PHP, Node.js and system dependencies</div>
                            </div>
                        </div>
                        <div class="flex items-stretch gap-4 group/step">
                            <div class="flex flex-col items-center shrink-0 w-6">
                                <div class="flex items-center justify-center size-6 bg-red-600 ring-2 ring-red-600 border-2 border-white text-white rounded-full relative z-2">
                                    <x-heroicon-c-x-mark class="size-3.5"/>
                                </div>
                                <div class="w-0.5 grow min-h-6 bg-zinc-200 group-last/step:hidden"></div>
                            </div>
                            <div class="flex-1 pb-8 group-last/step:pb-0">
                                <div class="font-medium">Creating database</div>
                                <div class="hidden text-zinc-500">An error occured. See more</div>
                            </div>
                        </div>
                        <div class="flex items-stretch gap-4 group/step">
                            <div class="flex flex-col items-center shrink-0 w-6">
                                <div class="flex items-center justify-center size-6 bg-transparent ring-2 ring-zinc-200 border-2 border-white text-white rounded-full relative z-2">
                                    <div class="size-2.5 bg-zinc-800 rounded-full"></div>
                                    <div class="absolute -inset-1 rounded-full border-2 border-transparent border-t-zinc-800 animate-spin"></div>
                                </div>
                                <div class="w-0.5 grow min-h-6 bg-zinc-200 group-last/step:hidden"></div>
                            </div>
                            <div class="flex-1 pb-8 group-last/step:pb-0">
                                <div class="font-medium">Adding SSH keys</div>
                                <div class="text-zinc-500">Adding SSH keys to cPanel and Github</div>
                            </div>
                        </div>
                        <div class="flex items-stretch gap-4 group/step">
                            <div class="flex flex-col items-center shrink-0 w-6">
                                <div class="flex items-center justify-center size-6 bg-transparent ring-2 ring-zinc-200 border-2 border-white text-white rounded-full relative z-2">
                                    <div class="size-1.5 bg-zinc-200 rounded-full"></div>
                                </div>
                                <div class="w-0.5 grow min-h-6 bg-zinc-200 group-last/step:hidden"></div>
                            </div>
                            <div class="flex-1 pb-8 group-last/step:pb-0 opacity-50">
                                <div class="font-medium">Checking system requirements</div>
                                <div class="hidden text-zinc-500">Verifying PHP, Node.js and system dependencies</div>
                            </div>
                        </div>
                    </div>
                    <div class="border bg-white border-zinc-200 rounded-2xl corner-squircle p-6 mt-12">
                        <div class="font-mono text-center text-lg">
                            <code><span class="text-emerald-600">nomilk</span> site:init my-new-site</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
