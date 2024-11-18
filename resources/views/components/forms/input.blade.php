@props(['label', 'name', 'id', 'type'])
@php
    $defaults = [
        'class' => 'w-full rounded-2xl bg-sky focus:border focus:border-primary focus:outline-none px-7 pt-12 pb-4',
        'value' => old($name)
    ];
@endphp

<x-forms.field :$label :$name >
    <input 
        {{ $attributes($defaults) }} 
        type={{ $type }} 
        name={{ $name }} 
        id={{ $id }}
    />
    @if ($id === "password")
        <img 
            class="absolute top-8 right-8 cursor-pointer"
            src={{ Vite::asset('resources/assets/images/eye-on.png') }} 
            alt="eye"
            id="toggle_password"
        />
    @endif
    @error($name)
        <x-forms.error>{{ $message }}</x-forms.error>
    @enderror
</x-forms.field>