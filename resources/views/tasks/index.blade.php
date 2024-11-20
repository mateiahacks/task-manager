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
    <div class="w-full flex [&>*]:py-6 [&>*]:px-10 border-b text-light-gray">
        <div class="w-[20%] text-nowrap overflow-hidden">{{ $task->title }}</div>
        <div class="w-[30%] text-nowrap overflow-hidden"> {{$task->description}} </div>
        <div class="w-[13%]">{{ explode(' ',formatDate($task->created_at))[0] }}</div>
        <div class="w-[13%]">{{ formatDate($task->due_date) }}</div>
        <div class="w-[24%]"></div>
    </div>
    @endforeach
    <div class="w-full flex justify-center mt-20">
        {{$tasks->links()}}
    </div>
</x-dashboard-layout>