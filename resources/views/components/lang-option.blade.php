@props(['name'])

<a 
    href={{ route('change.language', ['locale' => $name]) }}
    @class([
        "cursor-pointer rounded-xl p-3 w-24 flex items-center justify-center",
        "bg-sky font-bold" => app()->getLocale() == $name,
    ]) >
    {{ $slot }}
</a>