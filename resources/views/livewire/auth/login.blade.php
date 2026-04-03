<div class="w-full max-w-sm">
    <div class="mb-8 text-center">
        <x-logo class="size-8 mx-auto mb-4 text-emerald-600" />
        <h1 class="text-xl font-semibold text-content">Sign in to your account</h1>
    </div>

    <form wire:submit="login" class="bg-white border border-zinc-200 rounded-2xl corner-squircle shadow-sm p-6 space-y-4">
        <div>
            <x-inputs.text
                wire:model="email"
                label="Email"
                type="email"
                name="email"
                autocomplete="email"
                autofocus
            />
            @error('email')
                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <x-inputs.text
                wire:model="password"
                label="Password"
                type="password"
                name="password"
                autocomplete="current-password"
            />
            @error('password')
                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-x-2">
            <input
                wire:model="remember"
                id="remember"
                type="checkbox"
                class="rounded border-zinc-300 text-emerald-600 shadow-xs focus:ring-emerald-500 cursor-pointer"
            >
            <label for="remember" class="text-sm text-zinc-600 cursor-pointer select-none">Remember me</label>
        </div>

        <x-button type="submit" variant="primary" class="w-full justify-center">
            Sign in
        </x-button>
    </form>
</div>
