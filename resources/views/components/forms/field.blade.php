@props(['label', 'name', 'size', 'disabled'])

<div {{ $attributes }}>
    <div class="relative">
        @if ($label && $size === 'sm' && !$disabled)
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
        @if ($label && ($size === 'lg' || $disabled))
            <label
                @class([
                    "absolute left-7 top-4 z-10 h-0",
                    "text-xs" => $size === "sm",
                    'text-light-gray' => $disabled
                ])
                >
                    {{ $label }}
            </label>
        @endif
        {{ $slot }}
    </div>
</div>