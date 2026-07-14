<x-layouts.site>
    <x-slot:left>
        <x-server-nav />
    </x-slot:left>

    <div class="space-y-6">

        {{-- Domain list --}}
        <x-table>
            <thead>
                <tr class="border-b border-zinc-200 text-zinc-500 font-medium">
                    <th class="text-left px-6 py-4">Domain</th>
                    <th class="text-left py-4 pr-12 whitespace-nowrap">SSL</th>
                    <th class="text-left py-4 pr-6 whitespace-nowrap">Type</th>
                    <th class="py-4 pr-6 w-px"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @php
                    $domains = [
                        ['domain' => 'nomilk.dk',     'ssl' => true,  'primary' => true,  'redirect' => false],
                        ['domain' => 'www.nomilk.dk', 'ssl' => true,  'primary' => false, 'redirect' => true],
                        ['domain' => 'staging.nomilk.dk', 'ssl' => false, 'primary' => false, 'redirect' => false],
                    ];
                @endphp
                @foreach ($domains as $d)
                    <tr class="group">
                        <td class="pl-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-zinc-900">{{ $d['domain'] }}</span>
                                @if ($d['primary'])
                                    <span class="text-xs font-medium px-1.5 py-0.5 rounded-full bg-zinc-100 text-zinc-500">Primary</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-4 pr-12">
                            @if ($d['ssl'])
                                <span class="inline-flex items-center gap-1.5 text-emerald-700">
                                    @svg('heroicon-s-lock-closed', 'size-3.5')
                                    Active
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-zinc-400">
                                    @svg('heroicon-o-lock-open', 'size-3.5')
                                    None
                                </span>
                            @endif
                        </td>
                        <td class="py-4 pr-6 text-zinc-500 whitespace-nowrap">
                            @if ($d['redirect'])
                                Redirect → nomilk.dk
                            @else
                                Alias
                            @endif
                        </td>
                        <td class="py-4 pr-6 whitespace-nowrap">
                            <div class="flex items-center gap-1 justify-end opacity-0 group-hover:opacity-100 transition-opacity">
                                @if (!$d['primary'])
                                    <x-button size="sm">Set as primary</x-button>
                                @endif
                                @if (!$d['primary'])
                                    <x-button size="sm" variant="danger-text" icon="heroicon-o-trash"></x-button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table>

        {{-- Add domain --}}
        <x-form-section heading="Add Domain" description="Add an alias or redirect domain to this site.">
            <div x-data="{ type: 'alias' }">
                <div class="flex flex-col gap-4">
                    <x-form-row label="Domain">
                        <x-inputs.text placeholder="example.com" />
                    </x-form-row>
                    <x-form-row label="Type">
                        <x-inputs.select x-model="type">
                            <x-inputs.select.option value="alias">Alias</x-inputs.select.option>
                            <x-inputs.select.option value="redirect">Redirect</x-inputs.select.option>
                        </x-inputs.select>
                    </x-form-row>
                    <div x-show="type === 'redirect'" x-cloak>
                        <x-form-row label="Redirect to">
                            <x-inputs.select>
                                <x-inputs.select.option value="nomilk.dk">nomilk.dk</x-inputs.select.option>
                            </x-inputs.select>
                        </x-form-row>
                    </div>
                </div>
                <x-form-actions :always-show="true">
                    <x-button variant="primary">Add Domain</x-button>
                </x-form-actions>
            </div>
        </x-form-section>

    </div>
</x-layouts.site>
