@if ($plants->isEmpty())
    <div class="catalog-not-found">
        {{ $emptyMessage ?? 'Не найдено' }}
    </div>
@else
    <div class="catalog-list">
        @foreach ($plants as $index => $plant)
            @php
                $isBig = $hasBigCard && $index === 0;
            @endphp

            <article class="plant-card {{ $isBig ? 'big-card' : '' }}" data-id="{{ $plant->plant_id }}">
                <img
                    class="plant-card-img"
                    src="{{ asset('assets/img/plants/' . $plant->image) }}"
                    alt="{{ $plant->name }}"
                >

                <div class="plant-card-content">
                    <div class="plant-card-info">
                        <h3>{{ $plant->name }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($plant->description, 30) }}</p>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@endif
