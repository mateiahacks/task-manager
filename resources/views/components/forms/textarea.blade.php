@props(['label' => '', 'name' => '', 'type' => '', 'value' => ''])
@php
    $formatted_name = str_replace(['[', ']'], ['.', ''], $name); // convert name like title[en] to title.en
    $defaults = [ 'value' => old($formatted_name) ];
    $input_class = [
        'resize-none w-full rounded-2xl bg-sky focus:border focus:border-primary focus:outline-none p-6 h-[150px]',
        'border border-red-500' => $errors->has(str_replace(['[', ']'], ['.', ''], $name)), 
    ];
@endphp

<x-forms.field 
    size="sm" :$label :$name 
    x-data="{ inputValue: '{{ (!$value || $errors->has($formatted_name)) ? addslashes(htmlspecialchars_decode(old($formatted_name))) : addslashes(htmlspecialchars_decode($value)) }}' }"
    >
    <textarea 
        {{ $attributes($defaults) }}
        name="{{ $name }}" 
        x-model="inputValue"
        @class($input_class)
        :class="inputValue ? 'pt-9' : '' "
        >{{ htmlspecialchars_decode($value ? $value : old($formatted_name)) }}</textarea>
    <x-forms.error :name="$formatted_name" />
</x-forms.field>