<x-dashboard-layout>
    <div class="flex items-center justify-center">
        <form action="" class="w-[35%] flex flex-col items-center gap-10">
            @csrf
            <x-heading>PROFILE</x-heading>
            <div class="w-full">
                <x-forms.input 
                    type="email"
                    placeholder="Enter your email"
                    label="E-mail"
                    size="sm"
                    name="email"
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
                        id="cover_img"
                        name="cover_img"
                        defaultImage="/storage/cover.png"
                        currentImage="/storage/cover.png"
                        text="UPLOAD COVER"
                    />
                    <x-image-upload
                        id="profile_img"
                        name="profile_img"
                        defaultImage="/storage/profile.png"
                        currentImage="/storage/profile.png"
                        text="UPLOAD PROFILE"
                    />
                </div>
                <x-forms.button type="submit">CHANGE</x-forms.button>
            </div>
        </form>
    </div>
</x-dashboard-layout>