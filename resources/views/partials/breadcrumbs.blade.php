<!-- Breadcrumbs Navigation (Optional) -->
@if(!empty($breadcrumbs) && count($breadcrumbs) > 0)
<nav class="mb-4 text-sm" aria-label="Breadcrumb">
    <ol class="flex items-center gap-2 flex-wrap">
        @foreach($breadcrumbs as $key => $breadcrumb)
            @if($loop->last)
                <li class="text-gray-600">{{ $breadcrumb['label'] }}</li>
            @else
                <li>
                    <a href="{{ $breadcrumb['url'] }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2">
                        {{ $breadcrumb['label'] }}
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            @endif
        @endforeach
    </ol>
</nav>
@endif
