@if ($plants->isEmpty())
    <div class="catalog-not-found">Не найдено</div>
@else
    <div class="catalog-list">
        @foreach ($plants as $index => $plant)
            <article class="plant-card {{ !request()->filled('category_id') && !request()->filled('search') && $plants->currentPage() === 1 && $index === 0 ? 'big-card' : '' }}" data-id="{{ $plant->plant_id }}">
                <img class="plant-card-img" src="{{ asset('assets/img/plants/' . $plant->image) }}" alt="{{ $plant->name }}">
                <div class="plant-card-content">
                    <div class="plant-card-info">
                        <h3>{{ $plant->name }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($plant->description, 30) }}</p>
                    </div>
                    @auth
                        <div class="plant-card-actions">
                            <img src="{{ asset('assets/img/icon/book-white.svg') }}" alt="collection">
                        </div>
                    @endauth
                </div>
            </article>
        @endforeach
    </div>
@endif
