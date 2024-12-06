<x-dashboard-layout>
    <div class="flex items-center justify-center">
        <form method="POST" action="{{ route('tasks.update', ['task' => $task->id]) }}" class="w-[35%] flex flex-col items-center gap-10">
            @csrf
            @method('PATCH')
            <x-heading> {{ __('task-form.edit_task') }} </x-heading>
            <div class="w-full space-y-6">
                <x-forms.input 
                    placeholder="{{ __('task-form.name_placeholder_en') }}"
                    label="{{ __('task-form.name_placeholder_en') }}"
                    size="sm"
                    name="title[en]"
                    value="{{ $task->getTranslation('title', 'en') }}"
                />
                <x-forms.input 
                    placeholder="{{ __('task-form.name_placeholder_ka') }}"
                    label="{{ __('task-form.name_placeholder_ka') }}"
                    size="sm"
                    name="title[ka]"
                    value="{{ $task->getTranslation('title', 'ka') }}"
                />
                <x-forms.textarea 
                    placeholder="{{ __('task-form.desc_placeholder_en') }}"
                    label="{{ __('task-form.desc_placeholder_en') }}"
                    name="description[en]"
                    value="{{ $task->getTranslation('description', 'en') }}"
                />
                <x-forms.textarea 
                    placeholder="{{ __('task-form.desc_placeholder_ka') }}"
                    label="{{ __('task-form.desc_placeholder_ka') }}"
                    name="description[ka]"
                    value="{{ $task->getTranslation('description', 'ka') }}"
                />
                <x-forms.input 
                    placeholder="{{ __('task-form.due_date') }}"
                    type="date"
                    label="{{ __('task-form.due_date') }}"
                    placeholder="dd/mm/yyyy"
                    id="due_date"
                    name="due_date"
                    size="sm"
                    value="{{ $task->due_date }}"
                />
                <x-forms.button class="pt-1"> {{ __('task-form.edit_changes') }}</x-forms.button>
            </div>
        </form>
    </div>
</x-dashboard-layout>