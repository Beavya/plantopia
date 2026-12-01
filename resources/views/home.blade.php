@extends('layouts.main')

@section('title', 'Главная')

@section('content')
    <div class="container-main-banner-header">
        <header id="header">
            <img class="header-burger" src="{{ asset('assets/img/icon/burger-menu-white.svg') }}" alt="menu">

            <div class="header-logo">
                <img src="{{ asset('assets/img/icon/logo-white.svg') }}" alt="plantopia">
            </div>

            <nav class="header-nav">
                <img class="header-burger-close" src="{{ asset('assets/img/icon/burger-menu-purple.svg') }}" alt="close">

                <a href="#catalog">Растения</a>
                <a href="#about-us">О нас</a>
                <a href="#footer">Контакты</a>
            </nav>
        </header>

        <section class="main-banner">
            <h2>Магия растений открыта для каждого.</h2>
            <h1><span>Plantopia</span> — твой портал в этот мир.</h1>

            <div class="main-banner-text">
                <p>Начни собирать растения, которые тебе по душе. Учись ухаживать за ними и находи необычные сорта. Каждый из них добавит жизни твоему пространству.</p>
            </div>

            <div class="main-banner-actions">
                @auth
                    <a href="{{ route('settings') }}">Профиль</a>
                @else
                    <a href="{{ route('login') }}">Вход</a>
                    <a href="{{ route('register') }}">Регистрация</a>
                @endauth
            </div>
        </section>
    </div>

    <main>
        <div class="container-catalog-about-us">
            <section id="catalog">
                <div class="catalog-header">
                    <div class="catalog-controls">
                        <form class="catalog-search-form">
                            <input type="text" name="search" placeholder="Найти" value="{{ request('search') }}">
                            <button type="submit">
                                <img src="{{ asset('assets/img/icon/search.svg') }}" alt="search">
                            </button>
                        </form>

                        <div class="catalog-sort">
                            <button type="button" id="sort-toggle">
                                Сортировка:
                                <span id="current-sort-name">
                                    @if (request('sort') == 'care')
                                        Сложность ухода
                                    @elseif (request('sort') == 'light')
                                        Светолюбивость
                                    @elseif (request('sort') == 'size')
                                        Размер
                                    @elseif (request('sort') == 'moisture')
                                        Влаголюбивость
                                    @else
                                        Название
                                    @endif
                                </span>
                                <img src="{{ asset('assets/img/icon/arrow-sort.svg') }}" alt="open" class="sort-arrow">
                            </button>

                            <ul class="sort-dropdown">
                                <li data-sort="name" class="{{ request('sort', 'name') == 'name' ? 'active' : '' }}">Название</li>
                                <li data-sort="care" class="{{ request('sort') == 'care' ? 'active' : '' }}">Сложность ухода</li>
                                <li data-sort="light" class="{{ request('sort') == 'light' ? 'active' : '' }}">Светолюбивость</li>
                                <li data-sort="size" class="{{ request('sort') == 'size' ? 'active' : '' }}">Размер</li>
                                <li data-sort="moisture" class="{{ request('sort') == 'moisture' ? 'active' : '' }}">Влаголюбивость</li>
                            </ul>
                        </div>
                    </div>

                    <div class="catalog-filter">
                        @php
                            $activeCategories = (array) request('category_id', []);
                        @endphp

                        <button class="{{ empty($activeCategories) ? 'catalog-filter-item-active' : '' }}" data-category="all">
                            Все растения
                        </button>

                        @foreach ($categories as $category)
                            <button
                                class="{{ in_array($category->category_id, $activeCategories) ? 'catalog-filter-item-active' : '' }}"
                                data-category="{{ $category->category_id }}"
                            >
                                {{ $category->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="catalog-results">
                    @if ($plants->isEmpty())
                        <div class="catalog-not-found">Не найдено</div>
                    @else
                        @include('partials.catalog-list')
                        @include('partials.pagination')
                    @endif
                </div>
            </section>

            <section id="about-us">
                <div class="about-us-content">
                    <div class="about-us-image">
                        <img src="{{ asset('assets/img/book.png') }}" alt="book">
                    </div>

                    <div class="about-us-text">
                        <h2>Создай свой зелёный уголок</h2>
                        <p>Plantopia — это твой персональный гид в мире растений. Нажимай на картинку, чтобы открыть страницу из умной книги с советами по уходу. Здесь ты найдёшь правила полива, особенности освещения и интересные факты о каждом растении. Сохраняй понравившиеся экземпляры в свою коллекцию и создавай уникальную энциклопедию зелёных друзей.</p>
                        <p>Открывай книгу знаний о растениях легко и с удовольствием!</p>
                    </div>
                </div>
            </section>
        </div>
    </main>

    @include('partials.plant-popup')
@endsection
