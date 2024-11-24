@props(['label' => '', 'name' => '', 'type' => '', 'value' => old($name)])
@php
    $input_class = [
        'resize-none w-full rounded-2xl bg-sky focus:border focus:border-primary focus:outline-none p-6 h-[150px]',
        'border border-red-500' => $errors->has($name), 
    ];
@endphp

<x-forms.field :$label :$name>
    <textarea 
        {{ $attributes }}
        name={{ $name }} 
        @class($input_class)>{{ htmlspecialchars_decode($value) }}</textarea>
    <x-forms.error :name="$name" />
</x-forms.field>