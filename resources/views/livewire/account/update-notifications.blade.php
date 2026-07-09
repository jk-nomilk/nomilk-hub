<div class="space-y-6">
    @foreach ($categories as $category => $config)
        <x-form-section :heading="$config['label']" :description="$config['description']">
            <div class="grid grid-cols-[1fr_repeat(3,_80px)] text-sm font-medium items-center !py-4">
                <div></div>
                <div>Email</div>
                <div>In-app</div>
                <div class="text-content/40">Slack</div>
            </div>

            @foreach ($config['events'] as $event => $eventConfig)
                <div class="grid grid-cols-[1fr_repeat(3,_80px)] text-sm items-center">
                    <div class="font-medium">{{ $eventConfig['label'] }}</div>
                    <div>
                        <x-inputs.toggle wire:model.live="preferences.{{ $category }}.{{ $event }}.email" />
                    </div>
                    <div>
                        <x-inputs.toggle wire:model.live="preferences.{{ $category }}.{{ $event }}.in_app" />
                    </div>
                    <div>
                        <x-inputs.toggle disabled title="Connect Slack to enable" />
                    </div>
                </div>
            @endforeach
        </x-form-section>
    @endforeach
</div>
