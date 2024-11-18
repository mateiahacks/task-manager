<?php
$smile_img_path = 'resources/assets/images/smile.png';
?>

<form action="/login" class="w-2/3 space-y-6">
    <div class="flex justify-between mb-16">
        <div>
            <x-heading>{{ __('login-page.greeting') }}</x-heading>
            <p class="text-light-gray mt-2">{{ __('login-page.details') }}</p>
        </div>
        <img 
            src={{ Vite::asset($smile_img_path) }} 
            alt="smile" 
            class="w-18 h-12"
        />
    </div>
    <x-forms.input 
        label="{{ __('login-page.email')}}"
        type="email"
        name="email" 
        placeholder="{{ __('login-page.email_placeholder')}}"
    />
    <x-forms.input 
        label="{{ __('login-page.password')}}"
        type="password" 
        name="password" 
        placeholder="{{ __('login-page.password_placeholder')}}"
    />
    <x-forms.button>
        {{ __('login-page.login') }}
    </x-forms.button>
</form>