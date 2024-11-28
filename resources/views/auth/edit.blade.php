<x-dashboard-layout>
    <div class="flex items-center justify-center">
        <form method="POST" action="{{ route('auth.update') }}" class="w-[35%] flex flex-col items-center gap-10" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <x-heading>{{ __('profile-page.profile') }}</x-heading>
            <div class="w-full">
                <x-forms.input 
                    type="{{ __('profile-page.profile') }}"
                    label="{{ __('profile-page.email') }}"
                    size="sm"
                    disabled
                    value="{{ $user->email }}"
                />

                <div class="mt-16 space-y-6">
                    <h2 class="text-center text-dark-gray">{{ __('profile-page.change_password') }}</h2>

                    <x-forms.input 
                        type="password"
                        placeholder="{{ __('profile-page.current_password') }}"
                        size="sm"
                        name="current_password"
                    />
                    <x-forms.input 
                        type="password"
                        placeholder="{{ __('profile-page.new_password') }}"
                        size="sm"
                        name="new_password"
                    />
                    <x-forms.input 
                        type="password"
                        placeholder="{{ __('profile-page.repeat_password') }}"
                        size="sm"
                        name="new_password_confirm"
                    />
                </div>

                <div class="my-16 space-y-8">
                    <h2 class="text-center text-dark-gray">{{ __('profile-page.change_photos') }}</h2>

                    <x-image-upload
                        id="cover"
                        name="cover"
                        defaultImage="{{ Vite::asset('resources/assets/default-cover.png') }}"
                        currentImage="{{ Storage::disk('public')->exists('covers/cover.png') ? Storage::url('covers/cover.png') : Vite::asset('resources/assets/default-cover.png') }}"
                        text="{{ __('profile-page.upload_cover') }}"
                    />
                    <x-image-upload
                        id="avatar"
                        name="avatar"
                        defaultImage="{{ Vite::asset('resources/assets/default-profile.png')}}"
                        currentImage="{{Auth::user()->avatar ? Storage::url(Auth::user()->avatar) : Vite::asset('resources/assets/default-profile.png') }}"
                        text="{{ __('profile-page.upload_profile') }}"
                    />
                </div>
                <x-forms.button type="submit">{{ __('profile-page.change') }}</x-forms.button>
            </div>
        </form>
    </div>
</x-dashboard-layout>