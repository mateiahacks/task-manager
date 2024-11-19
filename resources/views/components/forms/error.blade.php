@props(['name'])

@error($name)
    <p class="text-red-500 text-sm ml-4 mt-2">
    {{ $message }}
    </p>
@enderror