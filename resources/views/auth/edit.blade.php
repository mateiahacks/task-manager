<x-dashboard-layout>
    <a class="flex items-center gap-1 ml-20 cursor-pointer" href="{{ route('tasks.index') }}">
        <x-icons.arrow-left class="mb-1"/>
        <p class="text-xl">{{ __('profile-page.back') }}</p>
    </a>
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
                    disabled="true"
                    value="{{ $user->email }}"
                />

                <div class="mt-16 space-y-6">
                    <h2 class="text-center text-dark-gray">{{ __('profile-page.change_password') }}</h2>

                    <x-forms.input 
                        type="password"
                        placeholder="{{ __('profile-page.current_password') }}"
                        size="sm"
                        label="{{ __('profile-page.current_password') }}"
                        name="current_password"
                    />
                    <x-forms.input 
                        type="password"
                        placeholder="{{ __('profile-page.new_password') }}"
                        size="sm"
                        label="{{ __('profile-page.current_password') }}"
                        name="new_password"
                    />
                    <x-forms.input 
                        type="password"
                        placeholder="{{ __('profile-page.repeat_password') }}"
                        size="sm"
                        label="{{ __('profile-page.current_password') }}"
                        name="new_password_confirm"
                    />
                </div>

                <div class="my-16 space-y-8">
                    <h2 class="text-center text-dark-gray">{{ __('profile-page.change_photos') }}</h2>

                    <x-image-upload
                        id="avatar"
                        name="avatar"
                        defaultImage="{{ Storage::url('avatars/profile.png')}}"
                        currentImage="{{Storage::url(Auth::user()->avatar ? Auth::user()->avatar : 'avatars/profile.png') }}"
                        text="{{ __('profile-page.upload_profile') }}"
                    />

                    <x-image-upload
                        id="cover"
                        name="cover"
                        defaultImage="{{ Storage::url('covers/default-cover.png') }}"
                        currentImage="{{ Storage::url(Storage::disk('public')->exists('covers/cover.png') ? 'covers/cover.png' : 'covers/default-cover.png') }}"
                        text="{{ __('profile-page.upload_cover') }}"
                    />
                    
                </div>
                <x-forms.button type="submit">{{ __('profile-page.change') }}</x-forms.button>
            </div>
        </form>
    </div>
</x-dashboard-layout>