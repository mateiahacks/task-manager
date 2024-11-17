<?php
$smile_img_path = 'resources/assets/images/smile.png';
?>

<form action="/login" class="w-2/3 space-y-6">
    <div class="flex justify-between mb-16">
        <div>
            <x-heading>WELCOME BACK!</x-heading>
            <p class="text-light-gray mt-1">Please enter your details</p>
        </div>
        <img 
            src={{ Vite::asset($smile_img_path) }} 
            alt="smile" 
            class="w-18 h-12"
        />
    </div>
    <x-forms.input 
        label="E-mail"
        type="email"
        name="email" 
        placeholder="Write your email"
    />
    <x-forms.input 
        label="Password"
        type="password" 
        name="password" 
        placeholder="Write your password"
    />
    <x-forms.button>
        LOG IN
    </x-forms.button>
</form>