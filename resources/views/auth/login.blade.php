@php
$img_path = Storage::url(Storage::disk('public')->exists('covers/cover.png') ? 'covers/cover.png' : 'covers/default-cover.png');
@endphp

<x-global-layout>
    <div class="w-1/2 h-ful hidden md:block">
        <img 
            class="h-full object-cover object-center rounded-l-3xl"
            src={{ $img_path }} 
            alt="intersect"
        >
    </div>
    <div class="relative w-full md:w-1/2 h-full flex items-center justify-center">
        <x-forms.login />
        <div class="absolute bottom-5 m-auto">
            <x-lang-switcher />
        </div>
    </div>
</x-global-layout>
