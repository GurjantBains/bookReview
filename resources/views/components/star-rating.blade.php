<div class="text-{{$size}} flex items-center">
    @if($rating)
        @for ($i = 1; $i <= 5; $i++)
            @if ($rating >= $i)
                <span class="text-yellow-500">★</span>
            @elseif ($rating > $i - 1)
                <span class="text-yellow-500 relative">
                    <span class="absolute left-0 overflow-hidden w-1/2">★</span>
                    <span class="text-gray-300">★</span>
                </span>
            @else
                <span class="text-gray-300">★</span>
            @endif
        @endfor
    @else
        <span class="text-gray-400">No Rating Yet</span>
    @endif
</div>
