@php
    function filterURL(array $filters) {
        return route('tasks.index', array_merge(request()->all(), $filters));
    }
@endphp

<x-dashboard-layout>
    <div class="w-full mb-14 flex justify-between items-center">
        <x-heading>{{ __('dashboard.tasks_heading') }}</x-heading>
        <div class="flex gap-6">
            <x-forms.button size="sm" variant="secondary" form="delete-old"> {{ __('dashboard.delete_old_tasks') }} </x-forms.button>
            <a href={{ route('tasks.create') }}>
                <x-forms.button size="sm" class="space-x-2 items-center"> 
                    <x-icons.plus-circle class="mb-1" />
                    <p>{{ __('dashboard.add_task') }}</p>    
                </x-forms.button>
            </a>

            <form id="delete-old" method="POST" action={{ route('tasks.deleteOld') }} class="hidden">
                @csrf
            </form>
        </div>
    </div>
    <div class="w-full flex [&>*]:py-6 [&>*]:px-10 border-b text-lg">
        <div class="w-[20%]">{{ __('dashboard.name_column') }}</div>
        <div class="w-[30%]">{{ __('dashboard.desc_column') }}</div>
        <div class="w-[13%] flex items-center gap-3">
            <p class="text-nowrap">{{ __('dashboard.created_at_column') }}</p>
            <div>
                <a href={{ filterURL(['sort_by' => 'created_at', 'sort_order' => 'asc']) }}>
                    <x-icons.sort-up />
                </a>
                <a href={{ filterURL(['sort_by' => 'created_at', 'sort_order' => 'desc']) }}>
                    <x-icons.sort-down />
                </a>

            </div>
        </div>
        <div class="w-[13%] flex items-center gap-3 text-nowrap">
            <p>{{ __('dashboard.due_date_column') }}</p>
            <div>
                <a href={{ filterURL(['sort_by' => 'due_date', 'sort_order' => 'asc']) }}>
                    <x-icons.sort-up />
                </a>
                <a href={{ filterURL(['sort_by' => 'due_date', 'sort_order' => 'desc']) }}>
                    <x-icons.sort-down />
                </a>
            </div>
        </div>
        <div class="w-[24%]">{{ __('dashboard.actions_column') }}</div>
    </div>
    @foreach ($tasks as $task)
    <div class="w-full flex [&>*]:py-4 [&>*]:px-10">
        <div class="w-[20%] text-nowrap overflow-hidden text-light-gray">{{ $task->title }}</div>
        <div class="w-[30%] text-nowrap overflow-hidden text-light-gray"> {{$task->description}} </div>
        <div class="w-[13%] text-light-gray">{{ Carbon\Carbon::parse($task->created_at)->format('Y/m/d') }}</div>
        <div @class([
                'w-[13%] text-light-gray',
                'text-red-500' => $task->due_date < now()
            ])>
            {{ Carbon\Carbon::parse($task->due_date)->format('Y/m/d') }}
        </div>
        <div class="w-[24%] space-x-8 flex flex-nowrap">
            <button form="delete-form/{{$task->id}}" class="text-dark-gray underline">{{ __('dashboard.delete') }}</button>
            <a href={{ route('tasks.edit', ['task' => $task->id]) }} class="text-dark-gray underline">{{ __('dashboard.edit') }}</a>
            <a href={{ route('tasks.show', ['task'=>$task->id]) }} class="text-dark-gray underline">{{ __('dashboard.show') }}</a>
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