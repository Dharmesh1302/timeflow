@props(['status'])

@php
    $classes = ($status === 'active')
                ? 'bg-green-100 text-green-800 border-green-200'
                : 'bg-gray-100 text-gray-800 border-gray-200';

    $text = ($status === 'active') ? 'Currently Working' : 'Offline';
@endphp

<span class="{{ $classes }} border px-3 py-1 rounded-full text-sm font-semibold">
    {{ $text }}
</span>
