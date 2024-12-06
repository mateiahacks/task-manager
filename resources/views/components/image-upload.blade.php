@props(['id', 'defaultImage', 'currentImage', 'text', 'name'])

<div>
    <div x-data="{ fileUrl: '{{ $currentImage }}', remove: false }" class="flex items-center gap-6">
        <template x-if="fileUrl">
            <img :src="fileUrl" alt="Preview" class="w-20 h-20 object-cover object-center rounded-lg" />
        </template>
        <label
            for="{{ $id }}"
            @class([
                'flex items-center gap-2 justify-center px-6 text-nowrap h-12 text-[13px] pt-1 cursor-pointer',
                'text-xl text-primary font-bold rounded-2xl max-w-52 min-w-52 bg-white border border-primary hover:bg-sky transition-colors',
            ])
        >
            <x-icons.upload class="mb-1 w-5"/>
            <p>{{ $text }}</p>
        </label>
        <div 
            class="font-bold text-dark-gray px-6 cursor-pointer"
            @click="fileUrl='{{ $defaultImage }}'; remove=true;"
            x-show="fileUrl !== '{{ $defaultImage }}'"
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