@props(['type'])

@php
    $baseClasses = "w-full py-3 px-4 rounded-lg font-bold shadow transition duration-200 text-white";

    $specificClasses = match($type) {
        'primary' => 'bg-blue-600 hover:bg-blue-700',
        'danger' => 'bg-red-600 hover:bg-red-700',
        default => 'bg-gray-500'
    };
@endphp

<button {{ $attributes->merge(['class' => "$baseClasses $specificClasses"]) }}>
    {{ $slot }}
</button>
