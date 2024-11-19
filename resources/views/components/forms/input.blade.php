@props(['label', 'name', 'id', 'type'])
@php
    $defaults = [
        'value' => old($name)
    ];
@endphp

<x-forms.field :$label :$name >
    <input 
        {{ $attributes($defaults) }} 
        @class([
            'w-full rounded-2xl bg-sky focus:border focus:border-primary focus:outline-none px-7 pt-12 pb-4',
            'border border-red-500' => $errors->has($name)
        ])
        type={{ $type }} 
        name={{ $name }} 
        id={{ $id }}
    />
    @if ($type === "password")
        <x-icons.eye-on class="absolute top-8 right-8 cursor-pointer" id="toggle_password_on"/>
        <x-icons.eye-off class="absolute top-8 right-8 cursor-pointer" id="toggle_password_off"/>
    @endif
    <x-forms.error :name="$name" />
</x-forms.field>