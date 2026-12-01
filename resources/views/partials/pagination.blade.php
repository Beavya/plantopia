@if ($plants->hasPages())
    <div class="catalog-pagination">
        @foreach ($plants->getUrlRange(1, $plants->lastPage()) as $page => $url)
            @if ($page == $plants->currentPage())
                <div class="catalog-pagination-item-active">
                    {{ $page }}
                </div>
            @else
                <div data-page="{{ $page }}">
                    {{ $page }}
                </div>
            @endif
        @endforeach
    </div>
@endif
