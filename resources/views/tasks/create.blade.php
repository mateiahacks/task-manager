<x-dashboard-layout>
    <div class="flex items-center justify-center">
        <form action="" class="w-[35%] flex flex-col items-center gap-6">
            @csrf
            <x-heading>CREATE TASK</x-heading>
            <div class="w-full space-y-6">
                <x-forms.input 
                    placeholder="Task name in English"
                    size="sm"
                />
                <x-forms.input 
                    placeholder="Task name in Georgian"
                    size="sm"
                />
                <x-forms.textarea 
                    placeholder="Description in English"
                />
                <x-forms.textarea 
                    placeholder="Description in Georgian"
                />
                <x-forms.input 
                    placeholder="Task name in Georgian"
                    type="date"
                    label="Due date"
                    placeholder="dd/mm/yyyy"
                    id="due_date"
                    size="sm"
                />
                <x-forms.button class="pt-1">CREATE TASK</x-forms.button>
            </div>
        </form>
    </div>
</x-dashboard-layout>