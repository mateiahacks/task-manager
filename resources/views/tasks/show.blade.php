<x-dashboard-layout>
    <div class="w-full mb-20 flex justify-between items-center">
        <x-heading>{{ $task->title }}</x-heading>
        <a href={{ route('tasks.edit', ['task' => $task->id]) }}>
            <x-forms.button size="sm" variant="secondary" class="flex gap-4">
                <x-icons.edit class="mb-2"/>
                <p>{{ __('task.edit') }}</p>
            </x-forms.button>
        </a>
    </div>
    <div class="mb-14">
        <p class="text-sm text-light-gray mb-3">{{ __('task.description') }}</p>
        <p class="text-lg">{{ $task->description }}</p>
    </div>
    <div class="flex items-center gap-16">
        <div>
            <p class="text-sm text-light-gray mb-2">{{ __('task.created_date') }}</p>
            <p class="text-lg text-dark-gray">{{ Carbon\Carbon::parse($task->created_at)->format('Y/m/d') }}</p>
        </div>
        <div>
            <p class="text-sm text-light-gray mb-2">{{ __('task.due_date') }}</p>
            <p class="text-lg text-dark-gray">{{ Carbon\Carbon::parse($task->due_date)->format('Y/m/d') }}</p>
        </div>
    </div>
</x-dashboard-layout>