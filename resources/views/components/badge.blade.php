@props(['type' => 'gray', 'icon' => null])

@php
$colors = [
    'gray' => 'bg-gray-100 text-gray-800',
    'blue' => 'bg-blue-100 text-blue-900',
    'green' => 'bg-green-100 text-green-900',
    'red' => 'bg-red-100 text-red-900',
    'yellow' => 'bg-yellow-100 text-yellow-900',
    'purple' => 'bg-purple-100 text-purple-900',
    'active' => 'bg-green-100 text-green-900',
    'inactive' => 'bg-gray-100 text-gray-800',
    'draft' => 'bg-yellow-100 text-yellow-900',
    'published' => 'bg-blue-100 text-blue-900',
    'finished' => 'bg-gray-100 text-gray-800',
];

$colorClass = $colors[$type] ?? $colors['gray'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-medium ' . $colorClass]) }}>
    @if($icon)
        <i class="{{ $icon }}"></i>
    @endif
    {{ $slot }}
</span>
