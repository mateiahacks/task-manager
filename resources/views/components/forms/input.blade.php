@props(['label' => '', 'name' => '', 'id' => '', 'type' => '', 'size' => 'lg'])
@php
    $formatted_name = str_replace(['[', ']'], ['.', ''], $name);
    $defaults = [ 'value' => old($formatted_name) ];
    $input_class = [
        'w-full rounded-2xl bg-sky focus:border focus:border-primary focus:outline-none',
        'border border-red-500' => $errors->has(str_replace(['[', ']'], ['.', ''], $name)),
        'px-7 pt-12 pb-4' => $size === "lg",
        'px-7 pt-7 pb-6' => $size === "sm",
        'px-7 pt-9 pb-[12px] text-light-gray' => $size === "sm" && $label, 
    ];
@endphp

<x-forms.field :$size :$label :$name x-data="{ showPassword: false }">
    @if($id === "login_password")
            <input 
            {{ $attributes }} 
            :type="showPassword ? 'text' : 'password'"
            id="{{ $id }}"
            name="{{ $name }}"
            @class($input_class)
        />
    @else
        <div class="relative">
            <input 
                {{ $attributes($defaults) }} 
                type="{{ $type }}"
                name="{{ $name }}"
                @class($input_class)
            />
        </div>
    @endif

    @if ($id === "login_password")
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