
@extends('layouts.auth')

@section('title', 'Страница не найдена')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/error-404.css') }}">
@endpush

@section('content')
    <main class="not-found-main">
        <div class="not-found-content">
            <h1>404</h1>
            <h2>Страница не найдена.</h2>
            <p>Мы не можем найти запрашиваемую вами страницу. Возможно, она была перемещена или удалена.</p>
        </div>
    </main>
@endsection
