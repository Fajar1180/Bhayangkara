@props(['title' => null, 'subtitle' => null, 'icon' => null, 'borderColor' => 'border-t-4 border-blue-900'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow ' . $borderColor]) }} style="border-top-color: #0B1F3B;">
    <div class="p-6">
        @if($icon)
            <div class="flex items-center gap-4">
                <div class="p-3 rounded-lg bg-blue-50" style="background-color: rgba(11, 31, 59, 0.05);">
                    <i class="{{ $icon }} text-2xl" style="color: #0B1F3B;"></i>
                </div>
                <div class="flex-1">
                    @if($title)
                        <p class="text-gray-600 text-sm font-medium">{{ $title }}</p>
                    @endif
                    <div class="text-2xl font-bold" style="color: #0B1F3B;">{{ $slot }}</div>
                    @if($subtitle)
                        <p class="text-xs text-gray-500 mt-1">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
        @else
            @if($title)
                <h3 class="text-lg font-semibold mb-2" style="color: #0B1F3B;">{{ $title }}</h3>
            @endif
            <div class="text-gray-700">{{ $slot }}</div>
        @endif
    </div>
</div>
