@props(['color' => 'navy'])

@php
$colors = [
    'navy' => [
        'bg' => 'bg-blue-900',
        'bgHover' => 'hover:bg-blue-1000',
        'style' => 'background-color: #0B1F3B;',
        'styleHover' => 'hover:background-color: #051d2b;'
    ],
    'gold' => [
        'bg' => 'bg-yellow-500',
        'bgHover' => 'hover:bg-yellow-600',
        'style' => 'background-color: #F4B400;',
        'styleHover' => 'hover:background-color: #d99e00;'
    ],
    'danger' => [
        'bg' => 'bg-red-600',
        'bgHover' => 'hover:bg-red-700',
        'style' => 'background-color: #DC2626;',
        'styleHover' => 'hover:background-color: #b91c1c;'
    ],
    'success' => [
        'bg' => 'bg-green-600',
        'bgHover' => 'hover:bg-green-700',
        'style' => 'background-color: #16A34A;',
        'styleHover' => 'hover:background-color: #15803d;'
    ],
];

$selected = $colors[$color] ?? $colors['navy'];
@endphp

<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex items-center justify-center px-4 py-2 rounded-lg font-medium text-white text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 gap-2'
]) }} style="{{ $selected['style'] }}">
    {{ $slot }}
</button>
