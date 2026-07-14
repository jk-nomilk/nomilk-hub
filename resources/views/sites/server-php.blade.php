<x-layouts.site>
    <x-slot:left>
        <x-server-nav />
    </x-slot:left>

    <div class="space-y-6">

        {{-- PHP Version --}}
        <div x-data="{ dirty: false }" @change.capture="dirty = true" @select-changed.capture="dirty = true">
            <x-form-section heading="PHP Version" description="Changing the PHP version will restart PHP-FPM for this site.">
                <x-form-row label="Active version">
                    <x-inputs.select :default="'8.4'" :options="['8.1', '8.2', '8.3', '8.4']" />
                </x-form-row>
                <x-form-actions resetAction="dirty = false; window.location.reload()" />
            </x-form-section>
        </div>

        {{-- PHP Configuration --}}
        <div x-data="{ dirty: false }" @input.capture="dirty = true">
            <x-form-section heading="Configuration" description="Changes are applied to the php.ini for this site and take effect immediately.">
                <x-form-row label="Memory limit" description="Maximum amount of memory a script may consume.">
                    <x-inputs.text value="256" type="number" min="32" step="32" suffix="MB" />
                </x-form-row>
                <x-form-row label="Max execution time" description="Maximum time in seconds a script is allowed to run.">
                    <x-inputs.text value="60" type="number" min="0" suffix="sec" />
                </x-form-row>
                <x-form-row label="Upload max filesize" description="Maximum size of an uploaded file.">
                    <x-inputs.text value="64" type="number" min="1" suffix="MB" />
                </x-form-row>
                <x-form-row label="Post max size" description="Maximum size of POST data. Must be larger than upload max filesize.">
                    <x-inputs.text value="64" type="number" min="1" suffix="MB" />
                </x-form-row>
                <x-form-row label="Max input vars" description="How many input variables may be accepted.">
                    <x-inputs.text value="3000" type="number" min="1000" step="500" />
                </x-form-row>
                <x-form-actions resetAction="dirty = false; window.location.reload()" />
            </x-form-section>
        </div>

    </div>
</x-layouts.site>
