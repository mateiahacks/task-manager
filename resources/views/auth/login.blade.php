<?php
$img_path = 'resources/assets/images/intersect.png';
?>

<x-global-layout>
    <div class="w-1/2 h-ful hidden md:block">
        <img 
            class="h-full object-cover object-center"
            src={{ Vite::asset($img_path) }} 
            alt="intersect"
        >
    </div>
    <div class="w-full md:w-1/2 h-full flex items-center justify-center">
        <x-forms.login />
    </div>
</x-global-layout>
