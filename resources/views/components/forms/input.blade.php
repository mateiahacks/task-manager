@props(['label' => '', 'name' => '', 'id' => '', 'type' => '', 'size' => 'lg', 'value' => '', 'disabled'=>false])
@php
    $isPassword = $type === "password";
    $formatted_name = str_replace(['[', ']'], ['.', ''], $name);
    $defaults = $disabled ? ['value' => old($formatted_name), 'disabled' => true] : [ 'value' => old($formatted_name) ];
    $input_class = [
        'w-full rounded-2xl bg-sky focus:border focus:border-primary focus:outline-none',
        'border border-red-500' => $errors->has($formatted_name),
        'px-7 pt-12 pb-4' => $size === "lg",
        'px-7 pt-7 pb-6' => $size === "sm",
        'text-light-gray' => $disabled
    ];
@endphp

<x-forms.field 
    :$disabled :$size :$label :$name 
    x-data="{ 
        showPassword: false, 
        inputValue: '{{ (!$value || $errors->has($formatted_name)) ? addslashes(htmlspecialchars_decode(old($formatted_name))) : addslashes(htmlspecialchars_decode($value)) }}' 
    }"
>
    @if($isPassword)
            <input 
            {{ $attributes }} 
            :type="showPassword ? 'text' : 'password'"
            id="{{ $id }}"
            name="{{ $name }}"
            x-model="inputValue"
            @class($input_class)
            :class="inputValue ? 'px-7 pt-9 pb-[16px]' : ''"
        />
    @else
        <div class="relative">
            <input 
                {{ $attributes($defaults) }} 
                type="{{ $type }}"
                name="{{ $name }}"
                value="{{ $value }}"
                x-model="inputValue"
                @class($input_class)
                :class="inputValue || '{{ $type === "date" }}' ? 'px-7 pt-9 pb-[16px]' : ''"
            />
        </div>
    @endif

    @if ($isPassword)
        <div class="absolute top-8 right-8 cursor-pointer">
            <x-icons.eye-on
                x-show="!showPassword" 
                @click="showPassword = true"
            />
            <x-icons.eye-off 
                @click="showPassword = false" 
                x-show="showPassword" 
            />
        </div>
    @endif
    <x-forms.error :name="$formatted_name" />
</x-forms.field>