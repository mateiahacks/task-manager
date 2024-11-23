@props(['size' => 'lg', 'variant' => 'primary', 'class' => ''])

@php
  $primaryClass = 'text-xl text-[#ffffff] font-bold rounded-2xl w-full bg-primary hover:bg-primary-dark transition-colors';
  $secondaryClass = 'text-xl text-primary font-bold rounded-2xl w-full bg-white border border-primary hover:bg-sky transition-colors'
@endphp

<button 
  {{ $attributes }}
  @class([
    'flex items-center justify-center px-6 text center text-nowrap',
    $primaryClass => $variant === 'primary',  
    $secondaryClass => $variant === 'secondary',  
    'h-12 text-[14px] pt-1' => $size === 'sm',
    'h-20' => $size === 'lg',
    $class ?? $class,
  ])
  >
    {{ $slot }}
</button>