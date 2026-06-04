@if ($paginator->hasPages())
    <div class="pagination">
        @foreach ($elements as $element)
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="dotphantrang activephantrang"></span>
                    @else
                        <a href="{{ $url }}" class="dotphantrang"></a>
                    @endif
                @endforeach
            @endif
        @endforeach
    </div>
@endif
