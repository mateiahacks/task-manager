@props(['label' => '', 'name' => '', 'id' => '', 'type' => ''])
@php
    $defaults = [
        'value' => old($name)
    ];
    $input_class = [
        'resize-none w-full rounded-2xl bg-sky focus:border focus:border-primary focus:outline-none p-6 h-[150px]',
        'border border-red-500' => $errors->has($name), 
    ];
@endphp

<x-forms.field :$label :$name>
    <textarea 
        {{ $attributes }}
        name={{ $name }} 
        id={{ $id }}
        @class($input_class)></textarea>
    <x-forms.error :name="$name" />
</x-forms.field>