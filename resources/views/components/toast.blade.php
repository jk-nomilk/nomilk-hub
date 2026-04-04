<div
    x-data="{
        show: false,
        message: '',
        timer: null,
        open(msg) {
            this.message = msg;
            this.show = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.show = false, 4000);
        }
    }"
    @toast.window="open($event.detail.message)"
    x-show="show"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-2"
    class="w-96 border border-border border-b-border-strong bg-surface text-content rounded-2xl shadow-xs shadow-slate-950/5 corner-squircle p-4 fixed bottom-4 right-4 dark:shadow-none z-50"
>
    <div class="flex gap-2">
        <x-heroicon-m-check-circle class="inline-block size-5 text-emerald-600 shrink-0" />
        <div class="text-sm font-medium" x-text="message"></div>
        <button type="button" @click="show = false" class="ml-auto shrink-0">
            <x-heroicon-m-x-mark class="size-5" />
        </button>
    </div>
</div>
