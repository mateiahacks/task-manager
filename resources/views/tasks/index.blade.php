@php
    function formatDate(string $date): string {
        return str_replace('-', '/', $date); 
    }
    function filterURL(array $filters) {
        return route('tasks.index', array_merge(request()->all(), $filters));
    }
@endphp

<x-dashboard-layout>
    <div class="w-full mb-14 flex justify-between items-center">
        <x-heading>{{ __('dashboard.tasks_heading') }}</x-heading>
        <div class="flex gap-6">
            <x-forms.button size="sm" variant="secondary" form="delete-old"> DELETE OLD TASKS </x-forms.button>
            <x-forms.button size="sm" class="space-x-2 items-center"> 
                <x-icons.plus-circle class="mb-1" />
                <p>ADD TASK</p>    
            </x-forms.button>

            <form id="delete-old" method="POST" action={{ route('tasks.deleteOld') }} class="hidden">
                @csrf
            </form>
        </div>
    </div>
    <div class="w-full flex [&>*]:py-6 [&>*]:px-10 border-b text-lg">
        <div class="w-[20%]">Task name</div>
        <div class="w-[30%]">Description</div>
        <div class="w-[13%] flex items-center gap-3">
            <p>Created at</p>
            <div>
                <a href={{ filterURL(['sort_by' => 'created_at', 'sort_order' => 'asc']) }}>
                    <x-icons.sort-up />
                </a>
                <a href={{ filterURL(['sort_by' => 'created_at', 'sort_order' => 'desc']) }}>
                    <x-icons.sort-down />
                </a>

            </div>
        </div>
        <div class="w-[13%] flex items-center gap-3">
            <p>Due Date</p>
            <div>
                <a href={{ filterURL(['sort_by' => 'due_date', 'sort_order' => 'asc']) }}>
                    <x-icons.sort-up />
                </a>
                <a href={{ filterURL(['sort_by' => 'due_date', 'sort_order' => 'desc']) }}>
                    <x-icons.sort-down />
                </a>
            </div>
        </div>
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
            <button form="delete-form/{{$task->id}}" class="text-dark-gray underline">Delete</button>
            <a href="" class="text-dark-gray underline">Edit</a>
            <a href="" class="text-dark-gray underline">Show</a>
        </div>
        <form id="delete-form/{{$task->id}}" method="POST" action={{ route('tasks.delete', ['task'=>$task->id]) }} class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
    @endforeach
    <div class="w-full flex justify-center mt-20">
        {{$tasks->appends(request()->input())->links()}}
    </div>
</x-dashboard-layout>