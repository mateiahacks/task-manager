@props(['label', 'name', 'size'])

<div {{ $attributes }}>
    <div class="relative">
        @if ($label && $size === 'sm')
            <template x-if="inputValue">
                <label
                @class([
                    "absolute left-7 top-4 z-10 h-0",
                    "text-xs" => $size === "sm",
                ])
                >
                    {{ $label }}
                </label>
            </template>
        @endif
        @if ($label && $size === 'lg')
            <label
                @class([
                    "absolute left-7 top-4 z-10 h-0",
                    "text-xs" => $size === "sm",
                ])
                >
                    {{ $label }}
            </label>
        @endif
        {{ $slot }}
    </div>
</div>