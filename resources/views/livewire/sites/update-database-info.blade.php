<div
    x-data="{
        dirty: false,
        showPassword: false,
        check() {
            const fields = ['database_name', 'database_user', 'database_host', 'database_password'];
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

        <x-inputs.wrapper label="Password" layout="inline" instruction="Stored encrypted.">
            <div class="flex items-center justify-end gap-2">
                <div class="relative">
                    <input
                        wire:model="databasePassword"
                        name="database_password"
                        data-saved="{{ $databasePassword }}"
                        :type="showPassword ? 'text' : 'password'"
                        class="w-full border border-zinc-300 rounded-xl corner-squircle px-3 py-2 text-sm outline-none focus:border-zinc-400 font-mono"
                        autocomplete="new-password"
                    />
                </div>
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="text-zinc-400 hover:text-zinc-600 transition-colors"
                    :title="showPassword ? 'Hide password' : 'Show password'"
                >
                    <template x-if="showPassword">
                        <x-heroicon-o-eye-slash class="size-4" />
                    </template>
                    <template x-if="!showPassword">
                        <x-heroicon-o-eye class="size-4" />
                    </template>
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
