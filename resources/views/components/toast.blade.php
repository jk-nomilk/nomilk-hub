<div
    x-data="{
        toasts: [],
        add(message, type = 'success') {
            const id = Date.now();
            this.toasts.push({ id, message, type, show: true });
            setTimeout(() => this.dismiss(id), 4000);
        },
        dismiss(id) {
            const toast = this.toasts.find(t => t.id === id);
            if (toast) toast.show = false;
            setTimeout(() => this.toasts = this.toasts.filter(t => t.id !== id), 150);
        }
    }"
    @toast.window="add($event.detail.message, $event.detail.type ?? 'success')"
    class="fixed bottom-4 right-4 z-50 flex flex-col gap-2 items-end"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.show"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="w-96 border border-border border-b-border-strong bg-surface text-content rounded-2xl shadow-xs shadow-slate-950/5 corner-squircle p-4 dark:shadow-none"
        >
            <div class="flex gap-2">
                <x-heroicon-m-check-circle x-show="toast.type === 'success'" class="inline-block size-5 text-emerald-600 shrink-0" />
                <x-heroicon-m-exclamation-circle x-show="toast.type === 'error'" class="inline-block size-5 text-rose-600 shrink-0" />
                <div class="text-sm font-medium" x-text="toast.message"></div>
                <button type="button" @click="dismiss(toast.id)" class="ml-auto pl-3 shrink-0 self-start cursor-pointer">
                    <x-heroicon-m-x-mark class="size-5" />
                </button>
            </div>
        </div>
    </template>
</div>
