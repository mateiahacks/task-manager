<x-dashboard-layout>
    <div class="flex items-center justify-center">
        <form method="POST" action="{{ route('auth.update') }}" class="w-[35%] flex flex-col items-center gap-10" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <x-heading>PROFILE</x-heading>
            <div class="w-full">
                <x-forms.input 
                    type="email"
                    placeholder="Enter your email"
                    label="E-mail"
                    size="sm"
                    disabled
                    value="{{ $user->email }}"
                />

                <div class="mt-16 space-y-6">
                    <h2 class="text-center text-dark-gray">CHANGE PASSWORD</h2>

                    <x-forms.input 
                        type="password"
                        placeholder="Current password"
                        size="sm"
                        name="current_password"
                    />
                    <x-forms.input 
                        type="password"
                        placeholder="New password"
                        size="sm"
                        name="new_password"
                    />
                    <x-forms.input 
                        type="password"
                        placeholder="Retype new password"
                        size="sm"
                        name="new_password_confirm"
                    />
                </div>

                <div class="my-16 space-y-8">
                    <h2 class="text-center text-dark-gray">CHANGE PHOTOS</h2>

                    <x-image-upload
                        id="cover"
                        name="cover"
                        defaultImage="{{ Storage::url('covers/default-cover.png') }}"
                        currentImage="{{ Storage::url(Storage::disk('public')->exists('covers/cover.png') ? 'covers/cover.png' : 'covers/default-cover.png') }}"
                        text="UPLOAD COVER"
                    />
                    <x-image-upload
                        id="avatar"
                        name="avatar"
                        defaultImage="{{ Storage::url('avatars/profile.png')}}"
                        currentImage="{{Storage::url(Auth::user()->avatar ? Auth::user()->avatar : 'avatars/profile.png') }}"
                        text="UPLOAD PROFILE"
                    />
                </div>
                <x-forms.button type="submit">CHANGE</x-forms.button>
            </div>
        </form>
    </div>
</x-dashboard-layout>