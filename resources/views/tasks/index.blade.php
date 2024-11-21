@php
    function formatDate(string $date): string {
        return str_replace('-', '/', $date); 
    }
@endphp

<x-dashboard-layout>
    <div class="w-full mb-14">
        <x-heading>{{ __('dashboard.tasks_heading') }}</x-heading>
    </div>
    <div class="w-full flex [&>*]:py-6 [&>*]:px-10 border-b text-lg">
        <div class="w-[20%]">Task name</div>
        <div class="w-[30%]">Description</div>
        <div class="w-[13%]">Created at</div>
        <div class="w-[13%]">Due Date</div>
        <div class="w-[24%]">Actions</div>
    </div>
    @foreach ($tasks as $task)
    <div class="w-full flex [&>*]:py-6 [&>*]:px-10 border-b">
        <div class="w-[20%] text-nowrap overflow-hidden text-light-gray">{{ $task->title }}</div>
        <div class="w-[30%] text-nowrap overflow-hidden text-light-gray"> {{$task->description}} </div>
        <div class="w-[13%] text-light-gray">{{ explode(' ',formatDate($task->created_at))[0] }}</div>
        <div @class([
                'w-[13%] text-light-gray',
                'text-red-500' => $task->due_date < now()
            ])>
            {{ formatDate($task->due_date) }}
        </div>
        <div class="w-[24%] space-x-8">
            <a href="" class="text-dark-gray underline">Delete</a>
            <a href="" class="text-dark-gray underline">Edit</a>
            <a href="" class="text-dark-gray underline">Show</a>
        </div>
    </div>
    @endforeach
    <div class="w-full flex justify-center mt-20">
        {{$tasks->appends(request()->input())->links()}}
    </div>
</x-dashboard-layout>