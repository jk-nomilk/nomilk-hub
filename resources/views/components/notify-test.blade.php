<!-- Notification Button + Dropdown (Laravel Forge inspired minimal UI) -->
<div class="relative">
    <!-- Button -->
    <button class="relative inline-flex items-center justify-center size-10 rounded-xl bg-zinc-900 text-white hover:bg-zinc-800">
        <!-- Bell Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.857 17H9.143M18 17V11a6 6 0 10-12 0v6l-2 2h16l-2-2z" />
        </svg>

        <!-- Unread Badge -->
        <span class="absolute -top-1 -right-1 size-4 text-[10px] flex items-center justify-center rounded-full bg-red-500 text-white">
      3
    </span>
    </button>

    <!-- Dropdown -->
    <div class="absolute right-0 mt-3 w-96 rounded-2xl border border-zinc-200 bg-white shadow-xl overflow-hidden">
        <!-- Header -->
        <div class="px-4 py-3 border-b border-zinc-100 flex items-center justify-between">
            <div class="font-medium">Notifications</div>
            <button class="text-xs text-blue-600 hover:underline">Mark all as read</button>
        </div>

        <!-- Notifications list -->
        <div class="max-h-96 overflow-y-auto divide-y divide-zinc-100">

            <!-- Success item -->
            <div class="flex gap-3 px-4 py-3 hover:bg-zinc-100">
                <div class="mt-1 size-2 rounded-full bg-green-500"></div>
                <div class="flex-1">
                    <div class="text-sm">
                        Site <span class="font-medium">my-site.dev</span> was created successfully
                    </div>
                    <div class="text-xs text-zinc-500 mt-1">2 minutes ago</div>
                </div>
            </div>

            <!-- Error item -->
            <div class="flex gap-3 px-4 py-3 hover:bg-zinc-100">
                <div class="mt-1 size-2 rounded-full bg-red-500"></div>
                <div class="flex-1">
                    <div class="text-sm">
                        Deployment failed for <span class="font-medium">awesome-site.dk</span>
                    </div>
                    <div class="text-xs text-zinc-500 mt-1">10 minutes ago</div>
                </div>
            </div>

            <!-- Info item -->
            <div class="flex gap-3 px-4 py-3 hover:bg-zinc-100">
                <div class="mt-1 size-2 rounded-full bg-blue-500"></div>
                <div class="flex-1">
                    <div class="text-sm">
                        Backup completed for <span class="font-medium">devhub.io</span>
                    </div>
                    <div class="text-xs text-zinc-500 mt-1">1 hour ago</div>
                </div>
            </div>

        </div>

        <!-- Footer -->
        <div class="px-4 py-2 border-t border-zinc-100 text-center">
            <button class="text-sm text-blue-600 hover:underline">View all notifications</button>
        </div>
    </div>
</div>


<!-- Alternative: Compact Toast-style Notifications -->
<div class="fixed bottom-4 right-4 space-y-3 w-80">

    <div class="flex gap-3 p-4 rounded-xl bg-white shadow border border-zinc-200">
        <div class="size-2 mt-1 rounded-full bg-green-500"></div>
        <div>
            <div class="text-sm font-medium">Site created</div>
            <div class="text-xs text-zinc-500">my-site.dev • just now</div>
        </div>
    </div>

    <div class="flex gap-3 p-4 rounded-xl bg-white shadow border border-zinc-200">
        <div class="size-2 mt-1 rounded-full bg-red-500"></div>
        <div>
            <div class="text-sm font-medium">Deployment failed</div>
            <div class="text-xs text-zinc-500">awesome-site.dk • 5 min ago</div>
        </div>
    </div>

</div>


<!-- Alternative: Timeline-style panel -->
<div class="w-96 rounded-2xl border border-zinc-200 bg-white p-4">
    <div class="font-medium mb-4">Activity</div>

    <div class="space-y-4">

        <div class="flex gap-3">
            <div class="flex flex-col items-center">
                <div class="size-2 rounded-full bg-green-500"></div>
                <div class="w-px flex-1 bg-zinc-200"></div>
            </div>
            <div>
                <div class="text-sm">Created <span class="font-medium">my-site.dev</span></div>
                <div class="text-xs text-zinc-500">2 min ago</div>
            </div>
        </div>

        <div class="flex gap-3">
            <div class="flex flex-col items-center">
                <div class="size-2 rounded-full bg-red-500"></div>
                <div class="w-px flex-1 bg-zinc-200"></div>
            </div>
            <div>
                <div class="text-sm">Deployment failed for <span class="font-medium">awesome-site.dk</span></div>
                <div class="text-xs text-zinc-500">10 min ago</div>
            </div>
        </div>

        <div class="flex gap-3">
            <div class="flex flex-col items-center">
                <div class="size-2 rounded-full bg-blue-500"></div>
            </div>
            <div>
                <div class="text-sm">Backup completed for <span class="font-medium">devhub.io</span></div>
                <div class="text-xs text-zinc-500">1 hour ago</div>
            </div>
        </div>

    </div>
</div>
