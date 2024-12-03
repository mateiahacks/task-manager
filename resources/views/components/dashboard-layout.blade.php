@php
    $img_url = Storage::url(Auth::user()->avatar ? Auth::user()->avatar : 'avatars/profile.png');
@endphp

<x-global-layout>
    <div class="flex flex-col py-12 gap-5 justify-between items-center w-[12%] h-full bg-sky rounded-lg">
        <div class="space-y-28 flex flex-col items-center">
            <img 
                class="w-24 h-24 rounded-full object-cover object-center"
                src={{ $img_url }} 
                alt="profile" 
            />

            <div class="flex flex-col gap-10">
                <a href="{{ route('tasks.index') }}" class="flex items-center gap-3 cursor-pointer">
                    <x-icons.task />
                    <p>{{ __('dashboard.my_tasks') }}</p>
                </a>
                <a href="{{ route('tasks.index', ['past_due' => true]) }}" class="flex items-center gap-3 cursor-pointer">
                    <x-icons.hourglass />
                    <p>{{ __('dashboard.due_tasks') }}</p>
                </a>
                <a href="{{ route('auth.edit') }}" class="flex items-center gap-3 cursor-pointer">
                    <x-icons.profile />
                    <p>{{ __('dashboard.profile') }}</p>
                </a>
            </div>
        </div>

        <form method="post" action={{ route('logout') }}>
            @csrf
            <button class="flex gap-3">
                <x-icons.logout />
                <span>{{ __('dashboard.logout') }}</span>
            </button>
        </form>
    </div>
    <div class="w-[88%] h-full relative p-24 overflow-auto">
        {{ $slot }}
        <div class="fixed bottom-10 right-16">
            <x-lang-switcher />
        </div>
    </div>
</x-global-layout>