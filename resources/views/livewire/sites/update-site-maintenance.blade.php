<div
    x-data="{ enabled: @js($autoUpdate), dirty: false, schedule: @js($autoUpdateSchedule) }"
    x-init="$wire.$watch('autoUpdate', v => enabled = v)"
    @change.capture="dirty = true"
    @select-changed.capture="schedule = $event.detail; dirty = true"
    @toast.window="dirty = false"
>
    <x-form-section heading="Auto Update" description="Automatically update WordPress core, plugins and themes when new versions are available.">

        <x-inputs.toggle
            wire:model="autoUpdate"
            x-model="enabled"
            label="Enable auto update"
            layout="inline"
        />

        <div x-show="enabled" x-cloak>
            <p class="text-xs font-medium text-zinc-500 uppercase tracking-wide mb-4">What to update</p>
            <div class="space-y-4">
                <x-inputs.toggle
                    wire:model="autoUpdateCore"
                    label="WordPress Core"
                    layout="inline"
                />
                <x-inputs.toggle
                    wire:model="autoUpdatePlugins"
                    label="Plugins"
                    layout="inline"
                />
                <x-inputs.toggle
                    wire:model="autoUpdateMuPlugins"
                    label="MU Plugins"
                    layout="inline"
                />
            </div>
            @error('autoUpdateItems')
                <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div x-show="enabled" x-cloak>
            <x-inputs.select
                wire:model="autoUpdateSchedule"
                label="Schedule"
                :options="['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly']"
                :default="$autoUpdateSchedule"
            />
            <p class="mt-2 text-sm text-zinc-500" x-text="
                schedule === 'weekly' ? 'Runs every Monday between 00:00–04:00.' :
                schedule === 'monthly' ? 'Runs on the 1st of each month between 00:00–04:00.' :
                'Runs every day between 00:00–04:00.'
            "></p>
        </div>

        <x-slot:footer>
            <x-form-actions />
        </x-slot:footer>
    </x-form-section>
</div>
