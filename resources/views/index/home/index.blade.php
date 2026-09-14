@extends('index.root')

@section('content')
    <section class="main">
        <div class="main__slider-wrap">

          <!--  <form class="main__form-wrap form-wrap" action="/realty-search" method="GET">
                <div class="form-wrap__mob-header">
                    <button type="reset" class="simple-link uppercase">Сбросить</button>
                    <a class="form-wrap__close js-search-close">
                        <img src="/img/close.svg">
                    </a>
                </div>
                <span class="form-wrap__title">Подобрать свободную квартиру</span>
                <div class="form-wrap__row">
                    <div class="form-wrap__label form-wrap__label_sm">Тип недвижимости</div>
                    <div class="radio-btns-list">
                        <label for="slider_type_all" class="custom-radio radio-btns-list__item">
                            <input class="custom-radio__input" type="radio" id="slider_type_all" name="rtypes[]"
                                   value="0">
                            <span class="custom-radio__title">
                            <img src="/img/check-sm.svg" class="custom-radio__icon">
                            Все
                        </span>
                        </label>
                        @if(!$realtyTypes->isEmpty())
                            @foreach($realtyTypes as $realtyType)
                                <label for="slider_type_{{ $realtyType->id }}"
                                       class="custom-radio radio-btns-list__item">
                                    <input class="custom-radio__input" type="radio"
                                           id="slider_type_{{ $realtyType->id }}" name="rtypes[]"
                                           value="{{ $realtyType->id }}">
                                    <span class="custom-radio__title">
                            <img src="/img/check-sm.svg" class="custom-radio__icon">
                            {{ $realtyType->title }}
                        </span>
                                </label>
                            @endforeach
                        @endif
                    </div>
                </div>
                <div class="form-wrap__row">
                    <div class="form-wrap__label form-wrap__label_sm">Количество комнат</div>
                    <div class="checkbox-list">
                        <label class="custom-checkbox checkbox-list__item wide" for="slider_rooms_1">
                            <input class="custom-checkbox__input" type="checkbox" id="slider_rooms_1" name="studio"
                                   value="1">
                            <span class="custom-checkbox__title">СТУДИЯ</span>
                        </label>
                        <label class="custom-checkbox checkbox-list__item" for="slider_rooms_2">
                            <input class="custom-checkbox__input" type="checkbox" id="slider_rooms_2" name="rooms[]"
                                   value="1">
                            <span class="custom-checkbox__title">1</span>
                        </label>
                        <label class="custom-checkbox checkbox-list__item" for="slider_rooms_3">
                            <input class="custom-checkbox__input" type="checkbox" id="slider_rooms_3" name="rooms[]"
                                   value="2">
                            <span class="custom-checkbox__title">2</span>
                        </label>
                        <label class="custom-checkbox checkbox-list__item" for="slider_rooms_4">
                            <input class="custom-checkbox__input" type="checkbox" id="slider_rooms_4" name="rooms[]"
                                   value="3">
                            <span class="custom-checkbox__title">3</span>
                        </label>
                        <label class="custom-checkbox checkbox-list__item" for="slider_rooms_5">
                            <input class="custom-checkbox__input" type="checkbox" id="slider_rooms_5" name="rooms[]"
                                   value="4">
                            <span class="custom-checkbox__title">4</span>
                        </label>
                        {{-- <label class="custom-checkbox checkbox-list__item" for="slider_rooms_6">--}}
                        {{-- <input class="custom-checkbox__input" type="checkbox" id="slider_rooms_6" name="rooms[]" value="5">--}}
                        {{-- <span class="custom-checkbox__title">5</span>--}}
                        {{-- </label>--}}
                    </div>
                </div>
                <div class="form-wrap__row">
                    <div class="form-wrap__label form-wrap__label_sm">Площадь, м²</div>
                    <div class="range-slider">
                        <input type="text" class="js-input-range" data-min="29" data-max="135" data-grid="false"
                               data-type="double" value=""/>
                        <input type="text" hidden class="js-input-min" value="29" name="min_square">
                        <input type="text" hidden class="js-input-max" value="135" name="max_square">
                    </div>
                </div>
                <div class="row sm-pad form-wrap__desktop-btns">
                    <div class="col-6">
                        <button type="reset" class="btn-border btn-md btn-full-w">Сбросить</button>
                    </div>
                    <div class="col-6">
                        <button type="submit" class="btn-green btn-md btn-full-w"/>
                        Найти</button>
                    </div>
                </div>
                <button type="submit" value="Найти" class="btn-green btn-md btn-full-w form-wrap__mob-btn">Найти
                </button>
            </form> -->

            <div class="main__slider">

                @foreach($sliders as $slider)
                    <div class="main__item item">
{{--                        <div class="main__slider-img main__slider-{{ $slider->id }}"></div>--}}
                        
                        @auth
                            <div class="main__slider-img main__slider-{{ $slider->id }} layout-gray">
                                <picture>
                                    @if($slider->image1920)
                                        <source srcset="{{ optional($slider->image1920)->getUrl('') }}" media="(min-width: 1500px)">
                                    @endif
                                    @if($slider->image1366)
                                        <source srcset="{{ optional($slider->image1366)->getUrl('') }}" media="(min-width: 1024px)">
                                    @endif
                                    @if($slider->image900)
                                        <source srcset="{{ optional($slider->image900)->getUrl('') }}" media="(min-width: 640px)">
                                    @endif
                                    @if($slider->image360)
                                        <source srcset="{{ optional($slider->image360)->getUrl('') }}" media="(min-width: 0)">
                                    @endif
                                    <img
                                        class="main__slider-img-inside"
                                         src="{{ optional($slider->image1920)->getUrl('') }}">
                                </picture>
                            </div>
                        @else
                            <div class="main__slider-img main__slider-{{ $slider->id }}" style="background: linear-gradient(180deg, rgba(34, 34, 34, 0.5) 0%, rgba(34, 34, 34, 0.5) 100%), url({{ optional($slider->image1920)->getUrl('') }})"></div>
                        @endauth
                        <a href="{{ $slider->custom_attributes->button_link }}" class="slide-link-layout"
                           rel="nofollow"></a>
                        <div class="container">
                            <div class="item__content">
                                <div class="item__title">
                                    {{ $slider->custom_attributes->title }}
                                </div>
                                <div class="item__subtitle">
                                    {{ $slider->custom_attributes->description }}
                                </div>
                                <a href="{{ $slider->custom_attributes->button_link }}" class="btn-green">
                                    {{ $slider->custom_attributes->button_text }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </section>

    @if($realtyTypeCottages || $realtyTypeTaunhausy || $realtyTypeLinehouses || $realtyTypeUrbanVilla || $realtyTypeCityHouse || $realtyTypeUrbanHouses || $realtyTypeParking)
        <section class="realty">
            <div class="container">
                <div class="dots-block"></div>
                <h1 class="title">
{{--                    {{ $settings->custom_attributes->building_types }}--}}
                </h1>
            </div>
            <div class="hover-slider">
                @if($realtyTypeCottages)
                    <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeCottages->slug]) }}"
                       class="hover-slider__item">
                        <div class="hover-slider__img">
                            @if($realtyTypeCottages->custom_attributes->promo)
                                <span class="item__discount">{{ $realtyTypeCottages->custom_attributes->promo }}</span>
                            @endif
                            <img src="{{ optional($realtyTypeCottages->mainImage)->getUrl('index') }}" alt="">
                        </div>
                        <div class="hover-slider__content">
                            <div class="hover-slider__title">
                                @if($realtyTypeCottages->custom_attributes->square_value)
                                    <div class="custom-tooltip-house__bottom">
                                        <div class="custom-tooltip-house__bottom-l">
                                            <div class="custom-tooltip-house__wrap">
                                                <span class="custom-tooltip-house__wrap-title">{{$realtyTypeCottages->custom_attributes->square_value}}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="bg-text">
                                    <div class="bg-text__title">{{ $realtyTypeCottages->title }}</div>
                                </div>

                            </div>
                            <div class="hover-slider__desc">{{ $realtyTypeCottages->custom_attributes->prev_desc }}</div>
                        </div>
                    </a>
                @endif

                @if($realtyTypeUrbanHouses)
                    <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeUrbanHouses->slug]) }}"
                       class="hover-slider__item">
                        <div class="hover-slider__img">
                            @if($realtyTypeUrbanHouses->custom_attributes->promo)
                                <span class="item__discount">{{ $realtyTypeUrbanHouses->custom_attributes->promo }}</span>
                            @endif
                            <img src="{{ optional($realtyTypeUrbanHouses->mainImage)->getUrl('index') }}" alt="">
                        </div>
                        <div class="hover-slider__content">
                            <div class="hover-slider__title">
                                @if($realtyTypeUrbanHouses->custom_attributes->square_value)
                                    <div class="custom-tooltip-house__bottom">
                                        <div class="custom-tooltip-house__bottom-l">
                                            <div class="custom-tooltip-house__wrap">
                                                <span class="custom-tooltip-house__wrap-title">{{$realtyTypeUrbanHouses->custom_attributes->square_value}}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                    <div class="bg-text">
                                        <div class="bg-text__title">{{ $realtyTypeUrbanHouses->title }}</div>
                                    </div>

                            </div>
                            <div class="hover-slider__desc">{{ $realtyTypeUrbanHouses->custom_attributes->prev_desc }}</div>
                        </div>
                    </a>
                @endif

                @if($realtyTypeCityHouse)
                    <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeCityHouse->slug]) }}"
                       class="hover-slider__item">
                        <div class="hover-slider__img">
                            @if($realtyTypeCityHouse->custom_attributes->promo)
                                <span class="item__discount">{{ $realtyTypeCityHouse->custom_attributes->promo }}</span>
                            @endif
                            <img src="{{ optional($realtyTypeCityHouse->mainImage)->getUrl('index') }}" alt="">
                        </div>
                        <div class="hover-slider__content">
                            <div class="hover-slider__title">
                                @if($realtyTypeCityHouse->custom_attributes->square_value)
                                    <div class="custom-tooltip-house__bottom">
                                        <div class="custom-tooltip-house__bottom-l">
                                            <div class="custom-tooltip-house__wrap">
                                                <span class="custom-tooltip-house__wrap-title">{{$realtyTypeCityHouse->custom_attributes->square_value}}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                    <div class="bg-text">
                                        <div class="bg-text__title">{{ $realtyTypeCityHouse->title }}</div>
                                    </div>

                            </div>
                            <div class="hover-slider__desc">{{ $realtyTypeCityHouse->custom_attributes->prev_desc }}</div>
                        </div>
                    </a>
                @endif

                @if($realtyTypeTaunhausy)
                    <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeTaunhausy->slug]) }}"
                       class="hover-slider__item">
                        <div class="hover-slider__img">
                            @if($realtyTypeTaunhausy->custom_attributes->promo)
                                <span class="item__discount">{{ $realtyTypeTaunhausy->custom_attributes->promo }}</span>
                            @endif
                            <img src="{{ optional($realtyTypeTaunhausy->mainImage)->getUrl('index') }}" alt="">
                        </div>
                        <div class="hover-slider__content">
                            <div class="hover-slider__title">
                                @if($realtyTypeTaunhausy->custom_attributes->square_value)
                                    <div class="custom-tooltip-house__bottom">
                                        <div class="custom-tooltip-house__bottom-l">
                                            <div class="custom-tooltip-house__wrap">
                                                <span class="custom-tooltip-house__wrap-title">{{$realtyTypeTaunhausy->custom_attributes->square_value}}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                    <div class="bg-text">
                                        <div class="bg-text__title"> {{ $realtyTypeTaunhausy->title }}</div>
                                    </div>

                            </div>
                            <div class="hover-slider__desc">{{ $realtyTypeTaunhausy->custom_attributes->prev_desc }}</div>
                        </div>
                    </a>
                @endif

                @if($realtyTypeLinehouses)
                    <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeLinehouses->slug]) }}"
                       class="hover-slider__item">
                        <div class="hover-slider__img">
                            @if($realtyTypeLinehouses->custom_attributes->promo)
                                <span class="item__discount">{{ $realtyTypeLinehouses->custom_attributes->promo }}</span>
                            @endif
                            <img src="{{ optional($realtyTypeLinehouses->mainImage)->getUrl('index') }}" alt="">
                        </div>
                        <div class="hover-slider__content">
                            <div class="hover-slider__title">
                                @if($realtyTypeLinehouses->custom_attributes->square_value)
                                    <div class="custom-tooltip-house__bottom">
                                        <div class="custom-tooltip-house__bottom-l">
                                            <div class="custom-tooltip-house__wrap">
                                                <span class="custom-tooltip-house__wrap-title">{{$realtyTypeLinehouses->custom_attributes->square_value}}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                    <div class="bg-text">
                                        <div class="bg-text__title">{{ $realtyTypeLinehouses->title }}</div>
                                    </div>

                            </div>
                            <div class="hover-slider__desc">{{ $realtyTypeLinehouses->custom_attributes->prev_desc }}</div>
                        </div>
                    </a>
                @endif
                @if($realtyTypeDuplex)
                    <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeDuplex->slug]) }}"
                       class="hover-slider__item">
                        <div class="hover-slider__img">
                            @if($realtyTypeDuplex->custom_attributes->promo)
                                <span class="item__discount">{{ $realtyTypeDuplex->custom_attributes->promo }}</span>
                            @endif
                            <img src="{{ optional($realtyTypeDuplex->mainImage)->getUrl('index') }}" alt="">
                        </div>
                        <div class="hover-slider__content">
                            <div class="hover-slider__title">
                                @if($realtyTypeDuplex->custom_attributes->square_value)
                                    <div class="custom-tooltip-house__bottom">
                                        <div class="custom-tooltip-house__bottom-l">
                                            <div class="custom-tooltip-house__wrap">
                                                <span class="custom-tooltip-house__wrap-title">{{$realtyTypeDuplex->custom_attributes->square_value}}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                    <div class="bg-text">
                                        <div class="bg-text__title">{{ $realtyTypeDuplex->title }}</div>
                                    </div>

                            </div>
                            <div class="hover-slider__desc">{{ $realtyTypeDuplex->custom_attributes->prev_desc }}</div>
                        </div>
                    </a>
                @endif
                @if($realtyTypeParking)
                    <a href="{{ $realtyTypeParking->href }}"
                       class="hover-slider__item">
                        <div class="hover-slider__img">
                            @if($realtyTypeParking->custom_attributes->promo)
                                <span class="item__discount">{{ $realtyTypeParking->custom_attributes->promo }}</span>
                            @endif
                            <img src="{{ optional($realtyTypeParking->mainImage)->getUrl('index') }}" alt="">
                        </div>
                        <div class="hover-slider__content">
                            <div class="hover-slider__title">
                                @if($realtyTypeParking->custom_attributes->square_value)
                                    <div class="custom-tooltip-house__bottom">
                                        <div class="custom-tooltip-house__bottom-l">
                                            <div class="custom-tooltip-house__wrap">
                                                <span class="custom-tooltip-house__wrap-title">{{$realtyTypeParking->custom_attributes->square_value}}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                    <div class="bg-text">
                                        <div class="bg-text__title">{{ $realtyTypeParking->title }}</div>
                                    </div>

                            </div>
                            <div class="hover-slider__desc">{{ $realtyTypeParking->custom_attributes->prev_desc }}</div>
                        </div>
                    </a>
                @endif
                
            </div>
            <div class="single-link">
                <a data-toggle="modal" data-target="#modal-viewing-cost" href="#" class="btn-green btn-p">Получить консультацию</a>
            </div>
        </section>

    @endif
    @include('index.components.horizontal_search')

    <section class="quarter">
        <div class="container">
            <div class="quarter__inner">
                <div class="quarter__content">
                    <h2 class="title">
                        {{ $aboutComplex->custom_attributes->title }}
                    </h2>
                    <div class="quarter__desc">
                        {!! $aboutComplex->custom_attributes->description !!}
                    </div>
                    <a href="/about-complex" class="more-link">
                        Узнать больше
                    </a>
                </div>
                <div class="quarter__img">
                    <div class="dots-block"></div>
                    <div class="video-bg">
                        <a href="https://www.youtube.com/watch?v=QcmnMQgAIZw" class="js-iframe-popup">
                            <video autoplay muted loop playsinline>
                                <source src="./img/zelgavan-720.mp4">
                            </video>
                        </a>
                    </div>
                <!-- <img src="{{ optional($aboutComplex->image)->getUrl('index') }}" alt=""> -->
                </div>
            </div>
        </div>
    </section>

    <section class="quarter-adv">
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
            </div>
        </div>
    </section>

    <section class="watching" style="background: linear-gradient(180deg, rgba(34, 34, 34, .1), rgba(34, 34, 34, .1)), url(/assets/index/img/watching_07.webp); background-size: cover;
background-position: 50%;">
        <div class="container">
            <a href="/360" target="_blank" class="watching__link">
                Следить<br>за стройкой<span>360°</span>
            </a>
        </div>
    </section>

    
    @if(!$stories->isEmpty())
        <section class="history">
            <div class="container">
                <div class="dots-block history__dots-top"></div>
                <div class="dots-block history__dots-bottom"></div>
                <h2 class="title">ИСТОРИИ ЗЕЛЕНОЙ ГАВАНИ</h2>
                <div class="history__slider slider horizontal-slider-content">
                   @foreach($stories as $story)
                        <a href="{{ route('index.stories.show', $story->slug) }}" class="horizontal-slider-content__item">
                            <img src="{{ optional($story->image)->getUrl('main') }}">
                            <div class="horizontal-slider-content__content">
                                @if($story->subtitle)
                                    <p class="history-slider__content-top">{{ $story->subtitle }}</p>
                                @endif
                                <p class="history-slider__content-bottom">{{ $story->title }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
{{--    @auth--}}
{{--    @else--}}
{{--        <section class="news news_main">--}}
{{--            <div class="container">--}}
{{--                <div class="news__top">--}}
{{--                    <h2 class="title">--}}
{{--                        Новости--}}
{{--                    </h2>--}}
{{--                    <a href="{{ route('index.news.index') }}" class="more-link">--}}
{{--                        Все новости--}}
{{--                    </a>--}}
{{--                </div>--}}
{{--                <div class="dots-block"></div>--}}
{{--                <div class="news__inner news__inner_slider">--}}
{{--                    @include('index.components.news-items')--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </section>--}}
{{--    @endauth--}}
{{--    <section class="developer">--}}
{{--        <div class="container">--}}
{{--            <div class="dots-block"></div>--}}
{{--            <h2 class="title">--}}
{{--                {!! $aboutDeveloper->custom_attributes->title !!}--}}
{{--            </h2>--}}
{{--            <div class="developer__slider slider horizontal-slider">--}}
{{--                @foreach($aboutDeveloper->images as $image)--}}
{{--                    <div class="horizontal-slider__item">--}}
{{--                        <img src="{{ $image->getUrl('index', $aboutDeveloper) }}" alt="">--}}
{{--                    </div>--}}
{{--                @endforeach--}}
{{--            </div>--}}
{{--            <div class="developer__inner">--}}
{{--                <div class="developer__content">--}}
{{--                    <div class="developer__desc">--}}
{{--                        {!! $aboutDeveloper->custom_attributes->description !!}--}}
{{--                    </div>--}}
{{--                    <a href="{{ route('index.about.developer.index') }}" class="more-link">--}}
{{--                        Узнать больше--}}
{{--                    </a>--}}
{{--                </div>--}}
{{--                <div class="developer__logo">--}}
{{--                    <svg>--}}
{{--                        <use xlink:href="/assets/index/img/vector.svg#dev-logo"></use>--}}
{{--                    </svg>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </section>--}}

{{--    @include('index.components.forms.form-name-phone')--}}

    <section class="map">
        <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3Ab26ddcb3dda438db071a8e521595e13b2a9bcba0938cd696c89b79909ff40699&amp;source=constructor"
                width="100%" height="550" frameborder="0"></iframe>
    </section>
@endsection
