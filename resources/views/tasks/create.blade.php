<x-dashboard-layout>
    <div class="flex items-center justify-center">
        <form method="POST" action="{{ route('tasks.store') }}" class="w-[35%] flex flex-col items-center gap-10">
            @csrf
            <x-heading>{{ __('task-form.create_task') }}</x-heading>
            <div class="w-full space-y-6">
                <x-forms.input 
                    placeholder="{{ __('task-form.name_placeholder_en') }}"
                    label="{{ __('task-form.name_placeholder_en') }}"
                    size="sm"
                    name="title[en]"
                />
                <x-forms.input 
                    placeholder="{{ __('task-form.name_placeholder_ka') }}"
                    label="{{ __('task-form.name_placeholder_ka') }}"
                    size="sm"
                    name="title[ka]"
                />
                <x-forms.textarea 
                    placeholder="{{ __('task-form.desc_placeholder_en') }}"
                    label="{{ __('task-form.desc_placeholder_en') }}"
                    name="description[en]"
                />
                <x-forms.textarea 
                    placeholder="{{ __('task-form.desc_placeholder_ka') }}"
                    label="{{ __('task-form.desc_placeholder_ka') }}"
                    name="description[ka]"
                />
                <x-forms.input 
                    placeholder="{{ __('task-form.due_date') }}"
                    type="date"
                    label="{{ __('task-form.due_date') }}"
                    placeholder="dd/mm/yyyy"
                    id="due_date"
                    name="due_date"
                    size="sm"
                />
                <x-forms.button class="pt-1">{{ __('task-form.create_task') }}</x-forms.button>
            </div>
        </form>
    </div>
</x-dashboard-layout>