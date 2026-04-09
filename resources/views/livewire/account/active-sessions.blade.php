<div
    x-data="{ open: @entangle('confirmingLogout') }"
    @keydown.escape.window="open = false"
>
    <x-form-section heading="Active Sessions" description="Manage and log out of your active sessions on other browsers and devices.">
        <ul class="divide-y divide-border">
            @foreach ($sessions as $session)
                <li class="flex items-center justify-between gap-4 py-1">
                    <div class="flex items-center gap-3">
                        <div class="text-zinc-400">
                            @if (in_array($session->platform, ['iPhone', 'iPad', 'Android']))
                                <x-heroicon-o-device-phone-mobile class="size-6" />
                            @else
                                <x-heroicon-o-computer-desktop class="size-6" />
                            @endif
                        </div>
                        <div>
                            <div class="text-sm font-medium text-zinc-800">
                                {{ $session->platform }} &mdash; {{ $session->browser }}
                            </div>
                            <div class="text-xs text-zinc-400">
                                {{ $session->ip_address }} &middot; {{ $session->last_activity }}
                            </div>
                        </div>
                    </div>
                    <div class="shrink-0">
                        @if ($session->is_current)
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2 py-1 rounded-full bg-emerald-50 text-emerald-700">
                                <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                Current
                            </span>
                        @else
                            <x-button size="sm" variant="ghost" wire:click="revokeSession('{{ $session->id }}')">Revoke</x-button>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>

        <x-form-row description="Revoke all sessions except your current one. You will need to re-authenticate on other devices.">
            <x-button variant="default" wire:click="confirmRevokeAll">
                Log out other devices
            </x-button>
        </x-form-row>
    </x-form-section>

    <x-modal>
        <div class="flex items-start gap-4 mb-5">
            <div class="flex items-center justify-center size-10 rounded-xl corner-squircle bg-zinc-100 shrink-0">
                <x-heroicon-o-device-phone-mobile class="size-5 text-zinc-600" />
            </div>
            <div>
                <h3 class="font-medium text-zinc-900">Log out other devices</h3>
                <p class="text-sm text-zinc-500 mt-0.5">Enter your password to revoke all other active sessions.</p>
            </div>
        </div>

        <form wire:submit="revokeAllOtherSessions">
            <x-inputs.password
                wire:model="password"
                label="Password"
                name="password"
                autocomplete="current-password"
                :error="$errors->first('password')"
            />

            <div class="flex justify-end gap-2 mt-5">
                <x-button @click="open = false">Cancel</x-button>
                <x-button type="submit" variant="primary" loadingTarget="revokeAllOtherSessions">Log out devices</x-button>
            </div>
        </form>
    </x-modal>
</div>
