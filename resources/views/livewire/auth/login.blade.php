<div class="w-full max-w-md">
    <div class="mb-8 text-center">
        <x-logo class="size-14 mx-auto text-emerald-600 rounded-2xl" />
    </div>

    <x-panel>
    <form wire:submit="login" @keydown.enter.prevent="$wire.login()" class="space-y-4">
        <x-inputs.text
            wire:model.live="email"
            label="Email"
            type="email"
            name="email"
            autocomplete="email"
            autofocus
            :error="$errors->first('email')"
        />

        <x-inputs.password
            wire:model.live="password"
            label="Password"
            name="password"
            autocomplete="current-password"
            :error="$errors->first('password')"
        />

        <div class="flex items-center gap-x-2">
            <input
                wire:model="remember"
                id="remember"
                type="checkbox"
                class="rounded border-zinc-300 text-emerald-600 shadow-xs focus:ring-emerald-500 cursor-pointer"
            >
            <label for="remember" class="text-sm text-zinc-600 cursor-pointer select-none">Remember me</label>
        </div>

        <x-button type="submit" variant="success" class="w-full justify-center">
            Sign in
        </x-button>

        <div class="flex items-center gap-3">
            <div class="flex-1 h-px bg-zinc-200"></div>
            <span class="text-xs text-zinc-400">Or</span>
            <div class="flex-1 h-px bg-zinc-200"></div>
        </div>

        <x-button type="button" variant="primary" icon="heroicon-o-finger-print" class="w-full justify-center">
            Sign in with passkey
        </x-button>
    </form>
    </x-panel>
</div>
