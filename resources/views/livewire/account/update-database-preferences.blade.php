<div x-data="{ dirty: false }">
    <x-form-section heading="Database" description="Configure how you connect to site databases.">

        @if (count($installedGuis) > 0)
            <x-inputs.select
                wire:model.live="databaseGui"
                label="GUI Client"
                layout="inline"
                instruction="The application used when opening a database connection."
                placeholder="No client selected"
                :options="collect($installedGuis)->map(fn($g) => $g['label'])->all()"
                :default="$databaseGui"
                :allowNull="true"
            />
        @else
            <x-inputs.wrapper label="GUI Client" layout="inline" instruction="The application used when opening a database connection.">
                <p class="text-sm text-zinc-400 text-right">No supported clients found.<br>Install TablePlus, Sequel Ace, or Sequel Pro.</p>
            </x-inputs.wrapper>
        @endif

        <x-slot:footer>
            <x-form-actions
                resetAction="$wire.clearForm()"
                :alwaysShow="$databaseGui !== Auth::user()->database_gui"
            />
        </x-slot:footer>
    </x-form-section>
</div>
