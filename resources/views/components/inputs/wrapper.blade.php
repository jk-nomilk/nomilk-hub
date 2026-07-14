@props([
    'label'       => null,
    'instruction' => null,
    'layout'      => 'stacked',
    'align'       => 'start',
    'error'       => null,
    'required'    => false,
    'name'        => null,
    'dashedTop'   => false,
])

@if ($layout === 'inline')
    <div class="flex {{ $align === 'center' ? 'items-center' : 'items-start' }} gap-6 [&:has(+div[style*='none'])]:border-b-0" @if($dashedTop) style="border-top-style: dashed" @endif>
        <label @if($name) for="{{ $name }}" @endif class="w-full shrink">
            @if ($label)
                <div class="block font-medium text-sm text-zinc-800">
                    {{ $label }}
                    @if ($required)<span class="text-rose-500 ml-0.5">*</span>@endif
                </div>
            @endif
            @if ($instruction)
                <p class="text-sm text-zinc-500 mt-0.5">{{ $instruction }}</p>
            @endif
        </label>
        <div class="flex grow sm:justify-end justify-start items-center max-w-64 w-full">
            <div class="w-full">
                {{ $slot }}
                @if ($error)
                    <p class="mt-1.5 text-sm text-rose-600">{{ $error }}</p>
                @endif
            </div>
        </div>
    </div>
@else
    <div class="w-full">
        @if ($label)
            <label @if($name) for="{{ $name }}" @endif class="block font-medium text-sm text-zinc-800 mb-1.5">
                {{ $label }}
                @if ($required)<span class="text-rose-500 ml-0.5">*</span>@endif
            </label>
        @endif
        @if ($instruction)
            <p class="text-sm text-zinc-500 mb-3">{{ $instruction }}</p>
        @endif
        {{ $slot }}
        @if ($error)
            <p class="mt-1.5 text-sm text-rose-600">{{ $error }}</p>
        @endif
    </div>
@endif
