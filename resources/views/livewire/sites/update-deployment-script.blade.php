<div x-data="{ dirty: false, saved: @js($script), check() { this.dirty = this.$el.querySelector('textarea').value !== this.saved; } }"
    @input.capture="check()"
    @toast.window="saved = $el.querySelector('textarea').value; dirty = false"
>
    <x-form-section heading="Deployment Script" description="Runs on the server each time this site is deployed.">

        <x-inputs.wrapper>
            <textarea
                wire:model="script"
                rows="12"
                placeholder="cd /var/www/html&#10;git pull origin main&#10;composer install --no-dev&#10;php artisan migrate --force"
                class="w-full border border-zinc-300 rounded-xl corner-squircle px-3 py-2.5 text-sm font-mono outline-none focus:border-zinc-400 resize-none bg-zinc-950 text-zinc-200 placeholder-zinc-600"
            ></textarea>
        </x-inputs.wrapper>

        <x-slot:footer>
            <x-form-actions resetAction="$wire.clearForm()" />
        </x-slot:footer>
    </x-form-section>
</div>
