@props(['label', 'name'])

<div {{ $attributes }}>
    <div class="relative">
        @if ($label)
            <label class="absolute left-7 top-4">{{ $label }}</label>
        @endif
        {{ $slot }}
    </div>
</div>