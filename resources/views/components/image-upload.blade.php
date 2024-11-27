@props(['id', 'defaultImage', 'currentImage', 'text', 'name'])

<div>
    <div x-data="{ fileUrl: '{{ $currentImage }}', remove: false }" class="flex items-center gap-4">
        <template x-if="fileUrl">
            <img :src="fileUrl" alt="Preview" class="w-20 h-20 object-cover" />
        </template>
        <label
            for="{{ $id }}"
            @class([
                'flex items-center justify-center px-6 text center text-nowrap h-12 text-xs pt-1 cursor-pointer',
                'text-xl text-primary font-bold rounded-2xl w-full bg-white border border-primary hover:bg-sky transition-colors',
            ])
        >
            <x-icons.upload />
            <p>{{ $text }}</p>
        </label>
        <div 
            class="font-bold text-dark-gray px-6 cursor-pointer"
            @click="fileUrl='{{ $defaultImage }}'; remove=true; console.log('teest')"
            >
            <p>{{ __('profile-page.delete') }}</p>
        </div>
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="file" 
            class="hidden"
            accept="image/*"
            @change="fileUrl = URL.createObjectURL($event.target.files[0]); remove=false"
        >
        <input type="hidden" name="{{"delete_$name"}}" :value="remove ? 1 : 0">
    </div>
    <x-forms.error :name="$name"/>
</div>