@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 hover:text-blue-900 focus:outline-none transition duration-150 ease-in-out';
$activeStyle = ($active ?? false) ? 'border-color: #F4B400; color: #0B1F3B;' : 'color: #0B1F3B;';
@endphp

<a {{ $attributes->merge(['class' => $classes, 'style' => $activeStyle]) }}>
    {{ $slot }}
</a>
