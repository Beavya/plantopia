@if ($plants->hasPages())
    <div class="catalog-pagination">
        @foreach ($plants->links()->elements as $element)
            @if (is_string($element))
                <div>{{ $element }}</div>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $plants->currentPage())
                        <div class="catalog-pagination-item-active">{{ $page }}</div>
                    @else
                        <div data-page="{{ $page }}">{{ $page }}</div>
                    @endif
                @endforeach
            @endif
        @endforeach
    </div>
@endif
