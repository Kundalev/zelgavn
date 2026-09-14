@extends('index.root')

@section('pageTitle', $realtyType->title)

@section('content')
    <section class="realty" {{ $realtyType->id }}>
        <div class="container">
            <div class="dots-block"></div>
            <div class="title">
                {{ $realtyType->custom_attributes->head_house_type }}
            </div>
            <div class="realty__inner">
                @foreach($realtyType->housTypes as $housType)
                    <div class="realty__item item realty__item_mob-auto-height @if(count($realtyType->housTypes) < 2 || count($realtyType->housTypes) == 4) item_col2 @else item_col3 @endif ">
                        <div class="item__img">
                            <img src="{{ optional($housType->images()->where('type', 'main')->first())->getUrl('preview_menu') }}" alt="">
                        </div>
                        <a href="{{ route('index.house.type.show', ['slug' => $housType->slug]) }}" class="item__content">
                            <div class="item__desc">
                                <div class="item__type item__type_sm">
                                    {{ $housType->title }}
                                </div>
                                <div class="item__text">
                                    {{--                                    {!! App\Services\Prettifier::shortText(array_get($housType->custom_attributes->contents->first(), 'content', '')) !!}--}}
                                </div>
                                @if($housType->custom_attributes->promo)
                                    <span class="item__discount">{{ $housType->custom_attributes->promo }}</span>
                                @endif
                            </div>
                            <div class="item_desc-bottom">
                                @if($housType->apartmentsMinPriceM > 0)
                                    <div class="item__desc-list">
                                        <span class="item__desc-list-icon"><img src="{{ asset('assets/index/img/price.svg') }}"/></span>
                                        <span class="item__desc-list-title">От {{ number_format($housType->apartmentsMinPriceM, 0,'',' ') }}$ / м2</span>
                                    </div>
                                @endif
                                @if($housType->apartmentsCt > 0)
                                    <div class="item__desc-list">
                                        <span class="item__desc-list-icon"><img src="{{ asset('assets/index/img/house_count.svg') }}"/></span>
                                        <span class="item__desc-list-title">доступно {{ $housType->apartmentsCt }} {{ plural(['квартира', 'квартиры', 'квартир'], $housType->apartmentsCt) }}</span>
                                    </div>
                                @endif
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
{{--            <div class="single-link">--}}
{{--                <a data-toggle="modal" data-target="#modal-viewing" href="#" class="btn-green btn-p">Записаться на экскурсию</a>--}}
{{--            </div>--}}
        </div>
    </section>
    @php
        
    @endphp
{{--    не показывать для таунхаус, дуплекс--}}
    @if($realtyType->getApartmentsCt() > 0 && !in_array($realtyType->id, [1,3,12, 13]))
        @include('index.components.horizontal_search', ['without_realty' => $realtyType->id == 11])
    @endif
{{--    <section class="realty-main">--}}
{{--        <div class="container">--}}
{{--            <h1 class="title">--}}  
{{--                {{ $realtyType->title }}--}}
{{--            </h1>--}}
{{--            @if(count($realtyType->sliderImages)>0)--}}
{{--                <div class="cottage-type__slider horizontal-slider">--}}
{{--                    @foreach($realtyType->sliderImages as $image)--}}
{{--                        <div class="horizontal-slider__item">--}}
{{--                            <img src="{{ optional($image)->getUrl('index') }}" alt="">--}}
{{--                        </div>--}}
{{--                    @endforeach--}}
{{--                </div>--}}
{{--            @else--}}
{{--                <div class="realty-main__img">--}}
{{--                    <div class="dots-block"></div>--}}
{{--                    <img src="{{ optional($realtyType->mainImage)->getUrl('index') }}" alt="">--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            <div class="realty-main__content">--}}
{{--                <div class="subtitle">--}}
{{--                    {{ $realtyType->custom_attributes->short_content }}--}}
{{--                </div>--}}
{{--                <div class="realty-main__text">--}}
{{--                    {!! $realtyType->custom_attributes->content !!}--}}
{{--                    @if($realtyType->custom_attributes->hous_types_tour->isNotEmpty())--}}
{{--                        <a class="btn-green tour" href="{{ route('index.pages.cottage-tour') }}" target="_blank" >--}}
{{--                            <svg width="32" height="17">--}}
{{--                                <use xlink:href="{{ asset('assets/index/img/vector.svg#3d') }}"></use>--}}
{{--                            </svg>--}}
{{--                            Тур по коттеджу--}}
{{--                        </a>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="tour-3d">--}}
{{--                <div class="tour-3d__title">{{ $realtyType->custom_attributes->title_tur_3d }}</div>--}}
{{--                {!! $realtyType->custom_attributes->tur_3d !!}--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </section>--}}

{{--    <section class="realty-type">--}}
{{--        <div class="dots-block"></div>--}}
{{--        <div class="container">--}}
{{--            <h2 class="title">--}}
{{--                {{ $realtyType->custom_attributes->head_house_type }}--}}
{{--            </h2>--}}
{{--            <div class="realty-type__inner">--}}
{{--                @foreach($realtyType->housTypes as $housType)--}}
{{--                    <div class="realty-type__item item">--}}
{{--                        <div class="item__img">--}}
{{--                            <img src="{{ optional($housType->images()->where('type', 'main')->first())->getUrl('preview') }}" alt="">--}}
{{--                        </div>--}}
{{--                        <a href="{{ route('index.house.type.show', ['slug' => $housType->slug]) }}" class="item__content">--}}
{{--                            <div class="item__desc">--}}
{{--                                <div class="item__type">--}}
{{--                                    {{ $housType->title }}--}}
{{--                                </div>--}}
{{--                                <div class="item__square">--}}
{{--                                    {{ $housType->square_value }} кв.м--}}
{{--                                </div>--}}
{{--                                <div class="item__text">--}}
{{--                                    {!! App\Services\Prettifier::shortText(array_get($housType->custom_attributes->contents->first(), 'content', '')) !!}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                @endforeach--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </section>--}}
    @if($realtyType->custom_attributes->content)
    <section class="cottage-type padding_custom">
        <div class="container">
            <div class="cottage-type__inner">
                <div class="subtitle">
                 {{ $realtyType->custom_attributes->short_content }}
                </div>
                <div class="cottage-type__text">
                {!! $realtyType->custom_attributes->content !!}
                </div>
            </div>
        </div>
    </section>
    @endif
    @if($realtyType->slug == 'urbanhouses')
    <section class="realty-progress">
        <div class="container">
            <div class="dots-block"></div>
            <div class="horizontal-slider">
                @foreach($realtyType->sliderImages as $image)
                    <div class="horizontal-slider__item">
                        <img src="{{ optional($image)->getUrl('index') }}" alt="">
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
    <section class="quarter quarter_style">
        <div class="container">
            <div class="quarter__inner">
                <div class="quarter__content">
                    <h2 class="title">
                        {{ $realtyType->custom_attributes->life_title }}
                    </h2>
                    <div class="quarter__desc">
                        {!! $realtyType->custom_attributes->life_content !!}
                    </div>
{{--                    <a href="{{ route('index.about.complex.index') }}" class="more-link">--}}
{{--                        Подробнее--}}
{{--                    </a>--}}
                </div>
                <div class="quarter__img">
                    <div class="dots-block"></div>
                    <img src="{{ optional($realtyType->lifeImage)->getUrl('index') }}" alt="">
                </div>
            </div>
        </div>
    </section>
    <section class="realty ">
        <div class="container">
            <div class="tour-3d">
                <div class="tour-3d__title">{{ $realtyType->custom_attributes->title_tur_3d }}</div>
                {!! $realtyType->custom_attributes->tur_3d !!}
            </div>
        </div>
    </section>
    <section class="purchase-terms purchase-terms_realty">
        <div class="container">
            <div class="purchase-terms__top">
                <h2 class="title">
                    Условия покупки
                </h2>
                <a href="{{ route('index.purchase.terms.index') }}" class="more-link">
                    Узнать больше
                </a>
            </div>
            @include('index.components.purchase-terms')
        </div>
    </section>

    <section class="realty-progress">
        <div class="container">
            <div class="dots-block"></div>
            <h2 class="title">
                Ход cтроительства
            </h2>
            @if(count($realtyType->constructionProgressImages)>0)
                <div class="horizontal-slider">
                    @foreach($realtyType->constructionProgressImages as $image)
                        <div class="horizontal-slider__item">
                            <img src="{{ optional($image)->getUrl('index') }}" alt="">
                        </div>
                    @endforeach
                </div>
                <div class="link-block-more">
                    <a href="/construction-progress/" class="more-link">
                        Подробнее
                    </a>
                </div>
            @else
                <a href="/construction-progress/" class="more-link">
                    Подробнее
                </a>
            @endif
        </div>
    </section>

    @include('index.components.forms.form-name-phone')

    <section class="watching" style="background: linear-gradient(180deg, rgba(34, 34, 34, .1), rgba(34, 34, 34, .1)), url(/assets/index/img/watching_01.jpg); background-size: cover;
background-position: 50%;">
        <div class="container">
            <a href="/360" target="_blank" class="watching__link">
                Следить<br>за стройкой<span>360°</span>
            </a>
        </div>
    </section>
@endsection
