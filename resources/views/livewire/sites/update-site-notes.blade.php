<div x-data="{ dirty: false, saved: @js(\$notes), check() { this.dirty = this.\$el.querySelector('textarea').value !== this.saved; } }"
    @input.capture="check()"
    @toast.window="saved = $el.querySelector('textarea').value; dirty = false"
>
    <x-form-section heading="Notes" description="Shared notes about this site. Visible to all admins with access.">

        <x-inputs.wrapper>
            <textarea
                wire:model="notes"
                rows="6"
                placeholder="Add notes, credentials, reminders…"
                class="w-full border border-zinc-300 rounded-xl corner-squircle px-3 py-2.5 text-sm outline-none focus:border-zinc-400 resize-none"
            ></textarea>
        </x-inputs.wrapper>

        <x-slot:footer>
            <x-form-actions resetAction="$wire.clearForm()" />
        </x-slot:footer>
    </x-form-section>
</div>
