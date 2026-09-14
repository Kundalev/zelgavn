@extends('index.root')

@section('pageTitle', 'О квартале')


@section('content')
    <section class="complex" style="background: linear-gradient(90deg,rgba(34,34,34,.8),rgba(34,34,34,.8)),url({{ optional($componentMain->image)->getUrl('genplan', $componentMain) }}) no-repeat; background-size: cover">
        <div class="container">
            <div class="complex__inner">
                <div class="complex__content">
                    <h1 class="complex__title">
                        {{ $componentMain->custom_attributes->title }}
                    </h1>
                    <div class="complex__subtitle">
                        {{ $componentMain->custom_attributes->subtitle }}
                    </div>
                </div>
                <div class="complex__video">
                    <a data-fancybox="video" href=" {!! $componentMain->custom_attributes->link_video !!}"
                       tabindex="0"
                       class="complex__video-link">
                    <span>
                        <svg>
                            <use xlink:href="{{ asset('assets/index/img/vector.svg#play') }}"></use>
                        </svg>
                    </span>
                        Смотреть видео
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="complex-about">
        <div class="container">
            <div class="info-title">
                {{ $componentMain->custom_attributes->info_title }}
            </div>
            <div class="complex-about__content">
                <div class="subtitle">
                    {{ $componentMain->custom_attributes->short_content }}
                </div>
                <div class="complex-about__right">
                    <div class="complex-about__text">
                        {!! $componentMain->custom_attributes->content !!}
                    </div>
                    {{--<a href="#" class="btn-green">
                        Выбрать апартаменты
                    </a>--}}
                </div>
            </div>
        </div>
    </section>

    @if($componentGenplan->image)
        <section class="genplan-block">
            <div class="container">
                <h2 class="title">
                    Схема генерального плана
                </h2>
            </div>
            <img class="genplan-block__img"
                 src="{{ optional($componentGenplan->image)->getUrl('fullhd', $componentGenplan) }}" alt="">

        </section>
    @endif

    <section class="director">
        <div class="container">
            <div class="director__inner">
                <div class="director__left">
                    <div class="subtitle">
                        {{ $componentQuotes->custom_attributes->name }}
                    </div>
                    <div class="director__position">
                        {{ $componentQuotes->custom_attributes->position }}
                    </div>
                    @if($componentQuotes->image)
                        <div class="director__photo-wrap">
                            <img class="director__photo"
                                 src="{{ optional($componentQuotes->image)->getUrl('main', $componentQuotes) }}" alt="">
                        </div>
                    @endif
                </div>
                <div class="director__quote">
                    {!! $componentQuotes->custom_attributes->content !!}
                </div>
            </div>
        </div>
    </section>


    <section class="quarter-adv quarter-adv_complex">
        <div class="container">
            <h2 class="title">
                Преимущества жилого комплекса
            </h2>
            <div class="quarter-adv__inner">
                <div class="quarter-adv__item item">
                    <div class="item__img">
                        <svg>
                            <use xlink:href="/assets/index/img/vector.svg#quarter-adv1"></use>
                        </svg>
                    </div>
                    <div class="item__text">
                        Организованная <br>застройка
                    </div>
                </div>
                <div class="quarter-adv__item item">
                    <div class="item__img">
                        <svg>
                            <use xlink:href="/assets/index/img/vector.svg#quarter-adv2"></use>
                        </svg>
                    </div>
                    <div class="item__text">
                        Проверенный <br>застройщик
                    </div>
                </div>
                <div class="quarter-adv__item item">
                    <div class="item__img">
                        <svg>
                            <use xlink:href="/assets/index/img/vector.svg#quarter-adv3"></use>
                        </svg>
                    </div>
                    <div class="item__text">
                        Удобное <br>расположение
                    </div>
                </div>
                <div class="quarter-adv__item item">
                    <div class="item__img">
                        <svg>
                            <use xlink:href="/assets/index/img/vector.svg#quarter-adv4"></use>
                        </svg>
                    </div>
                    <div class="item__text">
                        Современная <br>архитектура
                    </div>
                </div>
                <div class="quarter-adv__item item">
                    <div class="item__img">
                        <svg>
                            <use xlink:href="/assets/index/img/vector.svg#quarter-adv5"></use>
                        </svg>
                    </div>
                    <div class="item__text">
                        Гольф - клуб
                    </div>
                </div>
                <div class="w-100">
                    <h3>{!! $componentMain->custom_attributes->title_tur_3d !!}</h3>
                    <div>{!! $componentMain->custom_attributes->iframe_3d !!}</div>
                </div>
            </div>

        </div>

        <div class="container">
            <div class="dots-block"></div>
            <div class="quarter-adv__slider slider horizontal-slider">
                @foreach($componentBenefits->images as $image)
                    <div class="horizontal-slider__item">
                        <img src="{{ optional($image)->getUrl('index', $componentBenefits) }}" alt="">
                    </div>
                @endforeach
            </div>
            <div class="quarter-adv__bottom">
                <div class="subtitle">
                    {{ $componentBenefits->custom_attributes->short_content }}
                </div>
                <div class="quarter-adv__text">
                    {!! $componentBenefits->custom_attributes->content !!}
                </div>
            </div>
        </div>
    </section>

    @include('index.components.forms.form-name-phone')

    <section class="map">
        <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3Ab26ddcb3dda438db071a8e521595e13b2a9bcba0938cd696c89b79909ff40699&amp;source=constructor" width="100%" height="550" frameborder="0"></iframe>
    </section>
@endsection
