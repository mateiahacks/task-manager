@props(['label', 'name', 'id', 'type'])
@php
    $defaults = [
        'type' => 'text',
        'id' => $name,
        'name' => $name,
        'placeholder' => 'Write',
        'class' => 'w-full rounded-2xl bg-sky focus:border focus:border-primary focus:outline-none px-7 pt-12 pb-4',
        'value' => old($name)
    ];
@endphp

<x-forms.field :$label :$name >
    <input {{ $attributes($defaults) }} />
    @if ($id === "password")
        <img 
            class="absolute top-8 right-8 cursor-pointer"
            src={{ Vite::asset('resources/assets/images/eye-on.png') }} 
            alt="eye"
            id="toggle_password"
        />
    @endif
</x-forms.field>