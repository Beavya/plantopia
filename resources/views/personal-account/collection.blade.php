@extends('layouts.personal-account')

@section('title', 'Моя коллекция')
@section('header-title', 'Коллекция')
@section('nav-collection', 'active')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/collection.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plant-popup.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/plant-popup.js') }}" defer></script>
    <script src="{{ asset('assets/js/collection.js') }}" defer></script>
@endpush

@section('content')
    <section class="plants" id="collection-page">
        @if ($plants->isEmpty())
            <div class="catalog-not-found">Коллекция пуста</div>
        @else
            <div class="plant-cards">
                @foreach ($plants as $plant)
                    <article class="plant-card" data-id="{{ $plant->plant_id }}">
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

        @include('partials.pagination', [
            'plants' => $plants,
        ])
    </section>

    @include('partials.plant-popup')
@endsection
