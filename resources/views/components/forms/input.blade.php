@props(['label', 'name', 'id', 'type'])
@php
    $defaults = [
        'value' => old($name)
    ];
    $input_class = [
        'w-full rounded-2xl bg-sky focus:border focus:border-primary focus:outline-none px-7 pt-12 pb-4',
        'border border-red-500' => $errors->has($name)
    ];
@endphp

<x-forms.field :$label :$name x-data="{ showPassword: false }">

    @if($id === "login_password")
        <input 
            {{ $attributes($defaults) }} 
            @class($input_class)
            :type="showPassword ? 'text' : 'password'"
            name={{ $name }} 
            id={{ $id }}
        />
    @else
        <input 
            {{ $attributes($defaults) }} 
            @class($input_class)
            type={{ $type }}
            name={{ $name }} 
            id={{ $id }}
        />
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
    <x-forms.error :name="$name" />
</x-forms.field>