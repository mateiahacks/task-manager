@props(['label', 'name', 'size'])

<div {{ $attributes }}>
    <div class="relative">
        @if ($label)
            <label
            @class([
                "absolute left-7 top-4 z-10",
                "text-xs" => $size === "sm",
            ])>{{ $label }}</label>
        @endif
        {{ $slot }}
    </div>
</div>