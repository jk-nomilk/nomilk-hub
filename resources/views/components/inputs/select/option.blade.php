@props(['value', 'label' => null])

<li data-option-value="{{ $value }}" data-option-label="{{ $label }}" class="hidden">
    {{ $slot }}
    @if ($label)<span>{{ $label }}</span>@endif
</li>