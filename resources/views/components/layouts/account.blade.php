<x-layouts.app :breadcrumbs="[
    \App\Support\Breadcrumbs::navSegment($navItems, 'accounts.index'),
    [
        'label'         => auth()->user()->name,
        'url'           => route('account'),
        'image'         => auth()->user()->avatar && auth()->user()->avatar_source === 'upload' ? \Illuminate\Support\Facades\Storage::url(auth()->user()->avatar) : null,
        'icon_color'    => auth()->user()->avatar_color ?? 'zinc-600',
        'siblings'      => null,
        'reactive_user' => true,
    ],
]">
    <x-slot:left>
        <x-account-nav />
    </x-slot:left>
    {{ $slot }}
</x-layouts.app>