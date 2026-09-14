@extends('index.root')
@push('style')
<link rel="stylesheet" href="{{ asset('assets/index/css/404.css') }}">
@endpush
@section('pageTitle', 404)

@section('content')
{{--    <section class="error-page">--}}
{{--        <div class="error-page__title">--}}
{{--            404--}}
{{--        </div>--}}
{{--        <div class="error-page__subtitle">--}}
{{--            Такой страницы не существует--}}
{{--        </div>--}}
{{--    </section>--}}
    <div class="page-404">
        <div class="page-404__img">
            <picture><img src="{{ asset('assets/index/img/404-zg.jfif') }}" alt=""></picture>
        </div>
        <div class="page-404__content">
            <div class="page-404__title"> <span>404</span><span>Похоже, такой страницы больше нет</span></div>
            <div class="page-404__links">
                <p>Популярные страницы:</p>
                <ul>
                    <li><a href="/realty-search/">Подбор квартир</a></li>
                    <li><a href="/immovables">Недвижимость</a></li>
                    <li><a href="/usloviya-pokupki">Условия покупки</a></li>
                    <li><a href="/about-complex">О Зеленой Гавани</a></li>
                    <li>
                        <p>Также вы можете вернуться на <a href="/">Главную</a></p>
                    </li>
                </ul>
            </div>
        </div>
    </div>

@endsection

