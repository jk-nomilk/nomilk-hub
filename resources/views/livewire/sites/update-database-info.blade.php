<div
    x-data="{
        dirty: false,
        showPassword: false,
        check() {
            const fields = ['database_name', 'database_user', 'database_host', 'database_prefix', 'database_password'];
            const changed = fields.some(name => {
                const el = this.$el.querySelector(`[name=${name}]`);
                return el && el.value !== el.dataset.saved;
            });
            this.dirty = changed;
        }
    }"
    @input.capture="check()"
    @toast.window="dirty = false"
>
    <x-form-section heading="Database" description="Connection details for this site's database.">

        <x-inputs.text
            wire:model="databaseName"
            label="Database Name"
            name="database_name"
            layout="inline"
            instruction="The name of the database on the server."
            :data-saved="$databaseName"
            :error="$errors->first('databaseName')"
        />

        <x-inputs.text
            wire:model="databaseUser"
            label="Database User"
            name="database_user"
            layout="inline"
            instruction="The user account used to connect to the database."
            :data-saved="$databaseUser"
            :error="$errors->first('databaseUser')"
        />

        <x-inputs.text
            wire:model="databaseHost"
            label="Host"
            name="database_host"
            layout="inline"
            instruction="Usually localhost for shared hosting environments."
            :data-saved="$databaseHost"
            :error="$errors->first('databaseHost')"
        />

        <x-inputs.text
            wire:model="databasePrefix"
            label="Table Prefix"
            name="database_prefix"
            layout="inline"
            placeholder="wp_"
            instruction="The prefix used for all WordPress tables."
            :data-saved="$databasePrefix"
            :error="$errors->first('databasePrefix')"
        />

        <x-inputs.wrapper label="Password" layout="inline" instruction="Stored encrypted.">
            <div class="relative block group/input w-full">
                <input
                    wire:model="databasePassword"
                    name="database_password"
                    data-saved="{{ $databasePassword }}"
                    :type="showPassword ? 'text' : 'password'"
                    autocomplete="new-password"
                    class="h-10 w-full px-5 pe-10 border border-border border-b-border-strong bg-surface-raised text-content placeholder:text-content/40 text-sm shadow-xs shadow-slate-950/5 rounded-xl corner-squircle focus-within:outline-4 focus-within:bg-emerald-600/5 focus-within:outline-emerald-600/15 focus-within:border-emerald-600"
                />
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    :title="showPassword ? 'Hide password' : 'Show password'"
                    class="flex items-center text-content/40 hover:text-content/70 transition-colors absolute top-0 bottom-0 right-0 pe-4"
                >
                    <template x-if="showPassword">@svg('heroicon-o-eye-slash', 'size-4')</template>
                    <template x-if="!showPassword">@svg('heroicon-o-eye', 'size-4')</template>
                </button>
            </div>
        </x-inputs.wrapper>

        <x-slot:footer>
            <div class="flex items-center justify-between px-6 py-4">
                @if ($openUrl)
                    <x-button href="{{ $openUrl }}" icon="heroicon-o-arrow-top-right-on-square" size="default">Open database</x-button>
                @elseif (! $hasGui)
                    <x-button icon="heroicon-o-arrow-top-right-on-square" size="default" disabled title="Set a database client in Account settings">Open database</x-button>
                @else
                    <x-button icon="heroicon-o-arrow-top-right-on-square" size="default" disabled title="Fill in all database fields to enable">Open database</x-button>
                @endif

                <x-form-actions resetAction="$wire.clearForm()" />
            </div>
        </x-slot:footer>
    </x-form-section>
</div>
