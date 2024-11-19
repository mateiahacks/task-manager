<form method="POST" action={{ route('login.store') }} class="w-2/3 space-y-6">
    @csrf
    <div class="flex justify-between mb-16">
        <div>
            <x-heading>{{ __('login-page.greeting') }}</x-heading>
            <p class="text-light-gray mt-2">{{ __('login-page.details') }}</p>
        </div>
        <img 
            src={{ Vite::asset('resources/assets/images/smile.png') }} 
            alt="smile" 
            class="w-18 h-12"
        />
    </div>
    <x-forms.input 
        label="{{ __('login-page.email')}}"
        type="email"
        name="email" 
        id="email"
        placeholder="{{ __('login-page.email_placeholder')}}"
    />
    <x-forms.input 
        label="{{ __('login-page.password')}}"
        type="password" 
        name="password" 
        id="password"
        placeholder="{{ __('login-page.password_placeholder')}}"
    />
    <x-forms.button>
        {{ __('login-page.login') }}
    </x-forms.button>
</form>