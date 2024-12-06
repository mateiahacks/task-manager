@props(['label', 'name', 'size' => 'lg', 'disabled' => false])

<div {{ $attributes }}>
    <div class="relative">
        @if ($name === "due_date")
            <label
                @class([
                    "absolute left-7 top-4 z-10 h-0",
                    "text-xs" => $size === "sm",
                ])
            >
                {{ $label }}
            </label>
        @elseif (($label && $size === 'sm' && !$disabled))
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