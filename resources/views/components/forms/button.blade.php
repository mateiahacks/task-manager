@props(['size'])

@php
  $primaryClass = 'text-xl text-[#ffffff] font-bold rounded-2xl w-full h-20 bg-primary hover:bg-primary-dark transition-colors';
@endphp

<button {{ $attributes->merge(['class' => $primaryClass]) }}>
    {{ $slot }}
</button>